<?php

namespace App\Services;

use Carbon\Carbon;
use Illuminate\Http\Client\ConnectionException;
use Illuminate\Http\Client\Pool;
use Illuminate\Http\Client\Response;
use Illuminate\Support\Facades\Cache;
use Illuminate\Support\Facades\Http;
use RuntimeException;

class OpenWeatherService
{
    public function searchCities(string $query): array
    {
        $key = $this->apiKey();

        $cities = Cache::remember('geo:'.md5(mb_strtolower($query)), now()->addHour(), function () use ($query, $key) {
            return $this->geocode($query, 5, $key);
        });

        $weather = $this->currentWeather($cities, $key);

        foreach ($cities as $i => $city) {
            $cities[$i]['weather'] = $weather[$i] ?? null;
        }

        return $cities;
    }

    public function forecast(float $lat, float $lon): array
    {
        $key = $this->apiKey();
        $place = round($lat, 2).':'.round($lon, 2);

        $data = Cache::remember('forecast:'.$place, now()->addMinutes(10), function () use ($lat, $lon, $key) {
            $response = $this->http()->get('https://api.openweathermap.org/data/2.5/forecast', [
                'lat' => $lat,
                'lon' => $lon,
                'units' => 'metric',
                'lang' => 'ru',
                'appid' => $key,
            ]);

            if ($response->failed()) {
                throw new RuntimeException('OpenWeatherMap вернул ошибку '.$response->status());
            }

            return $response->json();
        });

        $offset = (int) ($data['city']['timezone'] ?? 0);
        $now = Carbon::now('UTC')->addSeconds($offset);
        $logKey = 'daylog:'.$place.':'.$now->toDateString();
        $log = Cache::get($logKey, []);
        $fresh = collect($data['list'] ?? [])->keyBy('dt')->all();

        foreach ($fresh as $dt => $item) {
            if (Carbon::createFromTimestampUTC($dt + $offset)->isSameDay($now)) {
                $log[$dt] = $item;
            }
        }

        Cache::put($logKey, $log, now()->addDay());

        $slots = collect(array_replace($log, $fresh))
            ->sortKeys()
            ->map(fn ($item) => $this->makeSlot($item, $offset))
            ->values();

        return [
            'now' => $now,
            'slots' => $slots,
        ];
    }

    private function makeSlot(array $item, int $offset): array
    {
        $description = $item['weather'][0]['description'] ?? '';
        $degrees = $item['wind']['deg'] ?? null;

        return [
            'at' => Carbon::createFromTimestampUTC($item['dt'] + $offset),
            'icon' => $this->icon((int) ($item['weather'][0]['id'] ?? 800)),
            'description' => mb_strtoupper(mb_substr($description, 0, 1)).mb_substr($description, 1),
            'pop' => (int) round(($item['pop'] ?? 0) * 100),
            'temp' => $this->degrees($item['main']['temp'] ?? 0),
            'feels' => $this->degrees($item['main']['feels_like'] ?? 0),
            'humidity' => (int) ($item['main']['humidity'] ?? 0),
            'wind_ms' => (int) round($item['wind']['speed'] ?? 0),
            'wind_kmh' => (int) round(($item['wind']['speed'] ?? 0) * 3.6),
            'wind_short' => $this->windDirection($degrees),
            'wind_name' => $this->windName($degrees),
        ];
    }

    private function http()
    {
        return Http::timeout(10)->retry(2, 300, fn ($exception) => $exception instanceof ConnectionException, throw: false);
    }

    public function findCity(string $query): ?array
    {
        $cities = $this->geocode($query, 1, $this->apiKey());

        if (! $cities) {
            return null;
        }

        return [
            'name' => $cities[0]['name'],
            'lat' => round($cities[0]['lat'], 6),
            'lon' => round($cities[0]['lon'], 6),
        ];
    }

    private function geocode(string $query, int $limit, string $key): array
    {
        $response = $this->http()->get('https://api.openweathermap.org/geo/1.0/direct', [
            'q' => $query,
            'limit' => $limit,
            'appid' => $key,
        ]);

        if ($response->failed()) {
            throw new RuntimeException('OpenWeatherMap вернул ошибку '.$response->status());
        }

        return collect($response->json())->map(function ($city) {
            return [
                'name' => $city['local_names']['ru'] ?? $city['name'],
                'state' => $city['state'] ?? null,
                'country' => $city['country'] ?? null,
                'lat' => $city['lat'],
                'lon' => $city['lon'],
            ];
        })->all();
    }

    private function apiKey(): string
    {
        $key = config('openweather.key');

        if (! $key) {
            throw new RuntimeException('Не задан OPENWEATHER_API_KEY в файле .env');
        }

        return $key;
    }

    private function currentWeather(array $cities, string $key): array
    {
        $result = [];
        $missing = [];

        foreach ($cities as $i => $city) {
            $cached = Cache::get($this->weatherCacheKey($city));

            if ($cached) {
                $result[$i] = $cached;
            } else {
                $missing[$i] = $city;
            }
        }

        if (! $missing) {
            return $result;
        }

        $responses = Http::pool(function (Pool $pool) use ($missing, $key) {
            foreach ($missing as $i => $city) {
                $pool->as((string) $i)->timeout(10)->get('https://api.openweathermap.org/data/2.5/weather', [
                    'lat' => $city['lat'],
                    'lon' => $city['lon'],
                    'units' => 'metric',
                    'lang' => 'ru',
                    'appid' => $key,
                ]);
            }
        });

        foreach ($missing as $i => $city) {
            $response = $responses[$i] ?? null;

            if ($response instanceof Response && $response->successful()) {
                $weather = $this->formatWeather($response->json());
                Cache::put($this->weatherCacheKey($city), $weather, now()->addMinutes(10));
                $result[$i] = $weather;
            }
        }

        return $result;
    }

    private function weatherCacheKey(array $city): string
    {
        return 'weather:'.round($city['lat'], 2).':'.round($city['lon'], 2);
    }

    private function formatWeather(array $data): array
    {
        $description = $data['weather'][0]['description'] ?? '';

        return [
            'temp' => (int) round($data['main']['temp'] ?? 0),
            'description' => mb_strtoupper(mb_substr($description, 0, 1)).mb_substr($description, 1),
            'humidity' => (int) ($data['main']['humidity'] ?? 0),
            'wind_ms' => (int) round($data['wind']['speed'] ?? 0),
            'wind_dir' => $this->windDirection($data['wind']['deg'] ?? null),
            'icon' => $this->icon((int) ($data['weather'][0]['id'] ?? 800)),
        ];
    }

    private function windDirection($degrees): string
    {
        if ($degrees === null) {
            return '';
        }

        $directions = ['С', 'СВ', 'В', 'ЮВ', 'Ю', 'ЮЗ', 'З', 'СЗ'];

        return $directions[(int) round($degrees / 45) % 8];
    }

    private function degrees($value): string
    {
        $rounded = (int) round($value);

        return ($rounded > 0 ? '+' : '').$rounded.'°';
    }

    private function windName($degrees): string
    {
        if ($degrees === null) {
            return '';
        }

        $names = ['Северный', 'Северо-восток', 'Восточный', 'Юго-восток', 'Южный', 'Юго-запад', 'Западный', 'Северо-запад'];

        return $names[(int) round($degrees / 45) % 8];
    }

    private function icon(int $id): string
    {
        return match (true) {
            in_array($id, [210, 211, 212, 221]) => 'storm',
            $id >= 200 && $id < 300 => 'rain_thunder',
            $id >= 300 && $id < 600 => 'rain',
            $id >= 600 && $id < 700 => 'snow',
            $id === 771, $id === 781 => 'wind',
            $id >= 700 && $id < 800 => 'cloud',
            $id === 800 => 'sun',
            $id === 801, $id === 802 => 'partly_cloudy',
            default => 'cloud',
        };
    }
}

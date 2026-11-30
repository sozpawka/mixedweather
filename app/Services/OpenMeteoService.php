<?php

namespace App\Services;

use Carbon\Carbon;
use Illuminate\Http\Client\ConnectionException;
use Illuminate\Support\Collection;
use Illuminate\Support\Facades\Cache;
use Illuminate\Support\Facades\Http;
use Illuminate\Support\Str;
use RuntimeException;

class OpenMeteoService
{
    private const CODES = [
        0 => ['Ясно', 'sun'],
        1 => ['Преимущественно ясно', 'sun'],
        2 => ['Переменная облачность', 'partly_cloudy'],
        3 => ['Пасмурно', 'cloud'],
        45 => ['Туман', 'cloud'],
        48 => ['Изморозь', 'cloud'],
        51 => ['Слабая морось', 'rain'],
        53 => ['Морось', 'rain'],
        55 => ['Сильная морось', 'rain'],
        56 => ['Ледяная морось', 'rain'],
        57 => ['Сильная ледяная морось', 'rain'],
        61 => ['Слабый дождь', 'rain'],
        63 => ['Дождь', 'rain'],
        65 => ['Сильный дождь', 'rain'],
        66 => ['Ледяной дождь', 'rain'],
        67 => ['Сильный ледяной дождь', 'rain'],
        71 => ['Слабый снег', 'snow'],
        73 => ['Снег', 'snow'],
        75 => ['Сильный снег', 'snow'],
        77 => ['Снежные зёрна', 'snow'],
        80 => ['Слабый ливень', 'rain'],
        81 => ['Ливень', 'rain'],
        82 => ['Сильный ливень', 'rain'],
        85 => ['Слабый снегопад', 'snow'],
        86 => ['Сильный снегопад', 'snow'],
        95 => ['Гроза', 'rain_thunder'],
        96 => ['Гроза с градом', 'storm'],
        99 => ['Сильная гроза с градом', 'storm'],
    ];

    public function forecast(float $lat, float $lon): array
    {
        $data = Cache::remember('meteo:'.round($lat, 2).':'.round($lon, 2), now()->addMinutes(10), function () use ($lat, $lon) {
            $response = Http::timeout(10)
                ->retry(2, 300, fn ($exception) => $exception instanceof ConnectionException, throw: false)
                ->get('https://api.open-meteo.com/v1/forecast', [
                    'latitude' => $lat,
                    'longitude' => $lon,
                    'timezone' => 'auto',
                    'forecast_days' => 16,
                    'wind_speed_unit' => 'ms',
                    'hourly' => 'temperature_2m,apparent_temperature,relative_humidity_2m,precipitation_probability,weather_code,wind_speed_10m,wind_direction_10m',
                    'daily' => 'weather_code,temperature_2m_max,temperature_2m_min,precipitation_probability_max,wind_speed_10m_max,wind_direction_10m_dominant',
                ]);

            if ($response->failed()) {
                throw new RuntimeException('Open-Meteo вернул ошибку '.$response->status());
            }

            return $response->json();
        });

        return [
            'data' => $data,
            'now' => Carbon::now('UTC')->addSeconds((int) ($data['utc_offset_seconds'] ?? 0)),
        ];
    }

    public function daySlots(array $forecast, Carbon $date): Collection
    {
        $hourly = $forecast['data']['hourly'];
        $index = array_flip($hourly['time']);
        $slots = collect();

        $offset = (int) ($forecast['data']['utc_offset_seconds'] ?? 0);
        $start = intdiv((($offset % 10800) + 10800) % 10800, 3600);

        foreach (range($start, $start + 21, 3) as $hour) {
            $key = $date->format('Y-m-d').sprintf('T%02d:00', $hour);

            if (isset($index[$key])) {
                $slots->push($this->slot($hourly, $index[$key], $key));
            }
        }

        return $slots;
    }

    public function week(array $forecast): array
    {
        $daily = $forecast['data']['daily'];
        $hourly = $forecast['data']['hourly'];
        $days = [];

        foreach (range(0, 6) as $i) {
            if (! isset($daily['time'][$i])) {
                break;
            }

            $date = Carbon::parse($daily['time'][$i], 'UTC');
            $info = $this->describe($daily['weather_code'][$i] ?? 0);
            $humidity = array_filter(array_slice($hourly['relative_humidity_2m'], $i * 24, 24), 'is_numeric');
            $wind = array_filter(array_slice($hourly['wind_speed_10m'], $i * 24, 24), 'is_numeric');

            $days[] = [
                'date' => $date,
                'weekday' => Str::ucfirst($date->copy()->locale('ru')->translatedFormat('D')),
                'short_date' => $date->copy()->locale('ru')->translatedFormat('j F'),
                'title' => Str::ucfirst($date->copy()->locale('ru')->translatedFormat('l, j F')),
                'icon' => $info[1],
                'description' => $info[0],
                'max' => $this->degrees($daily['temperature_2m_max'][$i] ?? 0),
                'min' => $this->degrees($daily['temperature_2m_min'][$i] ?? 0),
                'humidity' => $humidity ? (int) round(array_sum($humidity) / count($humidity)) : 0,
                'wind_ms' => $wind ? (int) round(array_sum($wind) / count($wind)) : 0,
                'wind_short' => $this->windShort($daily['wind_direction_10m_dominant'][$i] ?? null),
                'slots' => $this->daySlots($forecast, $date),
            ];
        }

        return $days;
    }

    public function month(float $lat, float $lon): array
    {
        $data = Cache::remember('meteo-month:'.round($lat, 2).':'.round($lon, 2), now()->addMinutes(30), function () use ($lat, $lon) {
            $response = $this->http()->get('https://api.open-meteo.com/v1/forecast', [
                'latitude' => $lat,
                'longitude' => $lon,
                'timezone' => 'auto',
                'past_days' => 7,
                'forecast_days' => 16,
                'daily' => 'weather_code,temperature_2m_max,temperature_2m_min',
            ]);

            if ($response->failed()) {
                throw new RuntimeException('Open-Meteo вернул ошибку '.$response->status());
            }

            return $response->json();
        });

        $today = Carbon::now('UTC')->addSeconds((int) ($data['utc_offset_seconds'] ?? 0))->startOfDay();
        $known = array_flip($data['daily']['time']);
        $history = null;
        $cells = [];

        foreach (range(0, 34) as $i) {
            $date = $today->copy()->startOfWeek(Carbon::MONDAY)->addDays($i);
            $key = $date->toDateString();
            $cell = [
                'date' => $date,
                'label' => $date->copy()->locale('ru')->translatedFormat('j F'),
                'is_today' => $date->equalTo($today),
                'is_norm' => false,
                'has_hourly' => false,
                'icon' => null,
                'max' => null,
                'min' => null,
            ];

            if (isset($known[$key])) {
                $index = $known[$key];
                $cell['has_hourly'] = $date->greaterThanOrEqualTo($today);
                $cell['icon'] = $this->describe($data['daily']['weather_code'][$index] ?? 0)[1];
                $cell['max'] = $this->degrees($data['daily']['temperature_2m_max'][$index] ?? 0);
                $cell['min'] = $this->degrees($data['daily']['temperature_2m_min'][$index] ?? 0);
            } else {
                $cell['is_norm'] = true;

                try {
                    $history ??= $this->history($lat, $lon, $today);
                    $norm = $this->normal($history, $date);
                } catch (\Throwable $e) {
                    report($e);
                    $norm = null;
                }

                if ($norm) {
                    $cell['icon'] = $norm['icon'];
                    $cell['max'] = $this->degrees($norm['max']);
                    $cell['min'] = $this->degrees($norm['min']);
                }
            }

            $cells[] = $cell;
        }

        return ['now' => $today, 'cells' => $cells];
    }

    private function history(float $lat, float $lon, Carbon $today): array
    {
        return Cache::remember('meteo-archive:'.round($lat, 1).':'.round($lon, 1), now()->addDays(7), function () use ($lat, $lon, $today) {
            $response = $this->http()->get('https://archive-api.open-meteo.com/v1/archive', [
                'latitude' => $lat,
                'longitude' => $lon,
                'timezone' => 'auto',
                'start_date' => $today->copy()->subYears(5)->toDateString(),
                'end_date' => $today->copy()->subDays(7)->toDateString(),
                'daily' => 'temperature_2m_max,temperature_2m_min,precipitation_sum',
            ]);

            if ($response->failed()) {
                throw new RuntimeException('Open-Meteo (архив) вернул ошибку '.$response->status());
            }

            $daily = $response->json('daily');
            $history = [];

            foreach ($daily['time'] as $i => $day) {
                $history[$day] = [
                    $daily['temperature_2m_max'][$i] ?? null,
                    $daily['temperature_2m_min'][$i] ?? null,
                    $daily['precipitation_sum'][$i] ?? null,
                ];
            }

            return $history;
        });
    }

    private function normal(array $history, Carbon $date): ?array
    {
        $max = [];
        $min = [];
        $wet = 0;

        foreach (range(1, 5) as $years) {
            $center = $date->copy()->subYears($years);

            foreach (range(-3, 3) as $shift) {
                $row = $history[$center->copy()->addDays($shift)->toDateString()] ?? null;

                if (! $row || $row[0] === null || $row[1] === null) {
                    continue;
                }

                $max[] = $row[0];
                $min[] = $row[1];

                if (($row[2] ?? 0) >= 1) {
                    $wet++;
                }
            }
        }

        if (! $max) {
            return null;
        }

        $avgMax = array_sum($max) / count($max);
        $share = $wet / count($max);

        return [
            'max' => $avgMax,
            'min' => array_sum($min) / count($min),
            'icon' => $share >= 0.4 ? ($avgMax <= 0 ? 'snow' : 'rain') : ($share >= 0.2 ? 'partly_cloudy' : 'sun'),
        ];
    }

    private function http()
    {
        return Http::timeout(15)->retry(2, 300, fn ($exception) => $exception instanceof ConnectionException, throw: false);
    }

    public function mapGrid(int $tz): array
    {
        $local = Carbon::now('UTC')->addHours($tz)->startOfDay()->subHours($tz);
        $start = $local->copy()->startOfDay();
        $offset = (int) abs($start->diffInHours($local));

        return Cache::remember('meteo-grid:'.$start->toDateString().':'.$offset, now()->addHours(3), function () use ($start, $offset) {
            $rows = range(40, 76, 3);
            $cols = range(20, 176, 6);
            $latitudes = [];
            $longitudes = [];

            foreach ($rows as $lat) {
                foreach ($cols as $lon) {
                    $latitudes[] = $lat;
                    $longitudes[] = $lon;
                }
            }

            $response = $this->http()->get('https://api.open-meteo.com/v1/forecast', [
                'latitude' => implode(',', $latitudes),
                'longitude' => implode(',', $longitudes),
                'timezone' => 'GMT',
                'wind_speed_unit' => 'ms',
                'start_date' => $start->toDateString(),
                'end_date' => $start->copy()->addDay()->toDateString(),
                'hourly' => 'temperature_2m,precipitation,wind_speed_10m,relative_humidity_2m',
            ]);

            if ($response->failed()) {
                throw new RuntimeException('Open-Meteo вернул ошибку '.$response->status());
            }

            $results = $response->json();
            $results = array_is_list($results) ? $results : [$results];
            $fields = [
                'temp' => 'temperature_2m',
                'rain' => 'precipitation',
                'wind' => 'wind_speed_10m',
                'humidity' => 'relative_humidity_2m',
            ];
            $data = [];

            foreach ($fields as $name => $variable) {
                foreach (range(0, 24) as $hour) {
                    $data[$name][$hour] = array_map(
                        fn ($result) => round($result['hourly'][$variable][$offset + $hour] ?? 0, 1),
                        $results
                    );
                }
            }

            return [
                'grid' => [
                    'lat0' => 40,
                    'latStep' => 3,
                    'rows' => count($rows),
                    'lon0' => 20,
                    'lonStep' => 6,
                    'cols' => count($cols),
                ],
                'data' => $data,
            ];
        });
    }

    private function slot(array $hourly, int $i, string $time): array
    {
        $info = $this->describe($hourly['weather_code'][$i] ?? 0);
        $speed = (float) ($hourly['wind_speed_10m'][$i] ?? 0);
        $degrees = $hourly['wind_direction_10m'][$i] ?? null;

        return [
            'at' => Carbon::parse($time, 'UTC'),
            'icon' => $info[1],
            'description' => $info[0],
            'pop' => (int) ($hourly['precipitation_probability'][$i] ?? 0),
            'temp' => $this->degrees($hourly['temperature_2m'][$i] ?? 0),
            'feels' => $this->degrees($hourly['apparent_temperature'][$i] ?? 0),
            'humidity' => (int) round($hourly['relative_humidity_2m'][$i] ?? 0),
            'wind_ms' => (int) round($speed),
            'wind_kmh' => (int) round($speed * 3.6),
            'wind_short' => $this->windShort($degrees),
            'wind_name' => $this->windName($degrees),
        ];
    }

    private function describe($code): array
    {
        return self::CODES[(int) $code] ?? ['Нет данных', 'cloud'];
    }

    private function degrees($value): string
    {
        $rounded = (int) round($value);

        return ($rounded > 0 ? '+' : '').$rounded.'°';
    }

    private function windShort($degrees): string
    {
        if ($degrees === null) {
            return '';
        }

        return ['С', 'СВ', 'В', 'ЮВ', 'Ю', 'ЮЗ', 'З', 'СЗ'][(int) round($degrees / 45) % 8];
    }

    private function windName($degrees): string
    {
        if ($degrees === null) {
            return '';
        }

        return ['Северный', 'Северо-восток', 'Восточный', 'Юго-восток', 'Южный', 'Юго-запад', 'Западный', 'Северо-запад'][(int) round($degrees / 45) % 8];
    }
}

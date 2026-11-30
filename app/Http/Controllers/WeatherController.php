<?php

namespace App\Http\Controllers;

use App\Services\OpenMeteoService;
use App\Services\OpenWeatherService;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Validator;
use Illuminate\Support\Str;

class WeatherController extends Controller
{
    public function today(Request $request, OpenMeteoService $meteo)
    {
        $city = $this->city($request);
        $forecast = $this->loadMeteo($meteo, $city);

        if (! $forecast) {
            return view('home', ['city' => $city, 'error' => true]);
        }

        return view('home', [
            'city' => $city,
            'error' => false,
            'date' => $forecast['now'],
            'slots' => $meteo->daySlots($forecast, $forecast['now']),
        ]);
    }

    public function week(Request $request, OpenMeteoService $meteo)
    {
        $city = $this->city($request);
        $forecast = $this->loadMeteo($meteo, $city);

        if (! $forecast) {
            return view('week', ['city' => $city, 'error' => true]);
        }

        return view('week', [
            'city' => $city,
            'error' => false,
            'days' => $meteo->week($forecast),
        ]);
    }

    public function month(Request $request, OpenMeteoService $meteo)
    {
        $city = $this->city($request);

        try {
            $month = $meteo->month($city['lat'], $city['lon']);
            $forecast = $meteo->forecast($city['lat'], $city['lon']);

            foreach ($month['cells'] as $i => $cell) {
                if ($cell['has_hourly']) {
                    $month['cells'][$i]['slots'] = $meteo->daySlots($forecast, $cell['date']);
                    $month['cells'][$i]['title'] = Str::ucfirst($cell['date']->copy()->locale('ru')->translatedFormat('l, j F'));
                }
            }
        } catch (\Throwable $e) {
            report($e);

            return view('month', ['city' => $city, 'error' => true]);
        }

        return view('month', [
            'city' => $city,
            'error' => false,
            'cells' => $month['cells'],
        ]);
    }

    public function tomorrow(Request $request, OpenWeatherService $weather)
    {
        $city = $this->city($request);
        $forecast = $this->loadForecast($weather, $city);

        if (! $forecast) {
            return view('tomorrow', ['city' => $city, 'error' => true]);
        }

        $date = $forecast['now']->copy()->addDay();

        return view('tomorrow', [
            'city' => $city,
            'error' => false,
            'date' => $date,
            'slots' => $forecast['slots']->filter(fn ($slot) => $slot['at']->isSameDay($date))->values(),
        ]);
    }

    public function threeDays(Request $request, OpenWeatherService $weather)
    {
        $city = $this->city($request);
        $forecast = $this->loadForecast($weather, $city);

        if (! $forecast) {
            return view('three-days', ['city' => $city, 'error' => true]);
        }

        $periods = [['Утро', '06:00'], ['День', '12:00'], ['Вечер', '18:00'], ['Ночь', null]];
        $days = [];

        for ($i = 0; $i < 3; $i++) {
            $date = $forecast['now']->copy()->addDays($i);
            $daySlots = $forecast['slots']->filter(fn ($slot) => $slot['at']->isSameDay($date))->values();
            $used = [];
            $rows = [];

            foreach ($periods as [$label, $time]) {
                if ($time) {
                    $target = $date->copy()->setTimeFromTimeString($time);
                    $slot = $daySlots->sortBy(fn ($item) => abs($item['at']->diffInMinutes($target)))->first();

                    if ($slot && abs($slot['at']->diffInMinutes($target)) > 90) {
                        $slot = null;
                    }
                } else {
                    $slot = $daySlots->last();
                }

                if ($slot && in_array($slot['at']->timestamp, $used)) {
                    $slot = null;
                }

                if ($slot) {
                    $used[] = $slot['at']->timestamp;
                }

                $rows[] = ['label' => $label, 'slot' => $slot];
            }

            $days[] = [
                'title' => Str::ucfirst($date->copy()->locale('ru')->translatedFormat('l, j F')),
                'rows' => $rows,
            ];
        }

        return view('three-days', [
            'city' => $city,
            'error' => false,
            'days' => $days,
        ]);
    }

    private function city(Request $request): array
    {
        $validator = Validator::make($request->query(), [
            'name' => ['required', 'string', 'max:120'],
            'lat' => ['required', 'numeric', 'between:-90,90'],
            'lon' => ['required', 'numeric', 'between:-180,180'],
        ]);

        if ($validator->passes()) {
            $city = [
                'name' => $request->query('name'),
                'lat' => (float) $request->query('lat'),
                'lon' => (float) $request->query('lon'),
            ];

            $request->session()->put('city', $city);

            return $city;
        }

        return $request->session()->get('city', config('openweather.default_city'));
    }

    private function loadMeteo(OpenMeteoService $meteo, array $city): ?array
    {
        try {
            return $meteo->forecast($city['lat'], $city['lon']);
        } catch (\Throwable $e) {
            report($e);

            return null;
        }
    }

    private function loadForecast(OpenWeatherService $weather, array $city): ?array
    {
        try {
            return $weather->forecast($city['lat'], $city['lon']);
        } catch (\Throwable $e) {
            report($e);

            return null;
        }
    }
}

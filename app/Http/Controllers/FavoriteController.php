<?php

namespace App\Http\Controllers;

use App\Models\City;
use App\Services\OpenWeatherService;
use Illuminate\Http\Request;

class FavoriteController extends Controller
{
    public function store(Request $request, OpenWeatherService $weather)
    {
        $this->allowOnlyUsers($request);

        $data = $request->validateWithBag('favorites', [
            'city' => ['required', 'string', 'min:2', 'max:100'],
        ], [
            'city.required' => 'Введите название города.',
            'city.min' => 'Название города слишком короткое.',
            'city.max' => 'Название города слишком длинное.',
        ]);

        try {
            $found = $weather->findCity($data['city']);
        } catch (\Throwable $e) {
            report($e);

            return back()
                ->withErrors(['city' => 'Не удалось проверить город. Попробуйте позже.'], 'favorites')
                ->withInput();
        }

        if (! $found) {
            return back()
                ->withErrors(['city' => 'Такой город не найден.'], 'favorites')
                ->withInput();
        }

        $city = City::firstOrCreate(
            ['lat' => $found['lat'], 'lon' => $found['lon']],
            ['name' => $found['name']]
        );

        return $this->addToFavorites($request, $city);
    }

    public function storeCurrent(Request $request)
    {
        $this->allowOnlyUsers($request);

        $current = $request->session()->get('city', config('openweather.default_city'));

        $city = City::firstOrCreate(
            ['lat' => round($current['lat'], 6), 'lon' => round($current['lon'], 6)],
            ['name' => $current['name']]
        );

        return $this->addToFavorites($request, $city);
    }

    public function destroy(Request $request, City $city)
    {
        $this->allowOnlyUsers($request);

        $request->user()->favoriteCities()->detach($city->id);

        return back()
            ->with('favorites_open', true)
            ->with('favorites_status', 'Город удалён из избранного.');
    }

    private function addToFavorites(Request $request, City $city)
    {
        $user = $request->user();

        if ($user->favoriteCities()->where('cities.id', $city->id)->exists()) {
            return back()
                ->withErrors(['city' => 'Этот город уже в избранном.'], 'favorites')
                ->withInput();
        }

        $user->favoriteCities()->attach($city->id);

        return back()
            ->with('favorites_open', true)
            ->with('favorites_status', 'Город «'.$city->name.'» добавлен в избранное.');
    }

    private function allowOnlyUsers(Request $request): void
    {
         abort_unless(in_array($request->user()->role?->name, ['user', 'admin'], true), 403);
    }
}

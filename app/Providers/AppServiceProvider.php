<?php

namespace App\Providers;

use App\Models\GalleryRequest;
use App\Models\News;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\View;
use Illuminate\Support\ServiceProvider;

class AppServiceProvider extends ServiceProvider
{
    public function register(): void
    {
        //
    }

    public function boot(): void
    {
        View::composer('home', function ($view) {
            $view->with('galleryPhotos', GalleryRequest::approved()->latest()->take(12)->get());
        });

        View::composer('partials.news-aside', function ($view) {
            $view->with('asideNews', News::approved()->latest()->take(2)->get());
        });

        View::composer('partials.header', function ($view) {
            $favoriteCities = collect();

            if (Auth::check()) {
                $current = session('city');

                $favoriteCities = Auth::user()->favoriteCities()->orderBy('name')->get();

                foreach ($favoriteCities as $city) {
                    $city->is_current = $current
                        && abs($city->lat - $current['lat']) < 0.00001
                        && abs($city->lon - $current['lon']) < 0.00001;
                }
            }

            $errors = session('errors');

            $view->with([
                'favoriteCities' => $favoriteCities,
                'currentCity' => session('city', config('openweather.default_city')),
                'isAdmin' => Auth::check() && Auth::user()->role?->name === 'admin',
                'favOpen' => session()->has('favorites_open') || ($errors && $errors->hasBag('favorites')),
            ]);
        });
    }
}
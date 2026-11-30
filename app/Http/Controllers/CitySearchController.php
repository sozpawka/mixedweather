<?php

namespace App\Http\Controllers;

use App\Services\OpenWeatherService;
use Illuminate\Http\Request;

class CitySearchController extends Controller
{
    public function search(Request $request, OpenWeatherService $weather)
    {
        $query = mb_substr(trim((string) $request->query('q')), 0, 100);

        if (mb_strlen($query) < 2) {
            return response()->json([]);
        }

        try {
            return response()->json($weather->searchCities($query));
        } catch (\Throwable $e) {
            report($e);

            return response()->json(['error' => 'Сервис погоды временно недоступен.'], 502);
        }
    }
}

<?php

namespace App\Http\Controllers;

use App\Services\OpenMeteoService;
use Illuminate\Http\Request;

class MapController extends Controller
{
    public function index()
    {
        return view('map');
    }

    public function data(Request $request, OpenMeteoService $meteo)
    {
        $tz = max(-12, min(14, (int) $request->query('tz', 0)));

        try {
            return response()->json($meteo->mapGrid($tz) + [
                'cities' => config('map.cities'),
            ]);
        } catch (\Throwable $e) {
            report($e);

            return response()->json(['error' => 'Данные карты временно недоступны.'], 502);
        }
    }
}

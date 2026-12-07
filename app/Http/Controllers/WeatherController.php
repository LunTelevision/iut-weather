<?php

namespace App\Http\Controllers;

use App\Services\OpenWeatherService;
use Illuminate\Http\Request;
use Illuminate\View\View;

class WeatherController extends Controller
{
    public function __construct(private OpenWeatherService $weather)
    {
    }

    /**
     * Show the search form and, when a city is given, its weather.
     */
    public function index(Request $request): View
    {
        $request->validate([
            'place' => ['nullable', 'string', 'max:255'],
        ]);

        $place = null;
        $current = null;
        $forecast = null;
        $notFound = false;

        if ($request->filled('place')) {
            $place = $this->weather->geocode($request->string('place')->toString());

            if ($place) {
                $units = $request->user()->unit;

                $current = $this->weather->current($place['latitude'], $place['longitude'], $units);
                $forecast = $this->weather->forecast($place['latitude'], $place['longitude'], $units);
            } else {
                $notFound = true;
            }
        }

        return view('dashboard', [
            'place' => $place,
            'current' => $current,
            'forecast' => $forecast,
            'notFound' => $notFound,
            'symbol' => $request->user()->unit === 'imperial' ? '°F' : '°C',
        ]);
    }
}
<?php

namespace App\Http\Controllers;

use App\Models\Route;
use App\Models\Schedule;
use Illuminate\Http\Request;

class SearchController extends Controller
{
    public function index(Request $request, \App\Services\CityDistanceService $cityService)
    {
        $allCitiesData = \App\Services\CityDistanceService::CITIES;
        
        $citiesData = [];
        foreach ($allCitiesData as $name => $data) {
            if (in_array($data['type'], ['kota', 'kabupaten'])) {
                $citiesData[$name] = $data;
            }
        }
        
        $cities = array_keys($citiesData);
        sort($cities);

        $schedules = collect();

        if ($request->filled(['origin', 'destination', 'date'])) {
            $request->validate([
                'origin'      => 'required|string',
                'destination' => 'required|string',
                'date'        => 'required|date|after_or_equal:today',
            ]);

            $schedules = Schedule::search(
                $request->origin,
                $request->destination,
                $request->date
            )->get()->map(function (\App\Models\Schedule $schedule) {
                $schedule->available_seats = $schedule->availableSeatsCount();
                return $schedule;
            });
        } else {
            // Tampilkan semua jadwal ke depan secara default (aktif maupun full)
            $schedules = Schedule::with(['bus', 'route'])
                ->where('departure_time', '>=', now())
                ->orderBy('departure_time', 'asc')
                ->take(30)
                ->get()
                ->map(function (\App\Models\Schedule $schedule) {
                    $schedule->available_seats = $schedule->availableSeatsCount();
                    return $schedule;
                });
        }

        return view('search.index', compact('cities', 'citiesData', 'schedules'));
    }
}

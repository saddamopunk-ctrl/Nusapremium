<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Route;
use App\Services\CityDistanceService;
use Illuminate\Http\Request;
use Illuminate\Validation\Rule;

class RouteController extends Controller
{
    public function index()
    {
        $routes = Route::withCount('schedules')->latest()->paginate(10);
        return view('admin.routes.index', compact('routes'));
    }

    public function create()
    {
        $cities = CityDistanceService::getCityNames();
        $citiesGrouped = CityDistanceService::getCitiesGroupedByProvince();
        $citiesData = CityDistanceService::CITIES;
        $pricePer250km = \App\Models\Setting::get('price_per_km', 600) * 250;
        return view('admin.routes.create', compact('cities', 'citiesGrouped', 'citiesData', 'pricePer250km'));
    }

    public function store(Request $request)
    {
        $validated = $request->validate([
            'origin'           => [
                'required',
                'string',
                'max:100',
                Rule::unique('routes')->where(function ($query) use ($request) {
                    return $query->where('destination', $request->destination);
                })
            ],
            'destination'      => 'required|string|max:100|different:origin',
            'distance_km'      => 'required|integer|min:1',
            'duration_minutes' => 'required|integer|min:1',
            'estimated_price'  => 'nullable|integer|min:0',
            'is_active'        => 'boolean',
        ], [
            'origin.unique' => 'Rute dengan Kota Asal dan Kota Tujuan ini sudah ada dalam sistem.',
        ]);

        $validated['is_active'] = $request->boolean('is_active', true);
        unset($validated['estimated_price']); // Hanya untuk UI, tidak disimpan di route

        Route::create($validated);

        return redirect()->route('admin.routes.index')->with('success', "Rute {$validated['origin']} → {$validated['destination']} berhasil ditambahkan.");
    }

    public function edit(Route $route)
    {
        $cities = CityDistanceService::getCityNames();
        $citiesGrouped = CityDistanceService::getCitiesGroupedByProvince();
        $citiesData = CityDistanceService::CITIES;
        $pricePer250km = \App\Models\Setting::get('price_per_km', 600) * 250;
        return view('admin.routes.edit', compact('route', 'cities', 'citiesGrouped', 'citiesData', 'pricePer250km'));
    }

    public function update(Request $request, Route $route)
    {
        $validated = $request->validate([
            'origin'           => [
                'required',
                'string',
                'max:100',
                Rule::unique('routes')->where(function ($query) use ($request) {
                    return $query->where('destination', $request->destination);
                })->ignore($route->id)
            ],
            'destination'      => 'required|string|max:100|different:origin',
            'distance_km'      => 'required|integer|min:1',
            'duration_minutes' => 'required|integer|min:1',
            'is_active'        => 'boolean',
        ], [
            'origin.unique' => 'Rute dengan Kota Asal dan Kota Tujuan ini sudah ada dalam sistem.',
        ]);

        $validated['is_active'] = $request->boolean('is_active', true);

        $route->update($validated);

        return redirect()->route('admin.routes.index')->with('success', 'Rute berhasil diperbarui.');
    }

    public function destroy(Route $route)
    {
        try {
            $route->delete();
            return redirect()->route('admin.routes.index')->with('success', 'Rute berhasil dihapus.');
        } catch (\Illuminate\Database\QueryException $e) {
            return redirect()->route('admin.routes.index')->with('error', 'Rute tidak dapat dihapus karena sedang digunakan oleh jadwal keberangkatan atau transaksi.');
        }
    }

    public function show(Route $route)
    {
        $route->load('schedules.bus');
        return view('admin.routes.show', compact('route'));
    }

    /**
     * API: Hitung jarak, durasi, dan estimasi harga antara dua kota.
     */
    public function calculateDistance(Request $request)
    {
        $request->validate([
            'origin'      => 'required|string',
            'destination' => 'required|string|different:origin',
        ]);

        $result = CityDistanceService::calculateDistance($request->origin, $request->destination);

        if (!$result) {
            return response()->json(['error' => 'Kota tidak ditemukan atau kota sama.'], 422);
        }

        return response()->json($result);
    }
}

<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Bus;
use App\Models\Route;
use App\Models\Schedule;
use App\Services\CityDistanceService;
use App\Services\HolidayPricingService;
use Illuminate\Http\Request;

class ScheduleController extends Controller
{
    public function index()
    {
        $schedules = Schedule::with(['bus', 'route'])
            ->withCount('bookings')
            ->latest('departure_time')
            ->paginate(15);

        return view('admin.schedules.index', compact('schedules'));
    }

    public function create()
    {
        $buses  = Bus::where('is_active', true)->get();
        $routes = Route::where('is_active', true)->get();
        $citiesGrouped = CityDistanceService::getCitiesGroupedByProvince();
        $pricePer250km = \App\Models\Setting::get('price_per_km', 600) * 250;
        return view('admin.schedules.create', compact('buses', 'routes', 'citiesGrouped', 'pricePer250km'));
    }

    public function store(Request $request)
    {
        $validated = $request->validate([
            'bus_id'         => 'required|exists:buses,id',
            'origin'         => 'required|string|max:100',
            'destination'    => 'required|string|max:100|different:origin',
            'departure_time' => 'required|date|after:now',
            'arrival_time'   => 'required|date|after:departure_time',
            'price'          => 'required|numeric|min:0',
            'status'         => 'in:scheduled,cancelled',
        ]);

        // Find or create route
        $route = Route::where('origin', $validated['origin'])
            ->where('destination', $validated['destination'])
            ->first();

        if (!$route) {
            // Auto-calculate distance & duration via CityDistanceService
            $calc = CityDistanceService::calculateDistance($validated['origin'], $validated['destination']);

            if (!$calc) {
                return back()->withInput()->with('error', 'Tidak dapat menghitung jarak antara kota tersebut.');
            }

            $route = Route::create([
                'origin'           => $validated['origin'],
                'destination'      => $validated['destination'],
                'distance_km'      => $calc['distance_km'],
                'duration_minutes' => $calc['duration_minutes'],
                'is_active'        => true,
            ]);
        }

        $schedule = Schedule::create([
            'bus_id'         => $validated['bus_id'],
            'route_id'       => $route->id,
            'departure_time' => $validated['departure_time'],
            'arrival_time'   => $validated['arrival_time'],
            'price'          => $validated['price'],
            'status'         => $validated['status'] ?? 'scheduled',
        ]);
        $schedule->load(['bus', 'route']);

        return redirect()->route('admin.schedules.index')
            ->with('success', "Jadwal {$schedule->route->origin} → {$schedule->route->destination} berhasil ditambahkan.");
    }

    public function show(Schedule $schedule)
    {
        $schedule->load(['bus', 'route', 'bookings.user', 'bookings.bookingSeats.seat']);
        $bookedCount = count($schedule->bookedSeatIds());

        return view('admin.schedules.show', compact('schedule', 'bookedCount'));
    }

    public function edit(Schedule $schedule)
    {
        $buses  = Bus::where('is_active', true)->get();
        $routes = Route::where('is_active', true)->get();
        $citiesGrouped = CityDistanceService::getCitiesGroupedByProvince();
        $pricePer250km = \App\Models\Setting::get('price_per_km', 600) * 250;
        return view('admin.schedules.edit', compact('schedule', 'buses', 'routes', 'citiesGrouped', 'pricePer250km'));
    }

    public function update(Request $request, Schedule $schedule)
    {
        $validated = $request->validate([
            'bus_id'         => 'required|exists:buses,id',
            'origin'         => 'required|string|max:100',
            'destination'    => 'required|string|max:100|different:origin',
            'departure_time' => 'required|date',
            'arrival_time'   => 'required|date|after:departure_time',
            'price'          => 'required|numeric|min:0',
            'status'         => 'required|in:scheduled,departed,arrived,cancelled',
        ]);

        // Find or create route
        $route = Route::where('origin', $validated['origin'])
            ->where('destination', $validated['destination'])
            ->first();

        if (!$route) {
            $calc = CityDistanceService::calculateDistance($validated['origin'], $validated['destination']);

            if (!$calc) {
                return back()->withInput()->with('error', 'Tidak dapat menghitung jarak antara kota tersebut.');
            }

            $route = Route::create([
                'origin'           => $validated['origin'],
                'destination'      => $validated['destination'],
                'distance_km'      => $calc['distance_km'],
                'duration_minutes' => $calc['duration_minutes'],
                'is_active'        => true,
            ]);
        }

        $schedule->update([
            'bus_id'         => $validated['bus_id'],
            'route_id'       => $route->id,
            'departure_time' => $validated['departure_time'],
            'arrival_time'   => $validated['arrival_time'],
            'price'          => $validated['price'],
            'status'         => $validated['status'],
        ]);

        return redirect()->route('admin.schedules.index')->with('success', 'Jadwal berhasil diperbarui.');
    }

    public function destroy(Schedule $schedule)
    {
        try {
            $schedule->delete();
            return redirect()->route('admin.schedules.index')->with('success', 'Jadwal berhasil dihapus.');
        } catch (\Illuminate\Database\QueryException $e) {
            return redirect()->route('admin.schedules.index')->with('error', 'Jadwal tidak dapat dihapus karena sudah ada penumpang yang memesan tiket.');
        }
    }

    /**
     * API: Cek apakah tanggal keberangkatan masuk periode hari libur.
     */
    public function checkHolidayPrice(Request $request)
    {
        $request->validate([
            'date'       => 'required|date',
            'base_price' => 'required|numeric|min:0',
        ]);

        $result = HolidayPricingService::applyPricing(
            (float) $request->base_price,
            $request->date
        );

        return response()->json($result);
    }
}

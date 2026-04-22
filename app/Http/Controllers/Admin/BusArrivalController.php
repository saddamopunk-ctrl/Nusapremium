<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\BusArrival;
use App\Models\Bus;
use Illuminate\Http\Request;

class BusArrivalController extends Controller
{
    public function index()
    {
        $arrivals = BusArrival::with('bus')
            ->orderBy('arrival_date', 'desc')
            ->paginate(15);
            
        $buses = Bus::where('is_active', true)->get();
            
        return view('admin.bus-arrivals.index', compact('arrivals', 'buses'));
    }

    public function store(Request $request)
    {
        $validated = $request->validate([
            'bus_id' => 'required|exists:buses,id',
            'arrival_date' => 'required|date',
            'status' => 'required|in:arrived,maintenance,ready',
            'notes' => 'nullable|string'
        ]);

        BusArrival::create($validated);

        return redirect()->back()->with('success', 'Data kedatangan armada berhasil disimpan dan disiapkan untuk besok.');
    }

    public function destroy(BusArrival $busArrival)
    {
        $busArrival->delete();
        return redirect()->back()->with('success', 'Data berhasil dihapus.');
    }
}

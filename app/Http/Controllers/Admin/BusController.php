<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Bus;
use App\Models\Seat;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Storage;

class BusController extends Controller
{
    public function index()
    {
        $buses = Bus::withCount('seats')->latest()->paginate(10);
        return view('admin.buses.index', compact('buses'));
    }

    public function create()
    {
        return view('admin.buses.create');
    }

    public function store(Request $request)
    {
        $validated = $request->validate([
            'name'         => 'required|string|max:255',
            'plate_number' => 'required|string|max:20|unique:buses',
            'type'         => 'required|in:economy,executive,sleeper',
            'image'        => 'nullable|image|mimes:jpeg,png,jpg,webp|max:2048',
            'total_seats'  => 'required|integer|min:10|max:60',
            'facilities'   => 'nullable|string|max:255',
            'is_active'    => 'boolean',
        ]);

        $validated['is_active'] = $request->boolean('is_active', true);

        if ($request->hasFile('image')) {
            $validated['image'] = $request->file('image')->store('buses', 'public');
        }

        $bus = Bus::create($validated);

        // Auto-generate kursi berdasarkan total_seats
        $this->generateSeats($bus);

        return redirect()->route('admin.buses.index')->with('success', "Bus {$bus->name} berhasil ditambahkan beserta {$bus->total_seats} kursi.");
    }

    public function show(Bus $bus)
    {
        $bus->load('seats');
        return view('admin.buses.show', compact('bus'));
    }

    public function edit(Bus $bus)
    {
        return view('admin.buses.edit', compact('bus'));
    }

    public function update(Request $request, Bus $bus)
    {
        $validated = $request->validate([
            'name'         => 'required|string|max:255',
            'plate_number' => 'required|string|max:20|unique:buses,plate_number,' . $bus->id,
            'type'         => 'required|in:economy,executive,sleeper',
            'image'        => 'nullable|image|mimes:jpeg,png,jpg,webp|max:2048',
            'facilities'   => 'nullable|string|max:255',
            'is_active'    => 'boolean',
        ]);

        $validated['is_active'] = $request->boolean('is_active', true);

        // Fitur menghapus foto secara eksplisit via checkbox
        if ($request->boolean('remove_image')) {
            if ($bus->image) {
                Storage::disk('public')->delete($bus->image);
                $validated['image'] = null;
            }
        } elseif ($request->hasFile('image')) {
            if ($bus->image) {
                Storage::disk('public')->delete($bus->image);
            }
            $validated['image'] = $request->file('image')->store('buses', 'public');
        }

        $bus->update($validated);

        return redirect()->route('admin.buses.index')->with('success', "Bus {$bus->name} berhasil diperbarui.");
    }

    public function destroy(Bus $bus)
    {
        try {
            $imagePath = $bus->image;
            $bus->delete(); // Soft delete
            
            // Opsional: Hapus file fisik mengikuti alur requirement hapus foto armada
            if ($imagePath) {
                Storage::disk('public')->delete($imagePath);
            }
            
            return redirect()->route('admin.buses.index')->with('success', 'Bus berhasil dihapus.');
        } catch (\Illuminate\Database\QueryException $e) {
            return redirect()->route('admin.buses.index')->with('error', 'Bus tidak dapat dihapus karena sedang digunakan oleh rute, jadwal, atau transaksi tiket.');
        }
    }

    /**
     * Generate kursi otomatis: 1A, 1B, 2A, 2B, ...
     */
    private function generateSeats(Bus $bus): void
    {
        $columns    = ['A', 'B', 'C', 'D'];
        $seatsPerRow = 4;
        $totalRows  = (int) ceil($bus->total_seats / $seatsPerRow);
        $count      = 0;

        for ($row = 1; $row <= $totalRows; $row++) {
            foreach ($columns as $col) {
                if ($count >= $bus->total_seats) break;
                Seat::create([
                    'bus_id'      => $bus->id,
                    'seat_number' => $row . $col,
                    'seat_class'  => 'regular',
                    'is_active'   => true,
                ]);
                $count++;
            }
        }
    }
}

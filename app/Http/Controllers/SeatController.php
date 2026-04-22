<?php

namespace App\Http\Controllers;

use App\Models\Schedule;
use Illuminate\Http\Request;

class SeatController extends Controller
{
    public function show(Schedule $schedule)
    {
        if ($schedule->status !== 'scheduled') {
            return back()->with('error', 'Jadwal ini sudah tidak tersedia.');
        }

        $schedule->load(['bus.seats' => fn($q) => $q->where('is_active', true)->orderBy('seat_number'), 'route']);

        $bookedSeatIds = $schedule->bookedSeatIds();

        return view('seats.show', compact('schedule', 'bookedSeatIds'));
    }
}

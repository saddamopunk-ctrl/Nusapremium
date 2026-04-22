<?php

namespace App\Services;

use App\Models\Booking;
use App\Models\Payment;
use App\Models\Route;
use Illuminate\Support\Facades\DB;
use Carbon\Carbon;

class AnalyticsService
{
    /**
     * Get revenue data for the last 30 days.
     */
    public function getRevenueData()
    {
        $days = 30;
        $endDate = Carbon::today();
        $startDate = Carbon::today()->subDays($days - 1);

        $payments = Payment::where('status', 'confirmed')
            ->whereBetween('paid_at', [$startDate->startOfDay(), $endDate->endOfDay()])
            ->select(
                DB::raw('DATE(paid_at) as date'),
                DB::raw('SUM(amount) as total')
            )
            ->groupBy('date')
            ->orderBy('date')
            ->get()
            ->pluck('total', 'date')
            ->toArray();

        $data = [];
        $labels = [];
        for ($i = 0; $i < $days; $i++) {
            $date = $startDate->copy()->addDays($i)->format('Y-m-d');
            $labels[] = $startDate->copy()->addDays($i)->format('d M');
            $data[] = $payments[$date] ?? 0;
        }

        return [
            'labels' => $labels,
            'data' => $data,
            'total' => array_sum($data)
        ];
    }

    /**
     * Get booking status distribution.
     */
    public function getBookingStatusDistribution()
    {
        $stats = Booking::select('status', DB::raw('count(*) as count'))
            ->groupBy('status')
            ->get()
            ->pluck('count', 'status')
            ->toArray();

        $labels = ['Confirmed', 'Pending', 'Awaiting', 'Rejected', 'Cancelled'];
        $keys = ['confirmed', 'pending', 'awaiting_confirmation', 'rejected', 'cancelled'];
        $data = [];

        foreach ($keys as $key) {
            $data[] = $stats[$key] ?? 0;
        }

        return [
            'labels' => $labels,
            'data' => $data
        ];
    }

    /**
     * Get top 5 most popular routes.
     */
    public function getPopularRoutes()
    {
        return DB::table('bookings')
            ->join('schedules', 'bookings.schedule_id', '=', 'schedules.id')
            ->join('routes', 'schedules.route_id', '=', 'routes.id')
            ->select(
                'routes.origin',
                'routes.destination',
                DB::raw('COUNT(bookings.id) as total_bookings'),
                DB::raw('SUM(bookings.total_seats) as total_seats')
            )
            ->where('bookings.status', 'confirmed')
            ->groupBy('routes.id', 'routes.origin', 'routes.destination')
            ->orderByDesc('total_bookings')
            ->limit(5)
            ->get()
            ->map(function ($item) {
                return [
                    'label' => $item->origin . ' → ' . $item->destination,
                    'value' => $item->total_bookings
                ];
            });
    }

    /**
     * Get overall occupancy rate (percentage).
     */
    public function getOccupancyRate()
    {
        $schedules = DB::table('schedules')
            ->join('buses', 'schedules.bus_id', '=', 'buses.id')
            ->select(
                DB::raw('SUM(buses.total_seats) as total_capacity'),
                'schedules.id'
            )
            ->where('schedules.departure_time', '>=', Carbon::now()->subDays(7))
            ->groupBy('schedules.id', 'buses.total_seats')
            ->get();

        if ($schedules->isEmpty()) return 0;

        $totalCapacity = $schedules->sum('total_capacity');
        $totalBooked = DB::table('booking_seats')
            ->join('bookings', 'booking_seats.booking_id', '=', 'bookings.id')
            ->where('bookings.status', 'confirmed')
            ->whereIn('bookings.schedule_id', $schedules->pluck('id'))
            ->count();

        return $totalCapacity > 0 ? round(($totalBooked / $totalCapacity) * 100, 1) : 0;
    }
}

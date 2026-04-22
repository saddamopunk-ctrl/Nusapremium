<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Setting;
use Illuminate\Http\Request;

class DashboardController extends Controller
{
    /**
     * Tampilkan dashboard admin.
     */
    public function index(\App\Services\AnalyticsService $analyticsService)
    {
        $autoGenerate = Setting::get('auto_generate_schedules', false);
        
        $tomorrow = \Carbon\Carbon::tomorrow();
        $currentCount = \App\Models\Schedule::whereDate('departure_time', $tomorrow)->count();
        $quotaMet = $currentCount >= 3;

        $pricePerKm = Setting::get('price_per_km', 600);
        $pricePer250km = $pricePerKm * 250;

        // Analytics Data
        $revenueData = $analyticsService->getRevenueData();
        $bookingStats = $analyticsService->getBookingStatusDistribution();
        $popularRoutes = $analyticsService->getPopularRoutes();
        $occupancyRate = $analyticsService->getOccupancyRate();

        return view('admin.dashboard', compact(
            'autoGenerate', 
            'quotaMet', 
            'currentCount', 
            'pricePer250km',
            'revenueData',
            'bookingStats',
            'popularRoutes',
            'occupancyRate'
        ));
    }

    /**
     * Toggle status otomatisasi jadwal melalui AJAX.
     */
    public function toggleAutoSchedule(Request $request)
    {
        $status = $request->input('status', false);
        Setting::set('auto_generate_schedules', $status, 'boolean');

        $message = $status ? 'Sistem Otomatisasi AKTIF. Jadwal harian akan dibuat otomatis.' : 'Sistem Otomatisasi NONAKTIF.';

        // Jika baru saja diaktifkan, jalankan generator sekali secara instan
        if ($status) {
            try {
                \Illuminate\Support\Facades\Artisan::call('schedules:generate');
                $message .= ' 3 Jadwal baru untuk besok telah berhasil dibuat!';
            } catch (\Exception $e) {
                // Jangan gagalkan toggle jika generator hanya error (misal data sudah ada)
                \Illuminate\Support\Facades\Log::error('Auto Schedule Error: ' . $e->getMessage());
                $message .= ' (Catatan: Beberapa jadwal mungkin sudah ada sebelumnya).';
            }
        }

        return response()->json([
            'success' => true,
            'status'  => $status,
            'message' => $message
        ]);
    }

    /**
     * Memperbarui pengaturan biaya perjalanan (per KM).
     */
    public function updatePriceSetting(\Illuminate\Http\Request $request)
    {
        $request->validate([
            'price_per_250km' => 'required|numeric|min:1000',
        ]);

        $pricePer250km = $request->price_per_250km;
        $pricePerKm = (int) round($pricePer250km / 250);

        \App\Models\Setting::set('price_per_km', $pricePerKm, 'integer');

        return response()->json([
            'success' => true,
            'message' => "Biaya dasar berhasil diperbarui: Rp " . number_format($pricePer250km, 0, ',', '.') . " per 250 KM.",
            'price_per_km' => $pricePerKm
        ]);
    }
}

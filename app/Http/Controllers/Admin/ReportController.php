<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Booking;
use Illuminate\Http\Request;
use Carbon\Carbon;

class ReportController extends Controller
{
    /**
     * Menampilkan laporan bulanan transaksi yang berhasil.
     */
    public function monthly(Request $request)
    {
        $month = $request->get('month', now()->month);
        $year = $request->get('year', now()->year);

        // Ambil data transaksi yang statusnya 'confirmed' pada bulan & tahun tersebut
        // Menggunakan paid_at dari tabel payments untuk akurasi waktu keberhasilan transaksi
        $bookings = Booking::with(['user', 'schedule.route', 'payment'])
            ->where('status', 'confirmed')
            ->whereHas('payment', function($q) use ($month, $year) {
                $q->whereMonth('paid_at', $month)
                  ->whereYear('paid_at', $year);
            })
            ->latest()
            ->get();

        $stats = [
            'total_revenue'  => $bookings->sum('total_price'),
            'total_bookings' => $bookings->count(),
            'total_seats'    => $bookings->sum('total_seats'),
            'month_name'     => Carbon::create()->month($month)->translatedFormat('F'),
            'selected_month' => (int)$month,
            'selected_year'  => (int)$year,
        ];

        return view('admin.reports.monthly', compact('bookings', 'stats'));
    }

    /**
     * Menampilkan laporan mingguan transaksi yang berhasil.
     */
    public function weekly(Request $request)
    {
        // Default ke awal minggu ini (Senin) atau dari input tanggal
        $date = $request->get('date', now()->format('Y-m-d'));
        $startOfWeek = Carbon::parse($date)->startOfWeek(); // Senin
        $endOfWeek = Carbon::parse($date)->endOfWeek();     // Minggu

        $bookings = Booking::with(['user', 'schedule.route', 'payment'])
            ->where('status', 'confirmed')
            ->whereHas('payment', function($q) use ($startOfWeek, $endOfWeek) {
                $q->whereBetween('paid_at', [$startOfWeek, $endOfWeek]);
            })
            ->latest()
            ->get();

        $stats = [
            'total_revenue'  => $bookings->sum('total_price'),
            'total_bookings' => $bookings->count(),
            'total_seats'    => $bookings->sum('total_seats'),
            'start_date'     => $startOfWeek->translatedFormat('d M Y'),
            'end_date'       => $endOfWeek->translatedFormat('d M Y'),
            'selected_date'  => $date,
        ];

        return view('admin.reports.weekly', compact('bookings', 'stats'));
    }
}

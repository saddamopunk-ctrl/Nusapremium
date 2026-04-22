<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Booking;
use App\Services\BookingService;
use Illuminate\Http\Request;

class BookingController extends Controller
{
    public function index(Request $request)
    {
        $bookings = Booking::withTrashed()
            ->with(['user', 'schedule.route', 'schedule.bus', 'payment'])
            ->when($request->status, fn($q) => $q->where('status', $request->status))
            ->when($request->search, fn($q) => $q->where('booking_code', 'like', "%{$request->search}%")
                ->orWhereHas('user', fn($u) => $u->where('name', 'like', "%{$request->search}%"))
            )
            ->latest()
            ->paginate(15)
            ->withQueryString();

        $stats = [
            'total'     => Booking::count(),
            'pending'   => Booking::where('status', 'pending')->count(),
            'awaiting'  => Booking::where('status', 'awaiting_confirmation')->count(),
            'confirmed' => Booking::where('status', 'confirmed')->count(),
            'rejected'  => Booking::where('status', 'rejected')->count(),
            'cancelled' => Booking::whereIn('status', ['cancelled', 'expired'])->count(),
        ];

        return view('admin.bookings.index', compact('bookings', 'stats'));
    }

    public function show(Booking $booking)
    {
        $booking->load(['user', 'schedule.route', 'schedule.bus', 'bookingSeats.seat', 'payment.verifiedBy']);
        return view('admin.bookings.show', compact('booking'));
    }

    public function approve(Booking $booking, BookingService $bookingService)
    {
        if (in_array($booking->status, ['pending', 'awaiting_confirmation'])) {
            // Jika pending, kemungkinan belum ada data payment, maka default ke manual_admin
            $paymentMethod = ($booking->payment && $booking->payment->payment_method) 
                ? $booking->payment->payment_method 
                : 'manual_admin';
            
            $bookingService->confirmPayment($booking, $paymentMethod, true);
            
            // Kirim E-Ticket via WhatsApp
            \App\Services\WhatsappNotificationService::sendEticket($booking);

            return back()->with('success', 'Transaksi berhasil dikonfirmasi dan E-Ticket terkirim!');
        }
        return back()->with('error', 'Hanya transaksi berstatus pending atau menunggu konfirmasi yang dapat disetujui.');
    }

    public function reject(Request $request, Booking $booking, BookingService $bookingService)
    {
        $request->validate([
            'rejection_reason' => 'required|string|max:500',
        ]);

        if ($booking->status !== 'awaiting_confirmation') {
            return back()->with('error', 'Hanya transaksi yang menunggu konfirmasi yang dapat ditolak.');
        }

        $bookingService->rejectPayment($booking, $request->rejection_reason);

        return back()->with('success', 'Bukti pembayaran ditolak. User dapat mengunggah ulang bukti baru.');
    }

    public function cancel(Booking $booking, BookingService $bookingService)
    {
        if (in_array($booking->status, ['pending', 'awaiting_confirmation', 'confirmed'])) {
            $bookingService->cancelBooking($booking);
            return back()->with('success', 'Transaksi berhasil dibatalkan oleh Admin.');
        }
        return back()->with('error', 'Transaksi dalam status ini tidak dapat dibatalkan.');
    }

    public function destroy(Booking $booking, BookingService $bookingService)
    {
        // Membatalkan pesanan untuk membebaskan kursi jika status belum dibatalkan/kadaluarsa
        if (!in_array($booking->status, ['cancelled', 'expired'])) {
            $bookingService->cancelBooking($booking);
        }

        // Hapus permanen pesanan dari database
        $booking->forceDelete();

        return back()->with('success', 'Transaksi berhasil dihapus permanen dari sistem.');
    }

    public function ticket(Booking $booking)
    {
        if ($booking->status !== 'confirmed') {
            return back()->with('error', 'Hanya tiket yang sudah dikonfirmasi yang dapat dicetak.');
        }

        $booking->load(['user', 'schedule.route', 'schedule.bus', 'bookingSeats.seat']);

        return view('admin.bookings.ticket', compact('booking'));
    }
}

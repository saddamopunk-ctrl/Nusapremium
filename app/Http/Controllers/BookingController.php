<?php

namespace App\Http\Controllers;

use App\Exceptions\ScheduleUnavailableException;
use App\Exceptions\SeatsAlreadyBookedException;
use App\Models\Booking;
use App\Models\Schedule;
use App\Services\BookingService;
use Illuminate\Http\Request;

class BookingController extends Controller
{
    public function __construct(private BookingService $bookingService)
    {
    }

    /**
     * Tampilkan form konfirmasi booking (POST dari seat selection).
     */
    public function create(Request $request)
    {
        $request->validate([
            'schedule_id' => 'required|exists:schedules,id',
            'seat_ids' => 'required|array|min:1|max:6',
            'seat_ids.*' => 'required|exists:seats,id',
        ]);

        $schedule = Schedule::with(['bus', 'route', 'bus.seats'])->findOrFail($request->schedule_id);
        $selectedSeats = $schedule->bus->seats->whereIn('id', $request->seat_ids)->values();

        return view('bookings.create', compact('schedule', 'selectedSeats'));
    }

    /**
     * Proses pembuatan booking dengan concurrency control.
     */
    public function store(Request $request)
    {
        $request->validate([
            'schedule_id' => 'required|exists:schedules,id',
            'seat_ids' => 'required|array|min:1',
            'seat_ids.*' => 'required|exists:seats,id',
            'passengers' => 'required|array',
            'passengers.*.name' => 'required|string|max:255',
            'passengers.*.id_number' => 'nullable|string|max:50',
            'payment_type' => 'required|in:online,cash_on_counter',
        ]);

        try {
            $booking = $this->bookingService->createBooking(
                userId: auth()->id(),
                scheduleId: $request->schedule_id,
                seatIds: $request->seat_ids,
                passengerData: $request->passengers,
                paymentType: $request->payment_type
            );

            return redirect()
                ->route('bookings.show', $booking)
                ->with('success', "Booking {$booking->booking_code} berhasil! Selesaikan pembayaran sebelum {$booking->expires_at->format('H:i')}.");

        } catch (SeatsAlreadyBookedException $e) {
            return back()->withErrors(['seats' => $e->getMessage()])->withInput();

        } catch (ScheduleUnavailableException $e) {
            return back()->withErrors(['schedule' => $e->getMessage()])->withInput();

        } catch (\Exception $e) {
            if ($e instanceof \Illuminate\Database\QueryException) {
                if ($e->getCode() === '23000') {
                    return back()->withErrors(['seats' => 'Kursi sudah dipesan orang lain. Silakan pilih kursi lain.'])->withInput();
                }
            }
            return back()->withErrors(['payment_type' => $e->getMessage()])->withInput();
        }
    }

    /**
     * Detail booking (termasuk halaman pembayaran).
     */
    public function show(Booking $booking)
    {
        abort_unless(auth()->id() === $booking->user_id, 403);

        $booking->load(['bookingSeats.seat', 'schedule.route', 'schedule.bus', 'payment']);

        // Auto expire jika melewati batas waktu
        if ($booking->isExpired()) {
            $booking->update(['status' => 'expired']);
        }

        return view('bookings.show', compact('booking'));
    }

    /**
     * Proses pengiriman bukti transfer/pembayaran oleh pengguna.
     */
    public function confirmPayment(Request $request, Booking $booking)
    {
        abort_unless(auth()->id() === $booking->user_id, 403);

        $request->validate([
            'payment_method' => 'required|string|in:BCA,Bank Mandiri,BNI,BRI,BCA VA,Mandiri VA,BNI VA,GoPay,OVO,DANA,ShopeePay',
            'payment_proof' => 'required|image|mimes:jpeg,png,jpg,webp|max:2048',
        ]);

        try {
            // Upload Foto
            $path = $request->file('payment_proof')->store('payment_proofs', 'public');

            // Ganti status menjadi Menunggu Konfirmasi
            $this->bookingService->submitPaymentProof($booking, $request->payment_method, $path);

            return redirect()->route('bookings.show', $booking)->with('success', 'Bukti pembayaran berhasil dikirim. Menunggu verifikasi admin!');
        } catch (\Exception $e) {
            return back()->withErrors(['payment' => $e->getMessage()]);
        }
    }

    /**
     * Batalkan booking.
     */
    public function cancel(Booking $booking)
    {
        abort_unless(auth()->id() === $booking->user_id, 403);
        abort_unless($booking->status === 'pending', 403, 'Hanya booking pending yang dapat dibatalkan.');

        $this->bookingService->cancelBooking($booking);

        return redirect()->route('bookings.history')->with('success', 'Booking berhasil dibatalkan.');
    }

    /**
     * Riwayat booking user.
     */
    public function history()
    {
        $bookings = auth()->user()->bookings()
            ->with(['schedule.route', 'schedule.bus', 'payment'])
            ->latest()
            ->paginate(10);

        return view('bookings.history', compact('bookings'));
    }

    /**
     * Hapus (soft delete) booking dari riwayat.
     */
    public function destroy(Booking $booking)
    {
        abort_unless(auth()->id() === $booking->user_id, 403);

        $booking->delete();

        return redirect()->route('bookings.history')->with('success', 'Riwayat pesanan berhasil dihapus.');
    }

    /**
     * Cetak tiket untuk user (E-Ticket).
     */
    public function ticket(Booking $booking)
    {
        abort_unless(auth()->id() === $booking->user_id, 403);

        if ($booking->status !== 'confirmed') {
            return redirect()->route('bookings.show', $booking)->with('error', 'Tiket belum tersedia. Selesaikan pembayaran terlebih dahulu.');
        }

        $booking->load(['user', 'schedule.route', 'schedule.bus', 'bookingSeats.seat']);

        return view('admin.bookings.ticket', compact('booking'));
    }
}

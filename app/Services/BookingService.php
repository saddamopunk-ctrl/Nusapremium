<?php

namespace App\Services;

use App\Exceptions\ScheduleUnavailableException;
use App\Exceptions\SeatsAlreadyBookedException;
use App\Models\Booking;
use App\Models\BookingSeat;
use App\Models\Payment;
use App\Models\Schedule;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Str;

class BookingService
{
    /**
     * Membuat booking baru dengan concurrency control 3 lapisan.
     *
     * @throws SeatsAlreadyBookedException
     * @throws ScheduleUnavailableException
     */
    public function createBooking(
        int $userId,
        int $scheduleId,
        array $seatIds,
        array $passengerData,
        string $paymentType = 'online'
    ): Booking {
        return DB::transaction(function () use ($userId, $scheduleId, $seatIds, $passengerData, $paymentType) {

            // =========================================================
            // LAPISAN 2: Pessimistic Locking
            // Kunci baris schedule selama transaksi berlangsung.
            // Transaksi lain yang mencoba lock baris yang sama akan
            // MENUNGGU hingga transaksi ini selesai (commit/rollback).
            // =========================================================
            $schedule = Schedule::lockForUpdate()->findOrFail($scheduleId);

            // Cek apakah jadwal masih bisa dipesan
            if ($schedule->status !== 'scheduled') {
                throw new ScheduleUnavailableException(
                    "Jadwal ini berstatus '{$schedule->status}' dan tidak dapat dipesan."
                );
            }

            // =========================================================
            // LAPISAN 3: Validasi ketersediaan kursi POST-LOCK
            // Query ini dijalankan SETELAH lock diperoleh, sehingga
            // hasil query ini adalah kondisi terkini yang akurat.
            // =========================================================
            $occupiedSeatIds = BookingSeat::query()
                ->where('schedule_id', $scheduleId)
                ->whereHas('booking', fn($q) => $q->whereIn('status', ['pending', 'awaiting_confirmation', 'confirmed']))
                ->pluck('seat_id')
                ->toArray();

            $conflicts = array_intersect($seatIds, $occupiedSeatIds);

            if (!empty($conflicts)) {
                // Cari nomor kursi yang bentrok untuk pesan error yang jelas
                $conflictingNumbers = BookingSeat::query()
                    ->whereIn('seat_id', $conflicts)
                    ->where('schedule_id', $scheduleId)
                    ->with('seat')
                    ->get()
                    ->pluck('seat.seat_number')
                    ->implode(', ');

                throw new SeatsAlreadyBookedException(
                    "Kursi berikut sudah dipesan: {$conflictingNumbers}. Silakan pilih kursi lain."
                );
            }

            // Hitung total harga
            $basePrice = count($seatIds) * $schedule->price;
            $adminFee = 0;

            if ($paymentType === 'cash_on_counter') {
                $adminFee = 20000 * count($seatIds);
            }
            
            $totalPrice = $basePrice + $adminFee;

            // Tentukan Waktu Kedaluwarsa berdasarkan Metode Pembayaran
            if ($paymentType === 'cash_on_counter') {
                $expiresAt = $schedule->departure_time->subMinutes(30);
                if (now()->greaterThanOrEqualTo($expiresAt)) {
                    throw new \Exception("Maaf, pemesanan dengan bayar di loket hanya bisa dilakukan maksimal 30 menit sebelum keberangkatan.");
                }
            } else {
                $expiresAt = now()->addMinutes(15);
            }

            // Buat booking header
            $booking = Booking::create([
                'booking_code' => $this->generateBookingCode(),
                'user_id'      => $userId,
                'schedule_id'  => $scheduleId,
                'total_seats'  => count($seatIds),
                'total_price'  => $totalPrice,
                'status'       => 'pending',
                'expires_at'   => $expiresAt,
            ]);

            // =========================================================
            // LAPISAN 1: Insert dengan DB UNIQUE constraint sebagai safety net.
            // Jika ada race condition yang lolos lapisan 2 & 3 (sangat jarang),
            // MySQL akan menolak INSERT dan melempar QueryException (23000).
            // =========================================================
            foreach ($seatIds as $index => $seatId) {
                BookingSeat::create([
                    'booking_id'          => $booking->id,
                    'schedule_id'         => $scheduleId,
                    'seat_id'             => $seatId,
                    'passenger_name'      => $passengerData[$index]['name'],
                    'passenger_id_number' => $passengerData[$index]['id_number'] ?? null,
                    'price'               => $schedule->price,
                ]);
            }

            // Buat record payment dengan status pending
            Payment::create([
                'booking_id'     => $booking->id,
                'amount'         => $totalPrice,
                'status'         => 'pending',
                'payment_method' => $paymentType === 'cash_on_counter' ? 'Loket / Cash' : null,
            ]);

            return $booking->load(['bookingSeats.seat', 'schedule.route', 'payment']);
        });
    }

    /**
     * Submit bukti pembayaran (Transfer bank/E-wallet Manual).
     * Mengubah status menjadi awaiting_confirmation (Menunggu admin).
     */
    public function submitPaymentProof(Booking $booking, string $paymentMethod, string $paymentProofPath): Booking
    {
        return DB::transaction(function () use ($booking, $paymentMethod, $paymentProofPath) {
            if ($booking->isExpired() && $booking->status !== 'awaiting_confirmation') {
                $booking->update(['status' => 'expired']);
                throw new \Exception('Booking sudah kadaluwarsa.');
            }

            // Ganti status agar kursi tetap terkunci
            $booking->update(['status' => 'awaiting_confirmation']);

            $booking->payment()->update([
                'payment_method' => $paymentMethod,
                'payment_proof'  => $paymentProofPath,
                'status'         => 'awaiting_confirmation',
                // belum set paid_at karena admin belum cek
            ]);

            return $booking->fresh();
        });
    }

    /**
     * Konfirmasi pembayaran booking.
     */
    public function confirmPayment(Booking $booking, string $paymentMethod, bool $forceConfirm = false): Booking
    {
        return DB::transaction(function () use ($booking, $paymentMethod, $forceConfirm) {
            if (!$forceConfirm && $booking->isExpired()) {
                $booking->update(['status' => 'expired']);
                throw new \Exception('Booking sudah kadaluwarsa.');
            }

            $booking->update(['status' => 'confirmed']);

            $booking->payment()->updateOrCreate([], [
                'payment_method' => $paymentMethod,
                'status'         => 'paid',
                'paid_at'        => now(),
                'verified_by'    => auth()->id(),
            ]);

            return $booking->fresh();
        });
    }

    /**
     * Tolak bukti pembayaran yang tidak valid.
     * User bisa mengunggah ulang bukti baru.
     */
    public function rejectPayment(Booking $booking, string $reason): Booking
    {
        return DB::transaction(function () use ($booking, $reason) {
            // Kembalikan ke pending agar user bisa upload ulang
            $booking->update([
                'status'     => 'pending',
                'expires_at' => now()->addMinutes(30), // Beri waktu 30 menit untuk upload ulang
            ]);

            $booking->payment()->update([
                'status'        => 'rejected',
                'admin_notes'   => $reason,
                'rejected_at'   => now(),
                'verified_by'   => auth()->id(),
                'payment_proof' => null, // Hapus bukti lama
            ]);

            return $booking->fresh();
        });
    }

    /**
     * Batalkan booking.
     */
    public function cancelBooking(Booking $booking): Booking
    {
        return DB::transaction(function () use ($booking) {
            $booking->update(['status' => 'cancelled']);
            
            // Lepaskan kunci layer 3 database dengan menghapus booking_seats 
            // agar kursi-kursi tersebut bisa dipesan ulang oleh penumpang lain
            $booking->bookingSeats()->delete();
            
            return $booking;
        });
    }

    /**
     * Generate kode booking unik: BUS-YYYYMMDD-XXXX
     */
    private function generateBookingCode(): string
    {
        do {
            $code = 'BUS-' . now()->format('Ymd') . '-' . strtoupper(Str::random(6));
        } while (Booking::where('booking_code', $code)->exists());

        return $code;
    }
}

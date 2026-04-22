<?php

namespace App\Services;

use App\Models\Booking;
use Illuminate\Support\Facades\Http;
use Illuminate\Support\Facades\Log;

class WhatsappNotificationService
{
    /**
     * Kirim pesan WhatsApp Notifikasi e-Ticket secara asinkron atau sinkronous bergantung kebutuhan.
     * Menggunakan Fonnte API Gateway.
     */
    public static function sendEticket(Booking $booking): bool
    {
        // Pastikan relasi sudah te-load
        $booking->loadMissing(['user', 'schedule.route', 'schedule.bus']);

        $user = $booking->user;
        // Pengecekan ekstra apabila nomor pengguna tidak tersimpan di field whatsapp
        $targetNumber = $user->whatsapp ?? $user->phone ?? null;

        if (!$targetNumber) {
            Log::warning("Gagal mengirim e-Ticket WA untuk Booking {$booking->booking_code}: Nomor WhatsApp pengguna tidak ditemukan.");
            return false;
        }

        $message = self::buildMessage($booking);

        $token = env('FONNTE_TOKEN');

        if (empty($token)) {
            // [AMAN/SIMULASI] Bila admin belum mengisi FONNTE_TOKEN, buang ke file Log agar sistem tidak error.
            Log::info("=== SIMULASI E-TICKET WHATSAPP (Token Kosong) ===\nKe: {$targetNumber}\nPesan:\n{$message}\n===============================");
            return true;
        }

        // Jalankan pengiriman melalui API Asli
        try {
            $response = Http::withHeaders([
                'Authorization' => $token
            ])->post('https://api.fonnte.com/send', [
                'target'  => $targetNumber,
                'message' => $message,
                'delay'   => '1', 
                'countryCode' => '62', // Otomatis mengasumsikan +62 jika angka diawali 08
            ]);

            $json = $response->json();

            if ($response->successful() && isset($json['status']) && $json['status'] == true) {
                Log::info("E-Ticket WA untuk {$booking->booking_code} sukses terkirim ke {$targetNumber}.");
                return true;
            } else {
                Log::error("Fonnte API gagal memproses pengiriman WA ke {$targetNumber}. Reason: " . json_encode($json));
                return false;
            }
        } catch (\Exception $e) {
            Log::error("Fonnte API HTTP Exception saat mengirim WA ke {$targetNumber}: " . $e->getMessage());
            return false;
        }
    }

    /**
     * Pola Teks dinamis khusus struk pembayaran E-Ticket
     */
    private static function buildMessage(Booking $booking): string
    {
        $userName = $booking->user->name;
        $code = $booking->booking_code;
        $method = $booking->payment ? $booking->payment->payment_method : 'Otomatis';
        $priceFormat = number_format((float) $booking->total_price, 0, ',', '.');
        
        $origin = $booking->schedule->route->origin;
        $destination = $booking->schedule->route->destination;
        $departureDate = $booking->schedule->departure_time->translatedFormat('l, d F Y H:i');
        
        $bus = $booking->schedule->bus->name . ' (' . ucfirst($booking->schedule->bus->type) . ')';
        
        // Kumpulkan Nomor Kursi Array
        $seats = $booking->bookingSeats->map(function ($bs) {
            return $bs->seat->seat_number;
        })->implode(', ');

        return "✅ *PEMBAYARAN DITERIMA*
Halo {$userName},
Terima kasih! Pembayaran untuk Booking *{$code}* via *{$method}* sebesar Rp {$priceFormat} telah lunas.

*🎟️ RINCIAN E-TICKET ANDA:*
Rute: {$origin} ➡️ {$destination}
Waktu: {$departureDate} WIB
Bus: {$bus}
Nomor Kursi: *{$seats}*

💡 _Harap tunjukkan pesan resmi dari BusTicket Official ini kepada petugas terminal kami saat Boarding. Selamat menikmati perjalanan Anda._";
    }
}

<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\City;
use App\Models\Schedule;
use App\Models\User;
use App\Models\Booking;
use App\Models\Payment;
use App\Services\BookingService;
use App\Services\CityDistanceService;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Hash;
use Illuminate\Support\Str;

class ManualBookingController extends Controller
{
    /**
     * Tampilkan halaman/form utama pencarian dan pemesanan manual
     */
    public function index()
    {
        $allCitiesData = CityDistanceService::CITIES;
        
        $citiesData = [];
        foreach ($allCitiesData as $name => $data) {
            if (in_array($data['type'], ['kota', 'kabupaten'])) {
                $citiesData[$name] = $data;
            }
        }
        
        $cities = array_keys($citiesData);
        sort($cities);

        $todaysSchedules = Schedule::with(['bus', 'route'])
            ->whereDate('departure_time', now()->toDateString())
            ->where('status', 'scheduled')
            ->orderBy('departure_time', 'asc')
            ->take(8)
            ->get()->map(function (\App\Models\Schedule $schedule) {
                $schedule->available_seats = $schedule->availableSeatsCount();
                return $schedule;
            });

        $tomorrowSchedules = Schedule::with(['bus', 'route'])
            ->whereDate('departure_time', now()->addDay()->toDateString())
            ->where('status', 'scheduled')
            ->orderBy('departure_time', 'asc')
            ->take(8)
            ->get()->map(function (\App\Models\Schedule $schedule) {
                $schedule->available_seats = $schedule->availableSeatsCount();
                return $schedule;
            });

        return view('admin.bookings.manual', compact('cities', 'todaysSchedules', 'tomorrowSchedules'));
    }

    /**
     * API untuk mengambil jadwal berdasarkan rute dan tanggal
     */
    public function getSchedules(Request $request)
    {
        $request->validate([
            'origin'      => 'required|string',
            'destination' => 'required|string',
            'date'        => 'required|date',
        ]);

        $schedules = Schedule::search(
            $request->origin,
            $request->destination,
            $request->date
        )
        ->get()
        ->map(function (\App\Models\Schedule $schedule) {
            $schedule->available_seats = $schedule->availableSeatsCount();
            return clone $schedule;
        });

        // Load relasi wajib
        $schedules->load(['bus', 'route']);

        return response()->json($schedules);
    }

    /**
     * API untuk mengambil seat map detail berdasarkan schedule_id
     */
    public function getSeats(Schedule $schedule)
    {
        $schedule->load(['bus', 'bus.seats']);
        
        $bookedSeats = $schedule->bookedSeatIds();

        $seats = $schedule->bus->seats->map(function($seat) use ($bookedSeats) {
            return [
                'id' => $seat->id,
                'seat_number' => $seat->seat_number,
                'is_available' => !in_array($seat->id, $bookedSeats)
            ];
        });

        return response()->json([
            'schedule' => [
                'id' => $schedule->id,
                'price' => $schedule->price,
            ],
            'bus' => [
                'name' => $schedule->bus->name,
                'total_seats' => $schedule->bus->total_seats,
            ],
            'seats' => $seats
        ]);
    }

    /**
     * Proses pembuatan pesanan manual dan sekaligus pelunasan (Cash)
     */
    public function store(Request $request, BookingService $bookingService)
    {
        $request->validate([
            'schedule_id'            => 'required|exists:schedules,id',
            'seat_ids'               => 'required|array|min:1',
            'seat_ids.*'             => 'required|exists:seats,id',
            'customer_name'          => 'required|string|max:255',
            'customer_phone'         => 'required|string|max:20',
            // Kita juga membutuhkan data penumpang (asumsi penumpang adalah customer)
            'passengers'             => 'nullable|array',
            'passengers.*.name'      => 'nullable|string|max:255',
            'passengers.*.id_number' => 'nullable|string|max:50',
        ]);

        try {
            // 1. Cari atau Buat Akun Pengguna (Guest mode otomatisasi)
            $phone = preg_replace('/[^0-9]/', '', $request->customer_phone);
            
            // Format +62 handling
            if (str_starts_with($phone, '62')) {
                $phone = '0' . substr($phone, 2);
            }
            if (str_starts_with($phone, '8')) {
                $phone = '0' . $phone;
            }

            // Cari via WA atau Email (dummy) jika nomor terdaftar
            $user = User::where('whatsapp', $phone)->orWhere('phone', $phone)->first();

            if (!$user) {
                // Buat user dummy
                $dummyEmail = 'user_' . Str::random(8) . '@busticket.com';
                $user = User::create([
                    'name' => "{$request->customer_name} (Guest)",
                    'email' => $dummyEmail,
                    'phone' => $phone,
                    'whatsapp' => $phone,
                    'password' => Hash::make('busticket123'), // Default password
                    'role' => 'user'
                ]);
            }

            // Siapkan array penumpang. Jika tidak diisi detailnya, gunakan nama Customer
            $passengers = [];
            foreach ($request->seat_ids as $index => $seatId) {
                $pName = ($request->passengers && isset($request->passengers[$index]) && !empty($request->passengers[$index]['name'])) 
                            ? $request->passengers[$index]['name'] 
                            : $request->customer_name;
                            
                $passengers[] = [
                    'name'      => $pName,
                    'id_number' => null
                ];
            }

            // 2. Buat Booking memakai User ID
            $booking = $bookingService->createBooking(
                userId: $user->id,
                scheduleId: $request->schedule_id,
                seatIds: $request->seat_ids,
                passengerData: $passengers,
                paymentType: 'cash_on_counter'
            );

            // 3. Automatisasi Pembayaran Cash/Loket
            $paymentMethod = 'Tunai / Loket Terminal';
            
            // Konfirmasi payment langsung lewat service (bypass validasi proof photo)
            // Karena ini Admin, verifikasi dianggap valid tanpa perlu bukti upload.
            
            // Kita bypass BookingService confirmPayment yang butuh parameter path
            Payment::updateOrCreate(
                ['booking_id' => $booking->id],
                [
                    'amount' => $booking->total_price,
                    'payment_method' => $paymentMethod,
                    'status' => 'paid',
                    'verified_by' => auth()->id(),
                    'paid_at' => now(),
                    'payment_proof' => 'manual_admin_cash.jpg', // Placeholder string
                ]
            );

            $booking->update(['status' => 'confirmed']);

            // 4. Kirim e-tiket WA
            \App\Services\WhatsappNotificationService::sendEticket($booking);

            return response()->json([
                'success' => true,
                'message' => 'Pesanan berhasil dibuat. Tiket berstatus lunas.',
                'redirect_url' => route('admin.bookings.ticket', $booking->id)
            ]);

        } catch (\Exception $e) {
            return response()->json([
                'success' => false,
                'message' => $e->getMessage()
            ], 422);
        }
    }
}

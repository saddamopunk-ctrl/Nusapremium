<?php

namespace Tests\Feature\Pressman;

use App\Models\Bus;
use App\Models\Route;
use App\Models\Schedule;
use App\Models\User;
use App\Models\Booking;
use App\Models\BookingSeat;
use App\Models\Seat;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Tests\TestCase;

/**
 * Dimensi 4: Component Testing (Pengujian Komponen/Logika Bisnis)
 * Sesuai Pressman Bab 20: Memastikan logika internal aplikasi (perhitungan, penanganan data) benar.
 */
class ComponentTest extends TestCase
{
    use RefreshDatabase;

    public function test_schedule_booked_seats_logic()
    {
        $bus = Bus::factory()->create(['total_seats' => 4]);
        $seats = Seat::factory()->count(4)->create(['bus_id' => $bus->id, 'seat_class' => 'regular']);
        $schedule = Schedule::factory()->create(['bus_id' => $bus->id]);

        $user = User::factory()->create();
        $booking = Booking::factory()->create([
            'user_id' => $user->id,
            'schedule_id' => $schedule->id,
            'status' => 'confirmed',
        ]);

        BookingSeat::create([
            'booking_id' => $booking->id, 
            'schedule_id' => $schedule->id,
            'seat_id' => $seats[0]->id, 
            'passenger_name' => 'P1',
            'price' => $schedule->price
        ]);
        BookingSeat::create([
            'booking_id' => $booking->id, 
            'schedule_id' => $schedule->id,
            'seat_id' => $seats[1]->id, 
            'passenger_name' => 'P2',
            'price' => $schedule->price
        ]);

        $this->assertEquals(2, $schedule->availableSeatsCount());
        $this->assertCount(2, $schedule->bookedSeatIds());
    }

    public function test_booking_expiration_logic()
    {
        $user = User::factory()->create();
        $schedule = Schedule::factory()->create();
        $booking = Booking::factory()->create([
            'user_id' => $user->id,
            'schedule_id' => $schedule->id,
            'status' => 'pending',
            'expires_at' => now()->subMinute(),
        ]);

        $this->assertTrue($booking->isExpired());
    }
}

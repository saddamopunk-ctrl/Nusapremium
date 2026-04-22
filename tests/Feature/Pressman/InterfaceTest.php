<?php

namespace Tests\Feature\Pressman;

use App\Models\Bus;
use App\Models\Route;
use App\Models\Schedule;
use App\Models\User;
use App\Models\Seat;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Tests\TestCase;

/**
 * Dimensi 2: Interface Testing (Pengujian Antarmuka)
 * Sesuai Pressman Bab 20: Memastikan interaksi pengguna dengan sistem berjalan mulus dan validasi input bekerja.
 */
class InterfaceTest extends TestCase
{
    use RefreshDatabase;

    public function test_booking_form_validation_fails_with_invalid_data()
    {
        $user = User::factory()->create(['role' => 'user']);
        $response = $this->actingAs($user)->post(route('bookings.store'), []);

        $response->assertStatus(302);
        $response->assertSessionHasErrors(['schedule_id', 'seat_ids', 'passengers']);
    }

    public function test_booking_fails_if_no_seats_selected()
    {
        $user = User::factory()->create(['role' => 'user']);
        $schedule = Schedule::factory()->create();

        $response = $this->actingAs($user)->post(route('bookings.store'), [
            'schedule_id' => $schedule->id,
            'seat_ids' => [],
            'passengers' => [['name' => 'Test User']],
        ]);

        $response->assertSessionHasErrors(['seat_ids']);
    }

    public function test_interface_shows_success_message_after_booking()
    {
        $user = User::factory()->create(['role' => 'user']);
        $bus = Bus::factory()->create(['type' => 'executive']);
        $seat = Seat::factory()->create(['bus_id' => $bus->id, 'seat_class' => 'regular']);
        $schedule = Schedule::factory()->create(['bus_id' => $bus->id]);

        $response = $this->actingAs($user)->post(route('bookings.store'), [
            'schedule_id' => $schedule->id,
            'seat_ids' => [$seat->id],
            'passengers' => [
                ['name' => 'Budi Santoso', 'id_number' => '12345']
            ],
        ]);

        $response->assertStatus(302);
        $response->assertSessionHas('success');
        $response->assertRedirect();
    }
}

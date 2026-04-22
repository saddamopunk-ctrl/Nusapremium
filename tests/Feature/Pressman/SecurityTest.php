<?php

namespace Tests\Feature\Pressman;

use App\Models\User;
use App\Models\Booking;
use App\Models\Schedule;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Tests\TestCase;

/**
 * Dimensi 5: Security Testing (Pengujian Keamanan)
 * Sesuai Pressman Bab 20: Memastikan data pengguna terlindungi dan hak akses dibatasi sesuai peran.
 */
class SecurityTest extends TestCase
{
    use RefreshDatabase;

    public function test_user_cannot_view_someone_elses_booking()
    {
        $userA = User::factory()->create(['role' => 'user']);
        $userB = User::factory()->create(['role' => 'user']);
        $schedule = Schedule::factory()->create();

        $bookingB = Booking::factory()->create([
            'user_id' => $userB->id,
            'schedule_id' => $schedule->id,
            'status' => 'pending',
        ]);

        $response = $this->actingAs($userA)->get(route('bookings.show', $bookingB));
        $response->assertStatus(403);
    }

    public function test_admin_can_access_any_booking()
    {
        $admin = User::factory()->create(['role' => 'admin']);
        $user = User::factory()->create(['role' => 'user']);
        $schedule = Schedule::factory()->create();

        $booking = Booking::factory()->create([
            'user_id' => $user->id,
            'schedule_id' => $schedule->id,
            'status' => 'pending',
        ]);

        $response = $this->actingAs($admin)->get(route('admin.bookings.show', $booking));
        $response->assertStatus(200);
    }
}

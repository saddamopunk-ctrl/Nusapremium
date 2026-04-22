<?php

namespace Tests\Feature;

use App\Models\Booking;
use App\Models\Bus;
use App\Models\Route;
use App\Models\Schedule;
use App\Models\Seat;
use App\Models\User;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Illuminate\Support\Facades\DB;
use Tests\TestCase;

class PressmanTestingTest extends TestCase
{
    use RefreshDatabase;

    protected function setUp(): void
    {
        parent::setUp();
        // Create an admin user for initial setup if needed or just random users
    }

    /**
     * 1. Content Testing
     * Tujuan: Memastikan kebenaran informasi bus, rute, dan jadwal.
     */
    public function test_1_content_testing_landing_page_displays_active_buses()
    {
        $bus = Bus::factory()->create([
            'name' => 'Bus Kencana Test',
            'is_active' => true,
            'type' => 'executive'
        ]);

        $response = $this->get(route('home'));

        $response->assertStatus(200);
        $response->assertSee('Bus Kencana Test');
    }

    /**
     * 2. Interface Testing
     * Tujuan: Memastikan interaksi form dan feedback sukses/error berfungsi.
     */
    public function test_2_interface_testing_contact_form()
    {
        // Testing a contact form submission or a missing data form
        $response = $this->post(route('contact.store'), [
            'name' => 'John Doe',
            'email' => 'john@example.com',
            'message' => 'This is a test message'
        ]);

        // assuming redirect back with success
        $response->assertSessionHas('success');
    }

    /**
     * 3. Navigation Testing
     * Tujuan: Memastikan alur "Cari -> Kursi -> Tiket" tidak terputus.
     */
    public function test_3_navigation_testing_search_to_seat()
    {
        $user = User::factory()->create(['role' => 'user']);
        $bus = Bus::factory()->create(['is_active' => true]);
        $route = Route::factory()->create();
        $schedule = Schedule::factory()->create([
            'bus_id' => $bus->id,
            'route_id' => $route->id,
            'departure_time' => now()->addDays(1),
        ]);

        // Step 1: Search
        $response = $this->actingAs($user)->get(route('search.index'));
        $response->assertStatus(200);

        // Step 2: Access seat selection for schedule
        $response = $this->actingAs($user)->get(route('seats.show', $schedule));
        $response->assertStatus(200);
    }

    /**
     * 4. Component Testing
     * Tujuan: Memastikan perhitungan sisa kursi dan status booking benar di tingkat database.
     */
    public function test_4_component_testing_schedule_booked_seats_logic()
    {
        $user = User::factory()->create(['role' => 'user']);
        $bus = Bus::factory()->create();
        $schedule = Schedule::factory()->create(['bus_id' => $bus->id]);
        
        $seat1 = Seat::factory()->create(['bus_id' => $bus->id, 'seat_number' => '1', 'seat_class' => 'regular']);
        $seat2 = Seat::factory()->create(['bus_id' => $bus->id, 'seat_number' => '2', 'seat_class' => 'regular']);

        $booking = Booking::factory()->create([
            'user_id' => $user->id,
            'schedule_id' => $schedule->id,
            'status' => 'confirmed'
        ]);

        $booking->bookingSeats()->create(['seat_id' => $seat1->id, 'schedule_id' => $schedule->id, 'price' => 150000, 'passenger_name' => 'John', 'passenger_id_number' => '123']);
        $booking->bookingSeats()->create(['seat_id' => $seat2->id, 'schedule_id' => $schedule->id, 'price' => 150000, 'passenger_name' => 'Jane', 'passenger_id_number' => '124']);

        $this->assertEquals(2, $booking->bookingSeats()->count());
        $this->assertEquals('confirmed', $booking->status);
    }

    /**
     * 5. Configuration Testing
     * Tujuan: Kompatibilitas DB
     */
    public function test_5_configuration_testing_database_connection()
    {
        $connected = false;
        try {
            DB::connection()->getPdo();
            $connected = true;
        } catch (\Exception $e) {
            $connected = false;
        }

        $this->assertTrue($connected, 'Database configuration is invalid or connection failed.');
    }

    /**
     * 6. Security Testing
     * Tujuan: Melindungi data user.
     */
    public function test_6_security_testing_user_cannot_access_other_booking()
    {
        $user1 = User::factory()->create(['role' => 'user']);
        $user2 = User::factory()->create(['role' => 'user']);
        
        // Buat booking milik user 1
        $booking = Booking::factory()->create(['user_id' => $user1->id]);

        // User 2 mencoba akses booking milik User 1
        $response = $this->actingAs($user2)->get(route('bookings.show', $booking));
        
        // Assert dilarang (bisa 403 atau 404 jika di block di query)
        $this->assertTrue(in_array($response->status(), [403, 404]), 'Security constraint failed. Expected 403 or 404, got ' . $response->status());
    }

    /**
     * 7. Performance Testing
     * Tujuan: Respon < 500ms
     */
    public function test_7_performance_testing_response_time()
    {
        $start = microtime(true);
        $response = $this->get(route('home'));
        $end = microtime(true);

        $duration = ($end - $start) * 1000; // in milliseconds

        $response->assertStatus(200);
        $this->assertLessThan(500, $duration, "Page loaded in {$duration}ms, which is slower than 500ms");
    }
}

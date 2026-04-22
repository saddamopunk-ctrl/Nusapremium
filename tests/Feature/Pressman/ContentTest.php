<?php

namespace Tests\Feature\Pressman;

use App\Models\Bus;
use App\Models\Route;
use App\Models\Schedule;
use App\Models\User;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Tests\TestCase;

/**
 * Dimensi 1: Content Testing (Pengujian Konten)
 * Sesuai Pressman Bab 20: Memastikan kebenaran, estetika, dan kegunaan konten.
 */
class ContentTest extends TestCase
{
    use RefreshDatabase;

    public function test_landing_page_displays_active_buses_content()
    {
        $bus = Bus::factory()->create([
            'name' => 'Bus Kencana Test',
            'type' => 'executive',
            'is_active' => true,
        ]);

        $response = $this->get(route('home'));

        $response->assertStatus(200);
        $response->assertSee('Bus Kencana Test');
        $response->assertSee('executive');
    }

    public function test_search_results_display_correct_schedule_content()
    {
        $user = User::factory()->create(['role' => 'user']);
        $schedule = Schedule::factory()->create([
            'departure_time' => now()->addDays(1)->setHour(20)->setMinute(0),
            'status' => 'scheduled',
        ]);

        $response = $this->actingAs($user)->get(route('search.index', [
            'origin' => $schedule->route->origin,
            'destination' => $schedule->route->destination,
            'date' => now()->addDays(1)->format('Y-m-d'),
        ]));

        $response->assertStatus(200);
        $response->assertSee($schedule->bus->name);
        $response->assertSee($schedule->route->origin);
        $response->assertSee($schedule->route->destination);
        $response->assertSee(substr((string) $schedule->price, 0, 3)); 
    }
}

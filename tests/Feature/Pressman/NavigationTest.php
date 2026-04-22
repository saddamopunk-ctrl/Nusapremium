<?php

namespace Tests\Feature\Pressman;

use App\Models\Bus;
use App\Models\Route;
use App\Models\Schedule;
use App\Models\User;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Tests\TestCase;

/**
 * Dimensi 3: Navigation Testing (Pengujian Navigasi)
 * Sesuai Pressman Bab 20: Memastikan jalur navigasi logis, tautan bekerja, dan hak akses terjaga.
 */
class NavigationTest extends TestCase
{
    use RefreshDatabase;

    public function test_guest_is_redirected_to_login_for_user_features()
    {
        $response = $this->get(route('search.index'));
        $response->assertRedirect(route('login'));
    }

    public function test_regular_user_cannot_access_admin_dashboard()
    {
        $user = User::factory()->create(['role' => 'user']);
        $response = $this->actingAs($user)->get(route('admin.dashboard'));
        $response->assertStatus(403);
    }

    public function test_navigation_flow_from_search_to_seats()
    {
        $user = User::factory()->create(['role' => 'user']);
        $schedule = Schedule::factory()->create(['status' => 'scheduled']);

        $response = $this->actingAs($user)->get(route('seats.show', $schedule));

        $response->assertStatus(200);
        $response->assertSee('Pilih Kursi');
    }
}

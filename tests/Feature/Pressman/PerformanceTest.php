<?php

namespace Tests\Feature\Pressman;

use App\Models\User;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Tests\TestCase;

/**
 * Dimensi 6: Performance Testing (Pengujian Performa)
 * Sesuai Pressman Bab 20: Memastikan waktu respons aplikasi dapat diterima oleh pengguna.
 */
class PerformanceTest extends TestCase
{
    use RefreshDatabase;

    /**
     * Verifikasi waktu respons halaman utama.
     */
    public function test_home_page_response_time()
    {
        $startTime = microtime(true);
        
        $response = $this->get(route('home'));
        
        $endTime = microtime(true);
        $duration = ($endTime - $startTime) * 1000; // ms

        $response->assertStatus(200);
        
        // Target: Halaman utama harus dimuat dalam < 500ms pada lingkungan pengujian
        $this->assertLessThan(500, $duration, "Response time: {$duration}ms exceeds limit!");
    }

    /**
     * Verifikasi waktu respons pencarian jadwal.
     */
    public function test_search_results_response_time()
    {
        $user = User::factory()->create(['role' => 'user']);
        
        $startTime = microtime(true);
        
        $response = $this->actingAs($user)->get(route('search.index', [
            'origin' => 'Test',
            'destination' => 'Test',
            'date' => now()->format('Y-m-d')
        ]));
        
        $endTime = microtime(true);
        $duration = ($endTime - $startTime) * 1000;

        $response->assertStatus(200);
        
        // Target: Pencarian harus dimuat dalam < 800ms
        $this->assertLessThan(800, $duration, "Search response time: {$duration}ms exceeds limit!");
    }
}

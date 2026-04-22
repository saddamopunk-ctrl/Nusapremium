<?php

namespace Database\Seeders;

use App\Models\Route;
use Illuminate\Database\Seeder;

class RouteSeeder extends Seeder
{
    public function run(): void
    {
        $routes = [
            ['origin' => 'Jakarta',   'destination' => 'Surabaya',  'distance_km' => 789,  'duration_minutes' => 720],
            ['origin' => 'Jakarta',   'destination' => 'Yogyakarta','distance_km' => 575,  'duration_minutes' => 540],
            ['origin' => 'Jakarta',   'destination' => 'Semarang',  'distance_km' => 462,  'duration_minutes' => 420],
            ['origin' => 'Jakarta',   'destination' => 'Bandung',   'distance_km' => 150,  'duration_minutes' => 180],
            ['origin' => 'Surabaya',  'destination' => 'Yogyakarta','distance_km' => 320,  'duration_minutes' => 300],
            ['origin' => 'Surabaya',  'destination' => 'Malang',    'distance_km' => 90,   'duration_minutes' => 120],
            ['origin' => 'Yogyakarta','destination' => 'Semarang',  'distance_km' => 130,  'duration_minutes' => 150],
            ['origin' => 'Bandung',   'destination' => 'Yogyakarta','distance_km' => 420,  'duration_minutes' => 420],
            ['origin' => 'Semarang',  'destination' => 'Surabaya',  'distance_km' => 315,  'duration_minutes' => 300],
            ['origin' => 'Jakarta',   'destination' => 'Malang',    'distance_km' => 870,  'duration_minutes' => 840],
        ];

        foreach ($routes as $route) {
            Route::firstOrCreate(
                ['origin' => $route['origin'], 'destination' => $route['destination']],
                array_merge($route, ['is_active' => true])
            );
        }
    }
}

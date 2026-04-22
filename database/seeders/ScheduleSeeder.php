<?php

namespace Database\Seeders;

use App\Models\Bus;
use App\Models\Route;
use App\Models\Schedule;
use Illuminate\Database\Seeder;

class ScheduleSeeder extends Seeder
{
    public function run(): void
    {
        $buses  = Bus::where('is_active', true)->get();
        $routes = Route::where('is_active', true)->get();

        if ($buses->isEmpty() || $routes->isEmpty()) {
            $this->command->warn('Tidak ada bus atau rute aktif. Jalankan BusSeeder dan RouteSeeder terlebih dahulu.');
            return;
        }

        $scheduleData = [
            // Jakarta → Surabaya
            ['bus' => 0, 'route' => 0, 'depart' => '08:00', 'days' => 1, 'price' => 250000],
            ['bus' => 1, 'route' => 0, 'depart' => '20:00', 'days' => 1, 'price' => 400000],
            ['bus' => 4, 'route' => 0, 'depart' => '10:00', 'days' => 2, 'price' => 275000],

            // Jakarta → Yogyakarta
            ['bus' => 2, 'route' => 1, 'depart' => '07:00', 'days' => 1, 'price' => 200000],
            ['bus' => 0, 'route' => 1, 'depart' => '19:00', 'days' => 2, 'price' => 220000],

            // Jakarta → Bandung
            ['bus' => 3, 'route' => 3, 'depart' => '09:00', 'days' => 1, 'price' => 75000],
            ['bus' => 3, 'route' => 3, 'depart' => '13:00', 'days' => 1, 'price' => 75000],
            ['bus' => 3, 'route' => 3, 'depart' => '17:00', 'days' => 2, 'price' => 80000],

            // Surabaya → Malang
            ['bus' => 4, 'route' => 5, 'depart' => '06:00', 'days' => 1, 'price' => 50000],
            ['bus' => 4, 'route' => 5, 'depart' => '14:00', 'days' => 2, 'price' => 50000],
        ];

        foreach ($scheduleData as $data) {
            $bus   = $buses->get($data['bus']) ?? $buses->first();
            $route = $routes->get($data['route']) ?? $routes->first();

            $departureTime = now()->addDays($data['days'])->setTimeFromTimeString($data['depart']);
            $arrivalTime   = (clone $departureTime)->addMinutes($route->duration_minutes);

            // Cegah duplikat
            if (!Schedule::where('bus_id', $bus->id)->where('departure_time', $departureTime)->exists()) {
                Schedule::create([
                    'bus_id'         => $bus->id,
                    'route_id'       => $route->id,
                    'departure_time' => $departureTime,
                    'arrival_time'   => $arrivalTime,
                    'price'          => $data['price'],
                    'status'         => 'scheduled',
                ]);
            }
        }
    }
}

<?php

namespace Database\Factories;

use App\Models\Bus;
use App\Models\Route;
use App\Models\Schedule;
use Illuminate\Database\Eloquent\Factories\Factory;

class ScheduleFactory extends Factory
{
    protected $model = Schedule::class;

    public function definition(): array
    {
        return [
            'bus_id' => Bus::factory(),
            'route_id' => Route::factory(),
            'departure_time' => now()->addDays(1),
            'arrival_time' => now()->addDays(1)->addHours(8),
            'price' => $this->faker->numberBetween(150000, 450000),
            'status' => 'scheduled',
        ];
    }
}

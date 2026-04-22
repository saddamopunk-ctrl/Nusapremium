<?php

namespace Database\Factories;

use App\Models\Route;
use Illuminate\Database\Eloquent\Factories\Factory;

class RouteFactory extends Factory
{
    protected $model = Route::class;

    public function definition(): array
    {
        return [
            'origin' => $this->faker->city,
            'destination' => $this->faker->city,
            'distance_km' => $this->faker->numberBetween(100, 500),
            'duration_minutes' => $this->faker->numberBetween(240, 720), // 4-12 hours in minutes
            'is_active' => true,
        ];
    }
}

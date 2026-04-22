<?php

namespace Database\Factories;

use App\Models\Bus;
use Illuminate\Database\Eloquent\Factories\Factory;

class BusFactory extends Factory
{
    protected $model = Bus::class;

    public function definition(): array
    {
        return [
            'name' => $this->faker->company . ' Bus',
            'plate_number' => strtoupper($this->faker->bothify('?? #### ??')),
            'type' => $this->faker->randomElement(['economy', 'executive', 'sleeper']),
            'total_seats' => $this->faker->randomElement([30, 40, 50]),
            'facilities' => 'AC, WiFi, Toilet',
            'is_active' => true,
        ];
    }
}

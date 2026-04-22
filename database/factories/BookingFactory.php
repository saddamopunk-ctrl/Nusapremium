<?php

namespace Database\Factories;

use App\Models\Booking;
use App\Models\Schedule;
use App\Models\User;
use Illuminate\Database\Eloquent\Factories\Factory;
use Illuminate\Support\Str;

class BookingFactory extends Factory
{
    protected $model = Booking::class;

    public function definition(): array
    {
        return [
            'booking_code' => 'BK-' . strtoupper(Str::random(8)),
            'user_id' => User::factory(),
            'schedule_id' => Schedule::factory(),
            'total_seats' => 1,
            'total_price' => 100000,
            'status' => 'pending',
            'expires_at' => now()->addHours(2),
        ];
    }
}

<?php

namespace Database\Seeders;

use App\Models\Bus;
use App\Models\Seat;
use Illuminate\Database\Seeder;

class BusSeeder extends Seeder
{
    public function run(): void
    {
        $buses = [
            ['name' => 'Sinar Jaya Patas',   'plate_number' => 'B 1234 SJP', 'type' => 'executive', 'total_seats' => 40, 'facilities' => 'AC, WiFi, Toilet, Reclining Seat'],
            ['name' => 'Pahala Kencana',      'plate_number' => 'B 5678 PKN', 'type' => 'sleeper',   'total_seats' => 24, 'facilities' => 'AC, WiFi, Toilet, Sleeper Bed, USB Charger'],
            ['name' => 'Rosalia Indah',       'plate_number' => 'AD 1111 RIN', 'type' => 'executive', 'total_seats' => 36, 'facilities' => 'AC, WiFi, Selimut, Bantal'],
            ['name' => 'Bus Ekonomi 01',      'plate_number' => 'B 9999 EKO', 'type' => 'economy',   'total_seats' => 48, 'facilities' => 'AC'],
            ['name' => 'Executive Express',   'plate_number' => 'B 7777 EXP', 'type' => 'executive', 'total_seats' => 32, 'facilities' => 'AC, WiFi, Snack, USB Charger'],
        ];

        foreach ($buses as $busData) {
            $bus = Bus::firstOrCreate(
                ['plate_number' => $busData['plate_number']],
                array_merge($busData, ['is_active' => true])
            );

            // Generate kursi jika belum ada
            if ($bus->seats()->count() === 0) {
                $this->generateSeats($bus);
            }
        }
    }

    private function generateSeats(Bus $bus): void
    {
        $columns    = ['A', 'B', 'C', 'D'];
        $seatsPerRow = 4;
        $totalRows  = (int) ceil($bus->total_seats / $seatsPerRow);
        $count      = 0;

        for ($row = 1; $row <= $totalRows; $row++) {
            foreach ($columns as $col) {
                if ($count >= $bus->total_seats) break;
                Seat::create([
                    'bus_id'      => $bus->id,
                    'seat_number' => $row . $col,
                    'seat_class'  => ($row <= 2) ? 'premium' : 'regular',
                    'is_active'   => true,
                ]);
                $count++;
            }
        }
    }
}

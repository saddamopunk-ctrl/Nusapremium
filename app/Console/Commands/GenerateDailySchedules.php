<?php

namespace App\Console\Commands;

use App\Models\Bus;
use App\Models\Route;
use App\Models\Schedule;
use App\Models\Setting;
use Carbon\Carbon;
use Illuminate\Console\Command;

class GenerateDailySchedules extends Command
{
    /**
     * The name and signature of the console command.
     *
     * @var string
     */
    protected $signature = 'schedules:generate';

    /**
     * The console command description.
     *
     * @var string
     */
    protected $description = 'Automatically generate 3 bus schedules for tomorrow if enabled';

    /**
     * Execute the console command.
     */
    public function handle()
    {
        // 1. Cek apakah fitur otomatisasi aktif
        $isEnabled = Setting::get('auto_generate_schedules', false);

        if (!$isEnabled) {
            $this->info('Otomatisasi jadwal dimatikan. Melewati...');
            return;
        }

        $this->info('Menjalankan otomatisasi jadwal untuk besok...');

        $tomorrow = Carbon::tomorrow();

        // 2. Cek kuota harian (Maksimal 3 rute per hari)
        $existingCount = Schedule::whereDate('departure_time', $tomorrow)->count();
        if ($existingCount >= 3) {
            $this->info("Kuota jadwal untuk tanggal {$tomorrow->format('d M Y')} sudah terpenuhi ({$existingCount}/3).");
            return;
        }

        $remainingQuota = 3 - $existingCount;
        $this->info("Sisa kuota hari ini: {$remainingQuota} rute.");

        // 3. Ambil rute aktif secara acak sesuai sisa kuota
        $routes = Route::where('is_active', true)->inRandomOrder()->limit($remainingQuota)->get();

        if ($routes->isEmpty()) {
            $this->error('Tidak ada rute aktif ditemukan.');
            return;
        }

        // 4. Ambil bus aktif secara acak
        $buses = Bus::inRandomOrder()->limit($remainingQuota)->get();

        if ($buses->isEmpty()) {
            $this->error('Tidak ada bus ditemukan.');
            return;
        }

        $tomorrow = Carbon::tomorrow();
        $times = ['08:30:00', '14:00:00', '20:45:00'];
        $count = 0;

        foreach ($routes as $index => $route) {
            // Gunakan bus yang berbeda untuk setiap rute jika memungkinkan
            $bus = $buses[$index] ?? $buses->random();
            $departureTime = Carbon::parse($tomorrow->format('Y-m-d') . ' ' . $times[$index]);
            
            // Hitung estimasi waktu tiba (durasi rute)
            $arrivalTime = (clone $departureTime)->addMinutes($route->duration_minutes);

            // Hitung harga sesuai instruksi (Mengambil dari setting Admin)
            $pricePerKm = \App\Models\Setting::get('price_per_km', 600);
            $calculatedPrice = $route->distance_km * $pricePerKm;

            // Cek apakah BUS ini sudah ada jadwal di WAKTU ini (Mencegah Duplicate Entry)
            $exists = Schedule::where('bus_id', $bus->id)
                ->where('departure_time', $departureTime)
                ->exists();

            if (!$exists) {
                Schedule::create([
                    'bus_id'         => $bus->id,
                    'route_id'       => $route->id,
                    'departure_time' => $departureTime,
                    'arrival_time'   => $arrivalTime,
                    'price'          => $calculatedPrice,
                    'status'         => 'scheduled',
                ]);
                $count++;
                $this->line("Berhasil membuat jadwal: {$route->origin} -> {$route->destination} ({$departureTime->format('H:i')})");
            } else {
                $this->warn("Bus {$bus->id} sudah memiliki jadwal di jam {$departureTime->format('H:i')}. Melewati rute ini...");
            }
        }

        $this->info("Selesai! {$count} jadwal baru dibuat untuk tanggal {$tomorrow->format('d M Y')}.");
    }
}

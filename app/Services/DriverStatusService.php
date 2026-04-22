<?php

namespace App\Services;

use App\Models\Driver;
use App\Models\AdminWorkload;
use App\Notifications\DriverStatusChanged;
use Carbon\Carbon;
use Illuminate\Support\Facades\Notification;

class DriverStatusService
{
    /**
     * Report status dari supir.
     *
     * @param int $driverId
     * @param string $status   // harus salah satu: siap, menunggu, berangkat, kendala, istirahat
     * @param string|null $location
     * @param float|null $latitude
     * @param float|null $longitude
     * @return void
     */
    public function reportStatus(int $driverId, string $status, ?string $location = null, ?float $latitude = null, ?float $longitude = null): void
    {
        $driver = Driver::findOrFail($driverId);
        $driver->status = $status;
        $driver->last_reported_at = Carbon::now();
        if ($location !== null) {
            $driver->location = $location;
        }
        if ($latitude !== null && $longitude !== null) {
            $driver->latitude = $latitude;
            $driver->longitude = $longitude;
        }
        $driver->save();

        // Notifikasi ke semua admin
        $admins = \App\Models\User::where('role', 'admin')->get();
        Notification::send($admins, new DriverStatusChanged($driver));

        // Update beban kerja admin
        foreach ($admins as $admin) {
            $workload = AdminWorkload::firstOrCreate(['admin_id' => $admin->id]);
            $workload->incrementPending();
        }
    }

    /**
     * Logika otomatis yang dipanggil oleh heartbeat command.
     * Mengubah status driver berdasarkan jadwal bus yang terkait.
     */
    public function autoUpdateBasedOnSchedule(): void
    {
        $now = Carbon::now();
        $drivers = Driver::with('bus.schedules')->get();
        foreach ($drivers as $driver) {
            if (!$driver->bus) {
                continue;
            }
            // Ambil jadwal terbaru yang belum selesai
            $schedule = $driver->bus->schedules()
                ->where('departure_time', '<=', $now)
                ->orderByDesc('departure_time')
                ->first();

            if ($schedule) {
                if ($schedule->status === 'departed' && $driver->status !== 'berangkat') {
                    $driver->status = 'berangkat';
                } elseif ($now->diffInMinutes($schedule->departure_time) > 15 && $driver->status !== 'kendala') {
                    $driver->status = 'kendala';
                }
                $driver->save();
            }
        }
    }
}

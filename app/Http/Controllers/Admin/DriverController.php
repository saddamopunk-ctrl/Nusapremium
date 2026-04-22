<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Driver;
use App\Models\AdminWorkload;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Http;

class DriverController extends Controller
{
    public function index()
    {
        // Reset notifikasi admin ini (diasumsikan ketika membuka halaman ini dianggap 'membaca')
        $workload = AdminWorkload::where('admin_id', Auth::id())->first();
        if ($workload) {
            $workload->update(['pending_notifications' => 0]);
        }

        $drivers = Driver::with(['user', 'bus'])->latest('last_reported_at')->paginate(15);
        return view('admin.drivers.index', compact('drivers'));
    }

    public function show(Driver $driver)
    {
        $driver->load(['user', 'bus.schedules.route']);
        return view('admin.drivers.show_v3', compact('driver'));
    }

    /**
     * Get real-time position of the driver (JSON).
     */
    public function getPosition(Driver $driver)
    {
        try {
            // Coba tebak target berdasarkan status lokasi
            $target = str_replace('Menuju ', '', $driver->location);
            
            return response()->json([
                'latitude'  => (float)$driver->latitude,
                'longitude' => (float)$driver->longitude,
                'location'  => $driver->location,
                'target'    => 'Palu', // PAKSA PALU SEBAGAI TUJUAN AKHIR
                'last_reported_at' => $driver->last_reported_at?->diffForHumans() ?? '-',
                'status' => $driver->status
            ]);
        } catch (\Exception $e) {
            return response()->json([
                'error' => true,
                'message' => $e->getMessage()
            ], 500);
        }
    }

    /**
     * Simulate a movement along the current route (for demonstration).
     */
    /**
     * Simulate a movement along the current route using waypoints (Land-safe).
     */
    public function simulateUpdate(Request $request, Driver $driver)
    {
        try {
            $driver->load(['bus.schedules.route']);
            
            $originCity = 'Makassar';
            $destCity = 'Palu';

            // FORCE PALU FOR TODAY
            $destCity = 'Palu'; 

            if ($driver->bus && $driver->bus->schedules()->exists()) {
                $schedule = $driver->bus->schedules()
                    ->where('status', '!=', 'completed')
                    ->latest('departure_time')
                    ->first();

                if ($schedule && $schedule->route) {
                    $originCity = $schedule->route->origin;
                    $destCity = $schedule->route->destination;
                }
            }
            
            // PAKSA KE PALU (Membypass data salah di database)
            $destCity = 'Palu'; 
            $originCity = 'Makassar';

            $originCity = ucwords(trim($originCity));
            $destCity = ucwords(trim($destCity));

            $waypoints = $this->getPathWaypoints($originCity, $destCity);
            $cities = \App\Services\CityDistanceService::CITIES;
            
            // Cari titik start yang valid
            $startPoint = $cities['Makassar'];

            // FORCE RESET: Jika diminta atau data koordinat hilang
            if ($request->get('reset') == 1 || !$driver->latitude || !$driver->longitude) {
                $driver->latitude = $startPoint['lat'];
                $driver->longitude = $startPoint['lng'];
                $driver->location = "Menuju Palu";
            }

            // LOGIKA FORWARD-ONLY: Temukan waypoint terdekat saat ini
            $currentIndex = 0;
            $minDist = 999;
            foreach ($waypoints as $idx => $city) {
                if (!isset($cities[$city])) continue;
                $dist = sqrt(pow($cities[$city]['lat'] - (float)$driver->latitude, 2) + pow($cities[$city]['lng'] - (float)$driver->longitude, 2));
                if ($dist < $minDist) {
                    $minDist = $dist;
                    $currentIndex = $idx;
                }
            }

            // Target adalah waypoint BERIKUTNYA setelah yang terdekat
            $targetIndex = min($currentIndex + 1, count($waypoints) - 1);
            $targetCity = $waypoints[$targetIndex];
            
            // Jika sudah di paling akhir, tetap di akhir
            if ($currentIndex == count($waypoints) - 1) {
                $targetCity = $destCity;
            }

            $target = $cities[$targetCity];
            
            // ROAD-LOCKED MOTION (OSRM)
            // Ambil jalur jalan raya asli antara posisi sekarang ke target kota berikutnya
            $osrmUrl = "https://router.project-osrm.org/route/v1/driving/{$driver->longitude},{$driver->latitude};{$target['lng']},{$target['lat']}?overview=full&geometries=geojson";
            $response = Http::get($osrmUrl);
            
            if ($response->successful() && isset($response->json()['routes'][0])) {
                $geometry = $response->json()['routes'][0]['geometry']['coordinates'];
                // Ambil titik koordinat ke-5 atau ke-10 (tergantung panjang rute) untuk simulasi pergerakan 2 detik
                // Ini memastikan bus selalu 'menempel' di aspal jalan raya
                $nextPoint = count($geometry) > 5 ? $geometry[5] : end($geometry);
                
                $driver->latitude = (float)$nextPoint[1];
                $driver->longitude = (float)$nextPoint[0];
            } else {
                // Fallback jika API OSRM gagal (menggunakan matematika linear sementara)
                $dLat = (float)$target['lat'] - (float)$driver->latitude;
                $dLng = (float)$target['lng'] - (float)$driver->longitude;
                $distanceToTarget = sqrt(pow($dLat, 2) + pow($dLng, 2));
                $step = 0.025;
                $ratio = ($distanceToTarget > 0) ? ($step / $distanceToTarget) : 0;
                $driver->latitude = (float)$driver->latitude + ($dLat * min(1, $ratio));
                $driver->longitude = (float)$driver->longitude + ($dLng * min(1, $ratio));
            }

            if (isset($distanceToTarget) && $distanceToTarget < 0.01 && $targetCity == $destCity) {
                // Selesaikan perjalanan dan loop kembali ke Makassar
                $driver->latitude = $startPoint['lat'];
                $driver->longitude = $startPoint['lng'];
                $driver->location = "Menuju Palu";
            } else {
                $driver->location = "Menuju Palu";
            }

            // Buat array koordinat untuk garis rute di frontend
            $routeCoordinates = [];
            foreach ($waypoints as $city) {
                if (isset($cities[$city])) {
                    $routeCoordinates[] = [
                        'name' => $city,
                        'lat' => $cities[$city]['lat'],
                        'lng' => $cities[$city]['lng']
                    ];
                }
            }

            $driver->save(); // PAKSA SIMPAN KE DATABASE AGAR KOORDINAT BERUBAH

            return response()->json([
                'success'   => true,
                'latitude'  => (float)$driver->latitude,
                'longitude' => (float)$driver->longitude,
                'location'  => $driver->location,
                'target'    => 'Palu', // PAKSA PALU SEBAGAI TUJUAN AKHIR
                'next_waypoint' => $targetCity, // Simpan waypoint internal
                'route'     => $routeCoordinates,
                'debug'     => [
                    'origin' => 'Makassar',
                    'destination' => 'Palu',
                    'dist_to_target' => $distanceToTarget,
                    'step' => $step
                ]
            ]);
        } catch (\Exception $e) {
            return response()->json(['success' => false, 'message' => $e->getMessage()], 500);
        }
    }

    /**
     * Definisi jalur titik perantara agar tetap di darat (Sulawesi).
     */
    private function getPathWaypoints($origin, $destination)
    {
        // Jalur Pesisir Barat (Makassar ke Utara)
        // Urutan yang benar: Parepare -> Pinrang -> Polewali -> Majene -> Mamuju -> Mamuju Tengah -> Pasangkayu -> Donggala -> Palu
        $westCoastPath = ['Makassar', 'Maros', 'Pangkep', 'Barru', 'Parepare', 'Pinrang', 'Polewali', 'Majene', 'Mamuju', 'Mamuju Tengah', 'Pasangkayu', 'Donggala', 'Palu'];
        
        // Jalur Tengah/Timur (Makassar ke Palopo/Gorontalo)
        $centralPath = ['Makassar', 'Maros', 'Parepare', 'Sidrap', 'Wajo', 'Palopo', 'Masamba', 'Malili', 'Kolonodale', 'Ampana', 'Luwuk', 'Gorontalo'];

        if ($origin == 'Makassar') {
            if (in_array($destination, ['Palu', 'Mamuju', 'Majene', 'Polewali', 'Pasangkayu', 'Mamuju Tengah'])) {
                return $westCoastPath;
            }
            if (in_array($destination, ['Gorontalo', 'Palopo', 'Luwuk', 'Masamba', 'Soroako'])) {
                return $centralPath;
            }
        }

        return [$origin, $destination];
    }
}

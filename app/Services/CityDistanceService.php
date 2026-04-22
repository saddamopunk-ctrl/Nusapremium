<?php

namespace App\Services;

/**
 * Service untuk menyimpan data kota, kabupaten, dan kecamatan di Pulau Sulawesi
 * beserta koordinat GPS-nya. Digunakan untuk menghitung jarak antar lokasi
 * secara otomatis menggunakan rumus Haversine.
 */
class CityDistanceService
{
    /**
     * Daftar kota, kabupaten, dan kecamatan di Pulau Sulawesi.
     * Dikelompokkan berdasarkan provinsi.
     */
    public const CITIES = [
        // ══════════════════════════════════════════════
        // SULAWESI SELATAN
        // ══════════════════════════════════════════════
        // Kota
        'Makassar'              => ['lat' => -5.148,  'lng' => 119.432, 'type' => 'kota',      'provinsi' => 'Sulawesi Selatan'],
        'Parepare'              => ['lat' => -4.014,  'lng' => 119.625, 'type' => 'kota',      'provinsi' => 'Sulawesi Selatan'],
        'Palopo'                => ['lat' => -2.992,  'lng' => 120.197, 'type' => 'kota',      'provinsi' => 'Sulawesi Selatan'],
        // Kabupaten
        'Gowa'                  => ['lat' => -5.311,  'lng' => 119.737, 'type' => 'kabupaten', 'provinsi' => 'Sulawesi Selatan'],
        'Maros'                 => ['lat' => -5.003,  'lng' => 119.572, 'type' => 'kabupaten', 'provinsi' => 'Sulawesi Selatan'],
        'Pangkep'               => ['lat' => -4.739,  'lng' => 119.541, 'type' => 'kabupaten', 'provinsi' => 'Sulawesi Selatan'],
        'Barru'                 => ['lat' => -4.408,  'lng' => 119.621, 'type' => 'kabupaten', 'provinsi' => 'Sulawesi Selatan'],
        'Bone'                  => ['lat' => -4.537,  'lng' => 120.080, 'type' => 'kabupaten', 'provinsi' => 'Sulawesi Selatan'],
        'Soppeng'               => ['lat' => -4.334,  'lng' => 119.879, 'type' => 'kabupaten', 'provinsi' => 'Sulawesi Selatan'],
        'Wajo'                  => ['lat' => -4.052,  'lng' => 120.178, 'type' => 'kabupaten', 'provinsi' => 'Sulawesi Selatan'],
        'Sidrap'                => ['lat' => -3.967,  'lng' => 119.829, 'type' => 'kabupaten', 'provinsi' => 'Sulawesi Selatan'],
        'Pinrang'               => ['lat' => -3.785,  'lng' => 119.652, 'type' => 'kabupaten', 'provinsi' => 'Sulawesi Selatan'],
        'Enrekang'              => ['lat' => -3.574,  'lng' => 119.790, 'type' => 'kabupaten', 'provinsi' => 'Sulawesi Selatan'],
        'Luwu'                  => ['lat' => -3.298,  'lng' => 120.174, 'type' => 'kabupaten', 'provinsi' => 'Sulawesi Selatan'],
        'Tana Toraja'           => ['lat' => -3.075,  'lng' => 119.850, 'type' => 'kabupaten', 'provinsi' => 'Sulawesi Selatan'],
        'Toraja Utara'          => ['lat' => -2.952,  'lng' => 119.918, 'type' => 'kabupaten', 'provinsi' => 'Sulawesi Selatan'],
        'Luwu Utara'            => ['lat' => -2.549,  'lng' => 120.344, 'type' => 'kabupaten', 'provinsi' => 'Sulawesi Selatan'],
        'Luwu Timur'            => ['lat' => -2.594,  'lng' => 121.265, 'type' => 'kabupaten', 'provinsi' => 'Sulawesi Selatan'],
        'Takalar'               => ['lat' => -5.404,  'lng' => 119.458, 'type' => 'kabupaten', 'provinsi' => 'Sulawesi Selatan'],
        'Jeneponto'             => ['lat' => -5.551,  'lng' => 119.674, 'type' => 'kabupaten', 'provinsi' => 'Sulawesi Selatan'],
        'Bantaeng'              => ['lat' => -5.548,  'lng' => 119.952, 'type' => 'kabupaten', 'provinsi' => 'Sulawesi Selatan'],
        'Bulukumba'             => ['lat' => -5.453,  'lng' => 120.203, 'type' => 'kabupaten', 'provinsi' => 'Sulawesi Selatan'],
        'Selayar'               => ['lat' => -6.098,  'lng' => 120.505, 'type' => 'kabupaten', 'provinsi' => 'Sulawesi Selatan'],
        'Sinjai'                => ['lat' => -5.132,  'lng' => 120.263, 'type' => 'kabupaten', 'provinsi' => 'Sulawesi Selatan'],
        // Kecamatan penting
        'Malino'                => ['lat' => -5.267,  'lng' => 119.862, 'type' => 'kecamatan', 'provinsi' => 'Sulawesi Selatan'],
        'Sungguminasa'          => ['lat' => -5.209,  'lng' => 119.458, 'type' => 'kecamatan', 'provinsi' => 'Sulawesi Selatan'],
        'Watampone'             => ['lat' => -4.539,  'lng' => 120.324, 'type' => 'kecamatan', 'provinsi' => 'Sulawesi Selatan'],
        'Sengkang'              => ['lat' => -4.132,  'lng' => 120.002, 'type' => 'kecamatan', 'provinsi' => 'Sulawesi Selatan'],
        'Rappang'               => ['lat' => -3.946,  'lng' => 119.822, 'type' => 'kecamatan', 'provinsi' => 'Sulawesi Selatan'],
        'Rantepao'              => ['lat' => -2.971,  'lng' => 119.898, 'type' => 'kecamatan', 'provinsi' => 'Sulawesi Selatan'],
        'Makale'                => ['lat' => -3.100,  'lng' => 119.850, 'type' => 'kecamatan', 'provinsi' => 'Sulawesi Selatan'],
        'Masamba'               => ['lat' => -2.550,  'lng' => 120.328, 'type' => 'kecamatan', 'provinsi' => 'Sulawesi Selatan'],
        'Malili'                => ['lat' => -2.581,  'lng' => 121.107, 'type' => 'kecamatan', 'provinsi' => 'Sulawesi Selatan'],
        'Soroako'               => ['lat' => -2.535,  'lng' => 121.340, 'type' => 'kecamatan', 'provinsi' => 'Sulawesi Selatan'],
        'Belopa'                => ['lat' => -3.288,  'lng' => 120.223, 'type' => 'kecamatan', 'provinsi' => 'Sulawesi Selatan'],
        'Benteng (Selayar)'     => ['lat' => -6.123,  'lng' => 120.463, 'type' => 'kecamatan', 'provinsi' => 'Sulawesi Selatan'],

        // ══════════════════════════════════════════════
        // SULAWESI BARAT
        // ══════════════════════════════════════════════
        'Mamuju'                => ['lat' => -2.680,  'lng' => 118.890, 'type' => 'kota',      'provinsi' => 'Sulawesi Barat'],
        'Majene'                => ['lat' => -3.540,  'lng' => 118.970, 'type' => 'kabupaten', 'provinsi' => 'Sulawesi Barat'],
        'Polewali Mandar'       => ['lat' => -3.430,  'lng' => 119.340, 'type' => 'kabupaten', 'provinsi' => 'Sulawesi Barat'],
        'Mamasa'                => ['lat' => -2.916,  'lng' => 119.336, 'type' => 'kabupaten', 'provinsi' => 'Sulawesi Barat'],
        'Pasangkayu'            => ['lat' => -1.580,  'lng' => 119.350, 'type' => 'kabupaten', 'provinsi' => 'Sulawesi Barat'],
        'Mamuju Tengah'         => ['lat' => -2.143,  'lng' => 119.248, 'type' => 'kabupaten', 'provinsi' => 'Sulawesi Barat'],
        // Kecamatan
        'Polewali'              => ['lat' => -3.401,  'lng' => 119.326, 'type' => 'kecamatan', 'provinsi' => 'Sulawesi Barat'],
        'Tinambung'             => ['lat' => -3.505,  'lng' => 119.069, 'type' => 'kecamatan', 'provinsi' => 'Sulawesi Barat'],

        // ══════════════════════════════════════════════
        // SULAWESI TENGAH
        // ══════════════════════════════════════════════
        'Palu'                  => ['lat' => -0.899,  'lng' => 119.871, 'type' => 'kota',      'provinsi' => 'Sulawesi Tengah'],
        'Donggala'              => ['lat' => -0.688,  'lng' => 119.742, 'type' => 'kabupaten', 'provinsi' => 'Sulawesi Tengah'],
        'Sigi'                  => ['lat' => -1.141,  'lng' => 119.850, 'type' => 'kabupaten', 'provinsi' => 'Sulawesi Tengah'],
        'Parigi Moutong'        => ['lat' => -0.502,  'lng' => 120.254, 'type' => 'kabupaten', 'provinsi' => 'Sulawesi Tengah'],
        'Poso'                  => ['lat' => -1.393,  'lng' => 120.752, 'type' => 'kabupaten', 'provinsi' => 'Sulawesi Tengah'],
        'Tojo Una-Una'          => ['lat' => -1.041,  'lng' => 121.569, 'type' => 'kabupaten', 'provinsi' => 'Sulawesi Tengah'],
        'Morowali'              => ['lat' => -2.086,  'lng' => 121.592, 'type' => 'kabupaten', 'provinsi' => 'Sulawesi Tengah'],
        'Morowali Utara'        => ['lat' => -1.739,  'lng' => 121.375, 'type' => 'kabupaten', 'provinsi' => 'Sulawesi Tengah'],
        'Banggai'               => ['lat' => -1.583,  'lng' => 122.500, 'type' => 'kabupaten', 'provinsi' => 'Sulawesi Tengah'],
        'Banggai Laut'          => ['lat' => -1.627,  'lng' => 123.485, 'type' => 'kabupaten', 'provinsi' => 'Sulawesi Tengah'],
        'Banggai Kepulauan'     => ['lat' => -1.522,  'lng' => 123.115, 'type' => 'kabupaten', 'provinsi' => 'Sulawesi Tengah'],
        'Toli-Toli'             => ['lat' => 1.055,   'lng' => 120.790, 'type' => 'kabupaten', 'provinsi' => 'Sulawesi Tengah'],
        'Buol'                  => ['lat' => 0.996,   'lng' => 121.423, 'type' => 'kabupaten', 'provinsi' => 'Sulawesi Tengah'],
        // Kecamatan
        'Luwuk'                 => ['lat' => -0.945,  'lng' => 122.790, 'type' => 'kecamatan', 'provinsi' => 'Sulawesi Tengah'],
        'Tentena'               => ['lat' => -1.766,  'lng' => 120.642, 'type' => 'kecamatan', 'provinsi' => 'Sulawesi Tengah'],
        'Ampana'                => ['lat' => -0.879,  'lng' => 121.590, 'type' => 'kecamatan', 'provinsi' => 'Sulawesi Tengah'],
        'Kolonodale'            => ['lat' => -1.862,  'lng' => 121.340, 'type' => 'kecamatan', 'provinsi' => 'Sulawesi Tengah'],
        'Bunta'                 => ['lat' => -2.002,  'lng' => 121.700, 'type' => 'kecamatan', 'provinsi' => 'Sulawesi Tengah'],

        // ══════════════════════════════════════════════
        // SULAWESI TENGGARA
        // ══════════════════════════════════════════════
        'Kendari'               => ['lat' => -3.972,  'lng' => 122.513, 'type' => 'kota',      'provinsi' => 'Sulawesi Tenggara'],
        'Baubau'                => ['lat' => -5.474,  'lng' => 122.587, 'type' => 'kota',      'provinsi' => 'Sulawesi Tenggara'],
        'Konawe'                => ['lat' => -3.561,  'lng' => 122.083, 'type' => 'kabupaten', 'provinsi' => 'Sulawesi Tenggara'],
        'Konawe Selatan'        => ['lat' => -4.174,  'lng' => 122.459, 'type' => 'kabupaten', 'provinsi' => 'Sulawesi Tenggara'],
        'Konawe Utara'          => ['lat' => -3.233,  'lng' => 121.884, 'type' => 'kabupaten', 'provinsi' => 'Sulawesi Tenggara'],
        'Konawe Kepulauan'      => ['lat' => -3.903,  'lng' => 123.017, 'type' => 'kabupaten', 'provinsi' => 'Sulawesi Tenggara'],
        'Kolaka'                => ['lat' => -4.050,  'lng' => 121.580, 'type' => 'kabupaten', 'provinsi' => 'Sulawesi Tenggara'],
        'Kolaka Utara'          => ['lat' => -3.231,  'lng' => 121.157, 'type' => 'kabupaten', 'provinsi' => 'Sulawesi Tenggara'],
        'Kolaka Timur'          => ['lat' => -3.967,  'lng' => 121.713, 'type' => 'kabupaten', 'provinsi' => 'Sulawesi Tenggara'],
        'Bombana'               => ['lat' => -4.633,  'lng' => 121.929, 'type' => 'kabupaten', 'provinsi' => 'Sulawesi Tenggara'],
        'Muna'                  => ['lat' => -4.880,  'lng' => 122.664, 'type' => 'kabupaten', 'provinsi' => 'Sulawesi Tenggara'],
        'Muna Barat'            => ['lat' => -4.862,  'lng' => 122.398, 'type' => 'kabupaten', 'provinsi' => 'Sulawesi Tenggara'],
        'Buton'                 => ['lat' => -5.335,  'lng' => 122.950, 'type' => 'kabupaten', 'provinsi' => 'Sulawesi Tenggara'],
        'Buton Utara'           => ['lat' => -5.073,  'lng' => 123.098, 'type' => 'kabupaten', 'provinsi' => 'Sulawesi Tenggara'],
        'Buton Selatan'         => ['lat' => -5.594,  'lng' => 122.697, 'type' => 'kabupaten', 'provinsi' => 'Sulawesi Tenggara'],
        'Buton Tengah'          => ['lat' => -5.275,  'lng' => 122.721, 'type' => 'kabupaten', 'provinsi' => 'Sulawesi Tenggara'],
        'Wakatobi'              => ['lat' => -5.302,  'lng' => 123.596, 'type' => 'kabupaten', 'provinsi' => 'Sulawesi Tenggara'],
        // Kecamatan
        'Unaaha'                => ['lat' => -3.652,  'lng' => 122.044, 'type' => 'kecamatan', 'provinsi' => 'Sulawesi Tenggara'],
        'Raha'                  => ['lat' => -4.849,  'lng' => 122.715, 'type' => 'kecamatan', 'provinsi' => 'Sulawesi Tenggara'],
        'Wangi-Wangi'           => ['lat' => -5.297,  'lng' => 123.589, 'type' => 'kecamatan', 'provinsi' => 'Sulawesi Tenggara'],
        'Lasusua'               => ['lat' => -3.334,  'lng' => 121.309, 'type' => 'kecamatan', 'provinsi' => 'Sulawesi Tenggara'],
        'Andoolo'               => ['lat' => -4.219,  'lng' => 122.334, 'type' => 'kecamatan', 'provinsi' => 'Sulawesi Tenggara'],
        'Kasipute'              => ['lat' => -4.739,  'lng' => 121.878, 'type' => 'kecamatan', 'provinsi' => 'Sulawesi Tenggara'],

        // ══════════════════════════════════════════════
        // SULAWESI UTARA
        // ══════════════════════════════════════════════
        'Manado'                => ['lat' => 1.487,   'lng' => 124.846, 'type' => 'kota',      'provinsi' => 'Sulawesi Utara'],
        'Bitung'                => ['lat' => 1.446,   'lng' => 125.190, 'type' => 'kota',      'provinsi' => 'Sulawesi Utara'],
        'Tomohon'               => ['lat' => 1.328,   'lng' => 124.832, 'type' => 'kota',      'provinsi' => 'Sulawesi Utara'],
        'Kotamobagu'            => ['lat' => 0.726,   'lng' => 124.318, 'type' => 'kota',      'provinsi' => 'Sulawesi Utara'],
        'Minahasa'              => ['lat' => 1.300,   'lng' => 124.828, 'type' => 'kabupaten', 'provinsi' => 'Sulawesi Utara'],
        'Minahasa Utara'        => ['lat' => 1.440,   'lng' => 125.030, 'type' => 'kabupaten', 'provinsi' => 'Sulawesi Utara'],
        'Minahasa Selatan'      => ['lat' => 1.123,   'lng' => 124.540, 'type' => 'kabupaten', 'provinsi' => 'Sulawesi Utara'],
        'Minahasa Tenggara'     => ['lat' => 0.973,   'lng' => 124.632, 'type' => 'kabupaten', 'provinsi' => 'Sulawesi Utara'],
        'Bolaang Mongondow'     => ['lat' => 0.847,   'lng' => 124.148, 'type' => 'kabupaten', 'provinsi' => 'Sulawesi Utara'],
        'Bolmong Utara'         => ['lat' => 0.804,   'lng' => 124.025, 'type' => 'kabupaten', 'provinsi' => 'Sulawesi Utara'],
        'Bolmong Selatan'       => ['lat' => 0.676,   'lng' => 124.333, 'type' => 'kabupaten', 'provinsi' => 'Sulawesi Utara'],
        'Bolmong Timur'         => ['lat' => 0.741,   'lng' => 124.491, 'type' => 'kabupaten', 'provinsi' => 'Sulawesi Utara'],
        'Sangihe'               => ['lat' => 3.494,   'lng' => 125.562, 'type' => 'kabupaten', 'provinsi' => 'Sulawesi Utara'],
        'Talaud'                => ['lat' => 3.844,   'lng' => 126.728, 'type' => 'kabupaten', 'provinsi' => 'Sulawesi Utara'],
        'Sitaro'                => ['lat' => 2.580,   'lng' => 125.408, 'type' => 'kabupaten', 'provinsi' => 'Sulawesi Utara'],
        // Kecamatan
        'Tondano'               => ['lat' => 1.299,   'lng' => 124.913, 'type' => 'kecamatan', 'provinsi' => 'Sulawesi Utara'],
        'Airmadidi'             => ['lat' => 1.411,   'lng' => 124.989, 'type' => 'kecamatan', 'provinsi' => 'Sulawesi Utara'],
        'Amurang'               => ['lat' => 1.103,   'lng' => 124.555, 'type' => 'kecamatan', 'provinsi' => 'Sulawesi Utara'],
        'Ratahan'               => ['lat' => 0.976,   'lng' => 124.625, 'type' => 'kecamatan', 'provinsi' => 'Sulawesi Utara'],
        'Lolak'                 => ['lat' => 0.836,   'lng' => 124.015, 'type' => 'kecamatan', 'provinsi' => 'Sulawesi Utara'],
        'Tahuna'                => ['lat' => 3.582,   'lng' => 125.502, 'type' => 'kecamatan', 'provinsi' => 'Sulawesi Utara'],

        // ══════════════════════════════════════════════
        // GORONTALO
        // ══════════════════════════════════════════════
        'Gorontalo'             => ['lat' => 0.534,   'lng' => 123.059, 'type' => 'kota',      'provinsi' => 'Gorontalo'],
        'Gorontalo (Kab)'       => ['lat' => 0.580,   'lng' => 122.845, 'type' => 'kabupaten', 'provinsi' => 'Gorontalo'],
        'Bone Bolango'          => ['lat' => 0.521,   'lng' => 123.242, 'type' => 'kabupaten', 'provinsi' => 'Gorontalo'],
        'Boalemo'               => ['lat' => 0.568,   'lng' => 122.234, 'type' => 'kabupaten', 'provinsi' => 'Gorontalo'],
        'Pohuwato'              => ['lat' => 0.681,   'lng' => 121.635, 'type' => 'kabupaten', 'provinsi' => 'Gorontalo'],
        'Gorontalo Utara'       => ['lat' => 0.831,   'lng' => 122.437, 'type' => 'kabupaten', 'provinsi' => 'Gorontalo'],
        // Kecamatan
        'Limboto'               => ['lat' => 0.617,   'lng' => 122.995, 'type' => 'kecamatan', 'provinsi' => 'Gorontalo'],
        'Tilamuta'              => ['lat' => 0.546,   'lng' => 122.118, 'type' => 'kecamatan', 'provinsi' => 'Gorontalo'],
        'Marisa'                => ['lat' => 0.637,   'lng' => 121.894, 'type' => 'kecamatan', 'provinsi' => 'Gorontalo'],
        'Suwawa'                => ['lat' => 0.482,   'lng' => 123.293, 'type' => 'kecamatan', 'provinsi' => 'Gorontalo'],
        'Kwandang'              => ['lat' => 0.838,   'lng' => 122.406, 'type' => 'kecamatan', 'provinsi' => 'Gorontalo'],
    ];

    /**
     * Hitung jarak antara dua lokasi (dalam km) menggunakan Haversine Formula.
     * Hasilnya dikalikan faktor 1.4 untuk memperkirakan jarak jalur darat
     * (ruas jalan di Sulawesi umumnya lebih berliku).
     */
    public static function calculateDistance(string $origin, string $destination): ?array
    {
        if (!isset(self::CITIES[$origin]) || !isset(self::CITIES[$destination])) {
            return null;
        }

        if ($origin === $destination) {
            return null;
        }

        $from = self::CITIES[$origin];
        $to   = self::CITIES[$destination];

        // Haversine Formula
        $earthRadius = 6371; // km
        $dLat = deg2rad($to['lat'] - $from['lat']);
        $dLng = deg2rad($to['lng'] - $from['lng']);

        $a = sin($dLat / 2) * sin($dLat / 2)
           + cos(deg2rad($from['lat'])) * cos(deg2rad($to['lat']))
           * sin($dLng / 2) * sin($dLng / 2);

        $c = 2 * atan2(sqrt($a), sqrt(1 - $a));
        $straightDistance = $earthRadius * $c;

        // Faktor koreksi jalur darat Sulawesi (1.4x karena medannya berbukit)
        $roadDistance = (int) round($straightDistance * 1.4);

        // Estimasi durasi: rata-rata 50 km/jam untuk bus di Sulawesi (medan berbukit)
        $durationMinutes = (int) round(($roadDistance / 50) * 60);

        // Estimasi harga: Mengambil dari setting (default Rp 600/km atau Rp 150rb/250km)
        $pricePerKm = \App\Models\Setting::get('price_per_km', 600);
        $estimatedPrice = (int) round($roadDistance * $pricePerKm / 1000) * 1000; // pembulatan ke ribuan

        return [
            'distance_km'      => $roadDistance,
            'duration_minutes' => $durationMinutes,
            'estimated_price'  => $estimatedPrice,
        ];
    }

    /**
     * Dapatkan daftar nama lokasi (diurutkan A-Z).
     */
    public static function getCityNames(): array
    {
        $cities = array_keys(self::CITIES);
        sort($cities);
        return $cities;
    }

    /**
     * Dapatkan daftar lokasi lengkap dengan metadata (type, provinsi).
     * Berguna untuk menampilkan dropdown yang dikelompokkan per provinsi.
     */
    public static function getCitiesGroupedByProvince(): array
    {
        $grouped = [];
        foreach (self::CITIES as $name => $data) {
            $prov = $data['provinsi'];
            $grouped[$prov][] = [
                'name' => $name,
                'type' => $data['type'],
            ];
        }

        // Urutkan tiap provinsi berdasarkan tipe (kota > kabupaten > kecamatan) lalu alfabet
        $typeOrder = ['kota' => 0, 'kabupaten' => 1, 'kecamatan' => 2];
        foreach ($grouped as &$locations) {
            usort($locations, function ($a, $b) use ($typeOrder) {
                $typeCmp = ($typeOrder[$a['type']] ?? 3) <=> ($typeOrder[$b['type']] ?? 3);
                return $typeCmp !== 0 ? $typeCmp : strcmp($a['name'], $b['name']);
            });
        }

        // Urutkan provinsi
        ksort($grouped);

        return $grouped;
    }

    /**
     * Dapatkan info kota termasuk tipe dan provinsi.
     */
    public static function getCityInfo(string $name): ?array
    {
        return self::CITIES[$name] ?? null;
    }
}

<?php

namespace App\Services;

use Carbon\Carbon;

/**
 * Service mengelola surcharge harga tiket saat musim liburan.
 * Mendefinisikan periode hari raya & libur nasional Indonesia
 * beserta persentase kenaikan harga.
 */
class HolidayPricingService
{
    /**
     * Daftar hari libur dengan tanggal tetap (fixed dates).
     * Format: 'MM-DD' => ['name' => ..., 'multiplier' => ..., 'range' => hari sebelum & sesudah]
     *
     * Range menentukan berapa hari sebelum & sesudah tanggal puncak
     * yang masih terkena surge pricing.
     */
    public const FIXED_HOLIDAYS = [
        // Tahun Baru
        '01-01' => ['name' => 'Tahun Baru', 'multiplier' => 1.30, 'range' => 4],       // 28 Des - 4 Jan
        // Hari Kemerdekaan
        '08-17' => ['name' => 'Hari Kemerdekaan RI', 'multiplier' => 1.15, 'range' => 2],
        // Natal
        '12-25' => ['name' => 'Natal', 'multiplier' => 1.25, 'range' => 3],             // 22 Des - 28 Des
    ];

    /**
     * Hari libur dengan tanggal berubah setiap tahun (harus diperbarui).
     * Format: 'YYYY-MM-DD' => ['name' => ..., 'multiplier' => ..., 'range' => ...]
     *
     * UPDATE tanggal Lebaran, Idul Adha, dll setiap tahun.
     */
    public const VARIABLE_HOLIDAYS = [
        // ══════════════════════════════════════
        // TAHUN 2026
        // ══════════════════════════════════════

        // Idul Fitri / Lebaran 2026 (perkiraan: 20-21 Maret 2026)
        '2026-03-20' => ['name' => 'Idul Fitri 1447 H', 'multiplier' => 1.50, 'range' => 7],  // 13 Mar - 27 Mar

        // Idul Adha 2026 (perkiraan: 27 Mei 2026)
        '2026-05-27' => ['name' => 'Idul Adha 1447 H', 'multiplier' => 1.30, 'range' => 3],

        // Isra Mi'raj 2026 (perkiraan: 8 Feb 2026)
        '2026-02-08' => ['name' => "Isra' Mi'raj", 'multiplier' => 1.10, 'range' => 1],

        // Maulid Nabi 2026 (perkiraan: 29 Agu 2026)
        '2026-08-29' => ['name' => 'Maulid Nabi Muhammad SAW', 'multiplier' => 1.10, 'range' => 1],

        // Tahun Baru Islam 2026 (perkiraan: 19 Jul 2026)
        '2026-07-19' => ['name' => 'Tahun Baru Islam 1448 H', 'multiplier' => 1.10, 'range' => 1],

        // Waisak 2026
        '2026-05-12' => ['name' => 'Hari Raya Waisak', 'multiplier' => 1.10, 'range' => 1],

        // Nyepi 2026
        '2026-03-19' => ['name' => 'Hari Raya Nyepi', 'multiplier' => 1.15, 'range' => 2],

        // Imlek 2026
        '2026-02-17' => ['name' => 'Tahun Baru Imlek', 'multiplier' => 1.15, 'range' => 2],

        // ══════════════════════════════════════
        // TAHUN 2027 (tambahkan saat sudah diketahui)
        // ══════════════════════════════════════
        // Idul Fitri 2027 (perkiraan: 10-11 Maret 2027)
        '2027-03-10' => ['name' => 'Idul Fitri 1448 H', 'multiplier' => 1.50, 'range' => 7],
        '2027-05-17' => ['name' => 'Idul Adha 1448 H', 'multiplier' => 1.30, 'range' => 3],
    ];

    /**
     * Periode musim liburan panjang (libur sekolah, cuti bersama).
     * Format: [start, end, name, multiplier]
     */
    public const PEAK_SEASONS = [
        // Libur akhir semester 1 / Libur Natal & Tahun Baru
        ['12-15', '01-05', 'Libur Akhir Tahun', 1.20],
        // Libur semester 2 / Libur sekolah
        ['06-20', '07-15', 'Libur Sekolah', 1.15],
    ];

    /**
     * Kenaikan harga di akhir pekan (Jumat malam - Minggu).
     */
    public const WEEKEND_MULTIPLIER = 1.10;

    /**
     * Cek apakah tanggal tertentu masuk dalam periode hari libur
     * dan kembalikan info surcharge.
     *
     * @param Carbon|string $date
     * @return array{is_holiday: bool, name: string|null, multiplier: float, type: string|null}
     */
    public static function checkDate($date): array
    {
        $date = $date instanceof Carbon ? $date : Carbon::parse($date);
        $result = ['is_holiday' => false, 'name' => null, 'multiplier' => 1.0, 'type' => null];

        // Prioritas tertinggi: cek variable holidays (Lebaran, Idul Adha, dll)
        $bestMultiplier = 1.0;
        $bestName = null;
        $bestType = null;

        foreach (self::VARIABLE_HOLIDAYS as $holidayDate => $info) {
            $peak = Carbon::parse($holidayDate);
            $start = $peak->copy()->subDays($info['range']);
            $end = $peak->copy()->addDays($info['range']);

            if ($date->between($start, $end) && $info['multiplier'] > $bestMultiplier) {
                $bestMultiplier = $info['multiplier'];
                $bestName = $info['name'];
                $bestType = 'hari_raya';
            }
        }

        // Cek fixed holidays (Tahun Baru, Natal, dll)
        foreach (self::FIXED_HOLIDAYS as $mmdd => $info) {
            $year = $date->year;
            // Untuk Tahun Baru, cek juga dari tahun sebelumnya (range merambat ke Des)
            $peak = Carbon::parse("{$year}-{$mmdd}");
            $start = $peak->copy()->subDays($info['range']);
            $end = $peak->copy()->addDays($info['range']);

            if ($date->between($start, $end) && $info['multiplier'] > $bestMultiplier) {
                $bestMultiplier = $info['multiplier'];
                $bestName = $info['name'];
                $bestType = 'libur_nasional';
            }

            // Cek juga tahun berikutnya (untuk Tahun Baru dari Des)
            if ($mmdd === '01-01') {
                $peakNext = Carbon::parse(($year + 1) . "-{$mmdd}");
                $startN = $peakNext->copy()->subDays($info['range']);
                $endN = $peakNext->copy()->addDays($info['range']);
                if ($date->between($startN, $endN) && $info['multiplier'] > $bestMultiplier) {
                    $bestMultiplier = $info['multiplier'];
                    $bestName = $info['name'];
                    $bestType = 'libur_nasional';
                }
            }
        }

        // Cek peak season (libur sekolah, akhir tahun)
        if ($bestMultiplier < 1.15) { // Hanya apply jika belum ada holiday yang lebih tinggi
            foreach (self::PEAK_SEASONS as [$startMmDd, $endMmDd, $name, $multiplier]) {
                $year = $date->year;
                $start = Carbon::parse("{$year}-{$startMmDd}");
                $end = Carbon::parse("{$year}-{$endMmDd}");

                // Handle cross-year (misal Dec-Jan)
                if ($end->lt($start)) {
                    $end->addYear();
                }

                if ($date->between($start, $end) && $multiplier > $bestMultiplier) {
                    $bestMultiplier = $multiplier;
                    $bestName = $name;
                    $bestType = 'peak_season';
                }
            }
        }

        // Cek weekend (hanya jika tidak ada holiday lain)
        if ($bestMultiplier <= 1.0) {
            if ($date->isFriday() || $date->isSaturday() || $date->isSunday()) {
                $bestMultiplier = self::WEEKEND_MULTIPLIER;
                $bestName = 'Akhir Pekan';
                $bestType = 'weekend';
            }
        }

        if ($bestMultiplier > 1.0) {
            $result['is_holiday'] = true;
            $result['name'] = $bestName;
            $result['multiplier'] = $bestMultiplier;
            $result['type'] = $bestType;
        }

        return $result;
    }

    /**
     * Hitung harga setelah surcharge.
     */
    public static function applyPricing(float $basePrice, $date): array
    {
        $holiday = self::checkDate($date);
        $finalPrice = (int) round($basePrice * $holiday['multiplier'] / 1000) * 1000;

        return [
            'base_price'  => $basePrice,
            'final_price' => $finalPrice,
            'surcharge'   => $finalPrice - $basePrice,
            'multiplier'  => $holiday['multiplier'],
            'percentage'  => (int) round(($holiday['multiplier'] - 1) * 100),
            'holiday'     => $holiday,
        ];
    }

    /**
     * Dapatkan semua hari libur untuk tahun tertentu (untuk kalender/referensi).
     */
    public static function getHolidaysForYear(int $year): array
    {
        $holidays = [];

        foreach (self::FIXED_HOLIDAYS as $mmdd => $info) {
            $holidays[] = [
                'date'       => "{$year}-{$mmdd}",
                'name'       => $info['name'],
                'multiplier' => $info['multiplier'],
                'range'      => $info['range'],
                'type'       => 'fixed',
            ];
        }

        foreach (self::VARIABLE_HOLIDAYS as $fullDate => $info) {
            if (str_starts_with($fullDate, (string) $year)) {
                $holidays[] = [
                    'date'       => $fullDate,
                    'name'       => $info['name'],
                    'multiplier' => $info['multiplier'],
                    'range'      => $info['range'],
                    'type'       => 'variable',
                ];
            }
        }

        return $holidays;
    }
}

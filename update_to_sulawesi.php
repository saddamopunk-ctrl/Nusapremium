<?php

$driver = App\Models\Driver::first();
if ($driver) {
    $driver->location = 'Jalan Poros Trans Sulawesi (Area Makassar)';
    $driver->latitude = -5.147665;
    $driver->longitude = 119.432731;
    $driver->save();
    echo "Updated driver location to Sulawesi.\n";
} else {
    echo "No driver found.\n";
}

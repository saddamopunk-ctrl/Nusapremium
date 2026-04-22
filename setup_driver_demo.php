<?php

$bus = App\Models\Bus::first();
$driver = App\Models\Driver::first();
if($bus && $driver) {
    $bus->driver_id = $driver->id;
    $bus->save();
    echo "Bus assigned to driver.\n";
} else {
    echo "Bus or Driver not found.\n";
}

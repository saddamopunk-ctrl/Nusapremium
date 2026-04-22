<?php
require __DIR__.'/vendor/autoload.php';
$app = require_once __DIR__.'/bootstrap/app.php';
$kernel = $app->make(Illuminate\Contracts\Console\Kernel::class);
$kernel->bootstrap();

use App\Models\Driver;
use App\Http\Controllers\Admin\DriverController;

$driver = Driver::find(1);
if (!$driver) {
    echo "Driver 1 not found\n";
    exit;
}

echo "Current: " . $driver->latitude . ", " . $driver->longitude . "\n";

$controller = new DriverController();
$response = $controller->simulateUpdate($driver);

$driver->refresh();
echo "New: " . $driver->latitude . ", " . $driver->longitude . "\n";
echo "Response: " . $response->getContent() . "\n";

<?php

namespace App\Http\Controllers;

use App\Services\DriverStatusService;
use Illuminate\Http\Request;

class DriverStatusController extends Controller
{
    protected $service;

    public function __construct(DriverStatusService $service)
    {
        $this->service = $service;
    }

    public function update(Request $request, $driverId)
    {
        $request->validate([
            'status'    => 'required|in:siap,menunggu,berangkat,kendala,istirahat',
            'location'  => 'nullable|string',
            'latitude'  => 'nullable|numeric',
            'longitude' => 'nullable|numeric',
        ]);

        $this->service->reportStatus(
            $driverId, 
            $request->status, 
            $request->location, 
            $request->latitude, 
            $request->longitude
        );

        return back()->with('success', 'Status supir berhasil diperbarui.');
    }
}

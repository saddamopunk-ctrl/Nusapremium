<?php

namespace App\Console\Commands;

use App\Services\DriverStatusService;
use Illuminate\Console\Command;

class DriverHeartbeat extends Command
{
    /**
     * The name and signature of the console command.
     *
     * @var string
     */
    protected $signature = 'driver:heartbeat';

    /**
     * The console command description.
     *
     * @var string
     */
    protected $description = 'Periksa driver dan perbarui status mereka secara otomatis berdasarkan jadwal bus';

    protected $service;

    public function __construct(DriverStatusService $service)
    {
        parent::__construct();
        $this->service = $service;
    }

    /**
     * Execute the console command.
     */
    public function handle()
    {
        $this->info('Memulai pengecekan heartbeat driver...');
        $this->service->autoUpdateBasedOnSchedule();
        $this->info('Pengecekan heartbeat driver selesai.');
    }
}

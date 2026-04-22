<?php

namespace App\Console\Commands;

use App\Models\Booking;
use Illuminate\Console\Command;
use Illuminate\Support\Facades\DB;

class ExpireBookingsCommand extends Command
{
    protected $signature   = 'bookings:expire';
    protected $description = 'Mengubah status booking pending yang sudah melewati batas waktu menjadi expired';

    public function handle(): void
    {
        $expiredCount = 0;

        Booking::query()
            ->where('status', 'pending')
            ->where('expires_at', '<', now())
            ->each(function (Booking $booking) use (&$expiredCount) {
                DB::transaction(function () use ($booking, &$expiredCount) {
                    $booking->update(['status' => 'expired']);
                    $expiredCount++;
                });
            });

        if ($expiredCount > 0) {
            $this->info("[{$expiredCount}] booking telah diubah ke status expired.");
        } else {
            $this->line('Tidak ada booking yang perlu di-expire.');
        }
    }
}

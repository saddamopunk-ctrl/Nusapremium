<?php

namespace App\Notifications;

use App\Models\Driver;
use Illuminate\Bus\Queueable;
use Illuminate\Notifications\Messages\DatabaseMessage;
use Illuminate\Notifications\Notification;

class DriverStatusChanged extends Notification
{
    use Queueable;

    protected $driver;

    public function __construct(Driver $driver)
    {
        $this->driver = $driver;
    }

    public function via($notifiable)
    {
        // Saat ini hanya database, dapat ditambah email atau sms bila diperlukan
        return ['database'];
    }

    public function toDatabase($notifiable)
    {
        return new DatabaseMessage([
            'driver_id' => $this->driver->id,
            'status'    => $this->driver->status,
            'location'  => $this->driver->location,
            'message'   => "Supir {$this->driver->user->name} berubah menjadi {$this->driver->status}",
            'url'       => route('admin.drivers.show', $this->driver->id),
        ]);
    }
}

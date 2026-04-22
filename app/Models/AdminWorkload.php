<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class AdminWorkload extends Model
{
    use HasFactory;

    protected $fillable = [
        'admin_id',
        'pending_notifications',
    ];

    public function admin()
    {
        return $this->belongsTo(User::class, 'admin_id');
    }

    public function incrementPending()
    {
        $this->increment('pending_notifications');
    }

    public function decrementPending()
    {
        $this->decrement('pending_notifications');
    }
}

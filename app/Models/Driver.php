<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class Driver extends Model
{
    use HasFactory;

    protected $fillable = [
        'user_id',
        'status',
        'location',
        'latitude',
        'longitude',
        'last_reported_at',
    ];

    protected $casts = [
        'last_reported_at' => 'datetime',
        'latitude' => 'float',
        'longitude' => 'float',
    ];

    // Relasi ke user
    public function user()
    {
        return $this->belongsTo(User::class);
    }

    // Relasi ke bus (jika driver_id ada di tabel buses)
    public function bus()
    {
        return $this->hasOne(Bus::class, 'driver_id');
    }
}

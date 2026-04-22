<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class BusArrival extends Model
{
    use HasFactory;

    protected $fillable = [
        'bus_id',
        'arrival_date',
        'status',
        'notes',
    ];

    protected $casts = [
        'arrival_date' => 'date',
    ];

    public function bus()
    {
        return $this->belongsTo(Bus::class);
    }
}

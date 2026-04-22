<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Builder;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\SoftDeletes;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Database\Eloquent\Relations\HasMany;

class Schedule extends Model
{
    use HasFactory, SoftDeletes;

    protected $fillable = [
        'bus_id',
        'route_id',
        'departure_time',
        'arrival_time',
        'price',
        'status',
    ];

    protected $casts = [
        'departure_time' => 'datetime',
        'arrival_time'   => 'datetime',
        'price'          => 'decimal:2',
    ];

    public function bus(): BelongsTo
    {
        return $this->belongsTo(Bus::class)->withTrashed();
    }

    public function route(): BelongsTo
    {
        return $this->belongsTo(Route::class);
    }

    public function bookings(): HasMany
    {
        return $this->hasMany(Booking::class);
    }

    public function bookingSeats(): HasMany
    {
        return $this->hasMany(BookingSeat::class);
    }

    /**
     * Mendapatkan kursi yang sudah terpesan (pending/confirmed) pada jadwal ini.
     */
    public function bookedSeatIds(): array
    {
        return $this->bookingSeats()
            ->whereHas('booking', fn($q) => $q->whereIn('status', ['pending', 'confirmed']))
            ->pluck('seat_id')
            ->toArray();
    }

    /**
     * Hitung sisa kursi tersedia.
     */
    public function availableSeatsCount(): int
    {
        return $this->bus->total_seats - count($this->bookedSeatIds());
    }

    /**
     * Scope: filter jadwal berdasarkan asal, tujuan, tanggal.
     */
    public function scopeSearch(Builder $query, string $origin, string $destination, string $date): Builder
    {
        return $query->whereHas('route', function ($q) use ($origin, $destination) {
            $q->where('origin', 'like', "%{$origin}%")
              ->where('destination', 'like', "%{$destination}%")
              ->where('is_active', true);
        })
        ->whereDate('departure_time', $date)
        ->where('status', 'scheduled')
        ->with(['bus', 'route']);
    }
}

<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\SoftDeletes;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Database\Eloquent\Relations\HasMany;
use Illuminate\Database\Eloquent\Relations\HasOne;

class Booking extends Model
{
    use HasFactory, SoftDeletes;

    protected $fillable = [
        'booking_code',
        'user_id',
        'schedule_id',
        'total_seats',
        'total_price',
        'status',
        'expires_at',
    ];

    protected $casts = [
        'expires_at'  => 'datetime',
        'total_price' => 'decimal:2',
    ];

    public function user(): BelongsTo
    {
        return $this->belongsTo(User::class);
    }

    public function schedule(): BelongsTo
    {
        return $this->belongsTo(Schedule::class)->withTrashed();
    }

    public function bookingSeats(): HasMany
    {
        return $this->hasMany(BookingSeat::class);
    }

    public function payment(): HasOne
    {
        return $this->hasOne(Payment::class);
    }

    public function isExpired(): bool
    {
        return $this->status === 'pending' && $this->expires_at?->isPast();
    }

    public function isPending(): bool
    {
        return $this->status === 'pending';
    }

    public function isConfirmed(): bool
    {
        return $this->status === 'confirmed';
    }

    public function isAwaitingConfirmation(): bool
    {
        return $this->status === 'awaiting_confirmation';
    }

    public function isRejected(): bool
    {
        return $this->status === 'rejected';
    }

    public function getStatusBadgeAttribute(): string
    {
        return match ($this->status) {
            'pending'                => 'yellow',
            'awaiting_confirmation'  => 'blue',
            'confirmed'              => 'green',
            'rejected'               => 'orange',
            'cancelled'              => 'red',
            'expired'                => 'gray',
            default                  => 'gray',
        };
    }

    public function getStatusLabelAttribute(): string
    {
        return match ($this->status) {
            'pending'                => 'Menunggu Pembayaran',
            'awaiting_confirmation'  => 'Menunggu Konfirmasi',
            'confirmed'              => 'Dikonfirmasi',
            'rejected'               => 'Ditolak',
            'cancelled'              => 'Dibatalkan',
            'expired'                => 'Kadaluarsa',
            default                  => ucfirst($this->status),
        };
    }
}

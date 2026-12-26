<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Casts\Attribute;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

class BookingStatusLog extends Model
{
    public $timestamps = false;

    protected $fillable = [
        'booking_id',
        'event',
        'from_status',
        'to_status',
        'actor_id',
        'note',
        'created_at',
    ];

    protected function casts(): array
    {
        return [
            'created_at' => 'datetime',
        ];
    }

    public function booking(): BelongsTo
    {
        return $this->belongsTo(Booking::class);
    }

    public function actor(): BelongsTo
    {
        return $this->belongsTo(User::class, 'actor_id');
    }

    protected function label(): Attribute
    {
        return Attribute::get(fn (): string => match ($this->event) {
            'created' => 'Pesanan dibuat',
            'payment_submitted' => 'Bukti pembayaran diunggah',
            'payment_verified' => 'Pembayaran diverifikasi',
            'payment_rejected' => 'Pembayaran ditolak',
            'handed_over' => 'Kendaraan diserahkan',
            'returned' => 'Kendaraan dikembalikan',
            'cancelled' => 'Pesanan dibatalkan',
            'expired' => 'Dibatalkan otomatis (lewat batas bayar)',
            default => $this->event,
        });
    }
}
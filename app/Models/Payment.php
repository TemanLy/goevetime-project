<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

class Payment extends Model
{
    protected $fillable = [
        'booking_id',
        'method',
        'provider',
        'payer_name',
        'amount',
        'proof_path',
        'proof_mime',
        'proof_size',
        'submitted_at',
        'status',
        'verified_by',
        'verified_at',
        'rejection_reason',
        'rejection_note',
    ];

    protected function casts(): array
    {
        return [
            'amount' => 'integer',
            'proof_size' => 'integer',
            'submitted_at' => 'datetime',
            'verified_at' => 'datetime',
        ];
    }

    public function booking(): BelongsTo
    {
        return $this->belongsTo(Booking::class);
    }

    public function verifier(): BelongsTo
    {
        return $this->belongsTo(User::class, 'verified_by');
    }
}
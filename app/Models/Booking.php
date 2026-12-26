<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Casts\Attribute;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Database\Eloquent\Relations\HasMany;
use Illuminate\Database\Eloquent\Relations\HasOne;

class Booking extends Model
{
    protected $fillable = [
        'code',
        'user_id',
        'vehicle_id',
        'location_id',
        'pickup_date',
        'pickup_time',
        'return_date',
        'duration_days',
        'delivery_option',
        'delivery_address',
        'with_driver',
        'customer_name',
        'id_card_number',
        'phone',
        'email',
        'customer_address',
        'id_card_image',
        'driver_license_image',
        'notes',
        'terms_accepted_at',
        'price_per_day',
        'driver_fee',
        'delivery_fee',
        'deposit_amount',
        'unique_code',
        'total_price',
        'status',
        'payment_status',
        'payment_deadline',
        'cancelled_at',
        'cancel_reason',
        'handed_over_at',
        'handed_over_by',
        'returned_at',
        'returned_by',
    ];

    protected function casts(): array
    {
        return [
            'pickup_date' => 'date',
            'return_date' => 'date',
            'duration_days' => 'integer',
            'with_driver' => 'boolean',
            'terms_accepted_at' => 'datetime',
            'price_per_day' => 'integer',
            'driver_fee' => 'integer',
            'delivery_fee' => 'integer',
            'deposit_amount' => 'integer',
            'unique_code' => 'integer',
            'total_price' => 'integer',
            'payment_deadline' => 'datetime',
            'cancelled_at' => 'datetime',
            'handed_over_at' => 'datetime',
            'returned_at' => 'datetime',
        ];
    }

    public function getRouteKeyName(): string
    {
        return 'code';
    }

    public function user(): BelongsTo
    {
        return $this->belongsTo(User::class);
    }

    public function vehicle(): BelongsTo
    {
        return $this->belongsTo(Vehicle::class)->withTrashed();
    }

    public function location(): BelongsTo
    {
        return $this->belongsTo(Location::class);
    }

    public function payments(): HasMany
    {
        return $this->hasMany(Payment::class);
    }

    public function payment(): HasOne
    {
        return $this->hasOne(Payment::class)->latestOfMany();
    }

    public function statusLogs(): HasMany
    {
        return $this->hasMany(BookingStatusLog::class)->orderBy('created_at');
    }

    public function handedOverBy(): BelongsTo
    {
        return $this->belongsTo(User::class, 'handed_over_by');
    }

    public function returnedBy(): BelongsTo
    {
        return $this->belongsTo(User::class, 'returned_by');
    }

    protected function totalWithUniqueCode(): Attribute
    {
        return Attribute::get(fn (): int => $this->total_price + $this->unique_code);
    }

    protected function paidAt(): Attribute
    {
        return Attribute::get(fn () => $this->payment?->verified_at);
    }

    protected function cancellationReason(): Attribute
    {
        return Attribute::get(fn (): ?string => $this->cancel_reason);
    }

    protected function pickupLocation(): Attribute
    {
        return Attribute::get(fn (): ?string => $this->location?->name);
    }
}
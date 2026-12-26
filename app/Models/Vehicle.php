<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Builder;
use Illuminate\Database\Eloquent\Casts\Attribute;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\HasMany;
use Illuminate\Database\Eloquent\SoftDeletes;

class Vehicle extends Model
{
    use SoftDeletes;

    protected $fillable = [
        'type',
        'category',
        'name',
        'year',
        'color',
        'plate_number',
        'plate_expiry',
        'transmission',
        'capacity',
        'fuel_type',
        'engine_cc',
        'luggage',
        'description',
        'price_per_day',
        'deposit_amount',
        'status',
        'service_note',
        'is_published',
    ];

    protected function casts(): array
    {
        return [
            'year' => 'integer',
            'capacity' => 'integer',
            'engine_cc' => 'integer',
            'price_per_day' => 'integer',
            'deposit_amount' => 'integer',
            'is_published' => 'boolean',
        ];
    }

    public function images(): HasMany
    {
        return $this->hasMany(VehicleImage::class)->orderBy('sort_order');
    }

    public function bookings(): HasMany
    {
        return $this->hasMany(Booking::class);
    }

    public function scopePublished(Builder $query): Builder
    {
        return $query->where('is_published', true);
    }

    protected function imageUrl(): Attribute
    {
        return Attribute::get(function (): string {
            $firstImage = $this->relationLoaded('images')
                ? $this->images->first()
                : $this->images()->first();

            if ($firstImage) {
                return $firstImage->url;
            }

            $fallback = $this->type === 'motor'
                ? 'assets/img/placeholder-motor.svg'
                : 'assets/img/placeholder-mobil.svg';

            return asset($fallback);
        });
    }

    protected function statusLabel(): Attribute
    {
        return Attribute::get(fn (): string => match ($this->status) {
            'available' => 'Tersedia',
            'rented' => 'Disewa',
            'service' => 'Servis',
            default => ucfirst((string) $this->status),
        });
    }

    protected function inclusions(): Attribute
    {
        return Attribute::get(fn (): array => config("goevetime.inclusions.{$this->type}", []));
    }
}
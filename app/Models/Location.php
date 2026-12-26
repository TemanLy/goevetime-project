<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\HasMany;

class Location extends Model
{
    protected $fillable = [
        'slug',
        'name',
        'address',
        'maps_url',
    ];

    public function bookings(): HasMany
    {
        return $this->hasMany(Booking::class);
    }
}

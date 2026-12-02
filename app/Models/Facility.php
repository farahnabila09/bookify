<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\HasMany;

class Facility extends Model
{
    protected $fillable = [
        'name',
        'category',
        'location',
        'capacity',
        'description',
        'image',
        'is_available',
    ];

    public function bookings(): HasMany
    {
        return $this->hasMany(Booking::class);
    }
}

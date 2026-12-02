<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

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
}

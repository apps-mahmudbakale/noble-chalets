<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class Suite extends Model
{
    use HasFactory;

    protected $fillable = [
        'name',
        'slug',
        'tagline',
        'price_per_night',
        'currency',
        'image_url',
        'description',
        'features',
        'bedrooms',
        'max_guests',
        'is_available',
        'sort_order',
    ];

    protected $casts = [
        'features' => 'array',
        'price_per_night' => 'decimal:2',
        'is_available' => 'boolean',
    ];
}

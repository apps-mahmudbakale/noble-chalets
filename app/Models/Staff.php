<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class Staff extends Model
{
    use HasFactory;

    public const DEPARTMENTS = [
        'Executive',
        'Culinary',
        'Maintenance',
        'Front Desk',
        'Housekeeping',
        'Activities',
        'Wellness',
        'Security',
    ];

    public const STATUSES = ['active', 'on_task', 'off_shift'];

    protected $fillable = [
        'name',
        'role',
        'department',
        'email',
        'phone',
        'shift',
        'location',
        'rating',
        'status',
    ];

    protected $casts = [
        'rating' => 'integer',
    ];

    public function getInitialsAttribute(): string
    {
        return collect(explode(' ', $this->name))
            ->filter()
            ->map(fn (string $part) => strtoupper($part[0]))
            ->take(2)
            ->implode('');
    }
}

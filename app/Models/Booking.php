<?php

namespace App\Models;

use App\Support\Currency;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Support\Str;

class Booking extends Model
{
    use HasFactory;

    public const STATUSES = ['pending', 'confirmed', 'checked_in', 'checked_out', 'cancelled'];

    public const BLOCKING_STATUSES = ['pending', 'confirmed', 'checked_in'];

    public const COMPLETED_STATUSES = ['confirmed', 'checked_in', 'checked_out'];

    protected $fillable = [
        'reference',
        'suite_id',
        'guest_name',
        'guest_email',
        'guest_phone',
        'check_in',
        'check_out',
        'guests',
        'special_requests',
        'total_amount',
        'currency',
        'status',
        'checked_in_at',
        'checked_out_at',
    ];

    protected $casts = [
        'check_in' => 'date',
        'check_out' => 'date',
        'checked_in_at' => 'datetime',
        'checked_out_at' => 'datetime',
        'total_amount' => 'decimal:2',
    ];

    public function suite(): BelongsTo
    {
        return $this->belongsTo(Suite::class);
    }

    public function getNightsAttribute(): int
    {
        return $this->check_in && $this->check_out
            ? $this->check_in->diffInDays($this->check_out)
            : 0;
    }

    public function formattedTotal(): string
    {
        return Currency::format($this->total_amount, $this->currency);
    }

    public function statusLabel(): string
    {
        return Str::headline(str_replace('_', ' ', $this->status));
    }

    public function statusBadgeClass(): string
    {
        return match ($this->status) {
            'confirmed' => 'bg-green-100 text-green-700',
            'checked_in' => 'bg-blue-100 text-blue-700',
            'checked_out' => 'bg-slate-200 text-slate-700',
            'cancelled' => 'bg-red-100 text-red-700',
            default => 'bg-amber-100 text-amber-700',
        };
    }
}

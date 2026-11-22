<?php

namespace App\Models;

use App\Support\Currency;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

class Booking extends Model
{
    use HasFactory;

    public const STATUSES = ['pending', 'confirmed', 'cancelled'];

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
    ];

    protected $casts = [
        'check_in' => 'date',
        'check_out' => 'date',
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
}

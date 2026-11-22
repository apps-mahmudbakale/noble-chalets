<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class Expense extends Model
{
    use HasFactory;

    public const CATEGORIES = [
        'Housekeeping',
        'Maintenance',
        'Utilities',
        'Staff',
        'Activities',
        'Food & Beverage',
        'Marketing',
        'Transport',
        'Other',
    ];

    public const STATUSES = ['paid', 'pending', 'overdue'];

    protected $fillable = [
        'title',
        'category',
        'amount',
        'currency',
        'expense_date',
        'vendor',
        'status',
        'notes',
    ];

    protected $casts = [
        'amount' => 'decimal:2',
        'expense_date' => 'date',
    ];
}

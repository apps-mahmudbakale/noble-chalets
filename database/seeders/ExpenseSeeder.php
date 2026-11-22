<?php

namespace Database\Seeders;

use App\Models\Expense;
use Illuminate\Database\Seeder;

class ExpenseSeeder extends Seeder
{
    public function run(): void
    {
        $expenses = [
            ['title' => 'Deep-cleaning supplies — weekly restock', 'category' => 'Housekeeping', 'amount' => 1860000.00, 'currency' => 'NGN', 'expense_date' => '2026-11-18', 'vendor' => 'Alpine Hospitality Supply', 'status' => 'paid', 'notes' => 'Linens, eco-friendly detergents and guest amenities.'],
            ['title' => 'HVAC repair — Penthouse 201', 'category' => 'Maintenance', 'amount' => 5775000.00, 'currency' => 'NGN', 'expense_date' => '2026-11-17', 'vendor' => 'Swiss Climate Tech', 'status' => 'pending', 'notes' => 'Compressor replacement, invoice due end of month.'],
            ['title' => 'Electricity — Alpine wing', 'category' => 'Utilities', 'amount' => 3210750.00, 'currency' => 'NGN', 'expense_date' => '2026-11-15', 'vendor' => 'SwissGrid', 'status' => 'paid', 'notes' => null],
            ['title' => 'Seasonal head chef contract', 'category' => 'Staff', 'amount' => 14700000.00, 'currency' => 'NGN', 'expense_date' => '2026-11-12', 'vendor' => 'Laurent Culinary', 'status' => 'paid', 'notes' => 'November – December retainer.'],
            ['title' => 'Michelin dinner provisions', 'category' => 'Food & Beverage', 'amount' => 2513700.00, 'currency' => 'NGN', 'expense_date' => '2026-11-10', 'vendor' => 'Zurich Gourmet Market', 'status' => 'paid', 'notes' => 'Private seven-course dinner service.'],
            ['title' => 'Ski guide certifications', 'category' => 'Activities', 'amount' => 1335000.00, 'currency' => 'NGN', 'expense_date' => '2026-11-09', 'vendor' => 'Swiss Ski Academy', 'status' => 'paid', 'notes' => null],
            ['title' => 'Helipad transfer fuel', 'category' => 'Transport', 'amount' => 960000.00, 'currency' => 'NGN', 'expense_date' => '2026-11-08', 'vendor' => 'Alpine Air Service', 'status' => 'overdue', 'notes' => 'VIP arrival, Zermatt transfer.'],
            ['title' => 'Winter campaign photoshoot', 'category' => 'Marketing', 'amount' => 4800000.00, 'currency' => 'NGN', 'expense_date' => '2026-11-05', 'vendor' => 'Studio Bernstein', 'status' => 'pending', 'notes' => 'European luxury travel magazines.'],
        ];

        foreach ($expenses as $expense) {
            Expense::updateOrCreate(
                ['title' => $expense['title']],
                $expense
            );
        }
    }
}

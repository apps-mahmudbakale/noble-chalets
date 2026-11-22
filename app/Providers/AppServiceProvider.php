<?php

namespace App\Providers;

use Illuminate\Support\Facades\DB;
use Illuminate\Support\ServiceProvider;

class AppServiceProvider extends ServiceProvider
{
    public function register(): void
    {
        //
    }

    public function boot(): void
    {
        // One-time conversion of legacy CHF/USD seeded amounts to Naira.
        try {
            DB::table('suites')->where('currency', '!=', 'NGN')->update([
                'currency' => 'NGN',
                'price_per_night' => DB::raw('price_per_night * 1500'),
            ]);

            DB::table('expenses')->where('currency', '!=', 'NGN')->update([
                'currency' => 'NGN',
                'amount' => DB::raw('amount * 1500'),
            ]);
        } catch (\Throwable) {
            // Database may not be available during console bootstrap.
        }
    }
}

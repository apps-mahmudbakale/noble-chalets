<?php

namespace App\Support;

class Currency
{
    public const DEFAULT = 'NGN';

    /** @var array<string, string> */
    public const SYMBOLS = [
        'NGN' => '₦',
        'USD' => '$',
        'CHF' => 'CHF',
        'EUR' => '€',
        'GBP' => '£',
    ];

    public static function symbol(string $currency = self::DEFAULT): string
    {
        $code = strtoupper($currency);

        return self::SYMBOLS[$code] ?? $code.' ';
    }

    public static function format(int|float|string|null $amount, string $currency = self::DEFAULT, int $decimals = 0): string
    {
        return self::symbol($currency).' '.number_format((float) ($amount ?? 0), $decimals);
    }
}

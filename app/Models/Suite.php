<?php

namespace App\Models;

use App\Support\Currency;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\HasMany;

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

    public static function money(int|float|string|null $amount, string $currency = Currency::DEFAULT, int $decimals = 0): string
    {
        return Currency::format($amount, $currency, $decimals);
    }

    public function formattedPrice(): string
    {
        return self::money($this->price_per_night, $this->currency);
    }

    public function getImageUrlAttribute(string|null $value): string|null
    {
        if (!$value) {
            return null;
        }

        // Already an absolute URL or a legacy local path (e.g. /images/...)
        if (str_starts_with($value, 'http') || str_starts_with($value, '/')) {
            return $value;
        }

        // Stored file path on the public disk (e.g. "suites/foo.jpg").
        // Use a relative URL so images work regardless of APP_URL / host.
        return '/storage/' . ltrim($value, '/');
    }

    /**
     * Images shown in the suite detail gallery. The first image is the suite's
     * cover photo; the rest are local photos from the shared gallery bundle.
     */
    public function galleryImages(): array
    {
        $additional = [
            'noble-executive-suite' => [
                ['url' => '/images/gallery/lounge-patio.jpeg', 'alt' => 'Lounge with patio access'],
                ['url' => '/images/gallery/kitchenette.jpeg', 'alt' => 'Private kitchenette'],
            ],
            'skyview-heritage-loft' => [
                ['url' => '/images/gallery/chalet-bedroom.jpeg', 'alt' => 'Bedroom retreat'],
                ['url' => '/images/gallery/patio-view.jpeg', 'alt' => 'Mountain patio'],
            ],
            'royal-grand-residence' => [
                ['url' => '/images/gallery/patio-doors.jpeg', 'alt' => 'Light-filled living area'],
                ['url' => '/images/gallery/wardrobe-detail.jpeg', 'alt' => 'Suite details'],
            ],
            'verbier-alpine-sanctuary' => [
                ['url' => '/images/gallery/terrace-railings.jpeg', 'alt' => 'Chalet terrace'],
                ['url' => '/images/gallery/patio-view.jpeg', 'alt' => 'Mountain patio'],
            ],
            'st-moritz-penthouse' => [
                ['url' => '/images/gallery/spa-bathroom.jpeg', 'alt' => 'Spa bathroom'],
                ['url' => '/images/gallery/patio-doors.jpeg', 'alt' => 'Light-filled living area'],
            ],
            'zermatt-peak-manor' => [
                ['url' => '/images/gallery/terrace-railings.jpeg', 'alt' => 'Chalet terrace'],
                ['url' => '/images/gallery/spa-bathroom.jpeg', 'alt' => 'Spa bathroom'],
            ],
        ];

        return array_merge(
            [['url' => $this->image_url, 'alt' => $this->name]],
            $additional[$this->slug] ?? [
                ['url' => '/images/gallery/chalet-bedroom.jpeg', 'alt' => 'Bedroom retreat'],
                ['url' => '/images/gallery/spa-bathroom.jpeg', 'alt' => 'Spa bathroom'],
            ],
        );
    }

    public function bookings(): HasMany
    {
        return $this->hasMany(Booking::class);
    }
}

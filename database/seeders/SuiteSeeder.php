<?php

namespace Database\Seeders;

use App\Models\Suite;
use Illuminate\Database\Seeder;

class SuiteSeeder extends Seeder
{
    /**
     * Run the database seeds.
     */
    public function run(): void
    {
        $suites = [
            [
                'name' => 'Noble Executive Suite',
                'slug' => 'noble-executive-suite',
                'tagline' => 'FROM ₦450,000/NT',
                'price_per_night' => 450000.00,
                'currency' => 'NGN',
                'image_url' => '/images/suites/executive-lounge.jpeg',
                'description' => 'Sophisticated 1-bedroom executive suite with custom walnut finishes, ergonomic workspace, and high-speed fiber-optic connection.',
                'features' => [
                    ['icon' => 'wifi', 'text' => 'Fiber-Optic connectivity'],
                    ['icon' => 'countertops', 'text' => 'Gourmet Kitchenette'],
                    ['icon' => 'laptop_mac', 'text' => 'Ergonomic Workplace'],
                ],
                'bedrooms' => 1,
                'max_guests' => 2,
                'is_available' => true,
                'sort_order' => 1,
            ],
            [
                'name' => 'Skyview Heritage Loft',
                'slug' => 'skyview-heritage-loft',
                'tagline' => 'FROM ₦675,000/NT',
                'price_per_night' => 675000.00,
                'currency' => 'NGN',
                'image_url' => '/images/suites/heritage-bedroom.jpeg',
                'description' => 'Panoramic loft featuring floor-to-ceiling mountain views, private terrace, open fireplace, and bespoke Italian leather seating.',
                'features' => [
                    ['icon' => 'wifi', 'text' => 'Fiber-Optic connectivity'],
                    ['icon' => 'countertops', 'text' => 'Gourmet Kitchenette'],
                    ['icon' => 'laptop_mac', 'text' => 'Ergonomic Workplace'],
                ],
                'bedrooms' => 2,
                'max_guests' => 4,
                'is_available' => true,
                'sort_order' => 2,
            ],
            [
                'name' => 'Royal Grand Residence',
                'slug' => 'royal-grand-residence',
                'tagline' => 'FROM ₦1,200,000/NT',
                'price_per_night' => 1200000.00,
                'currency' => 'NGN',
                'image_url' => '/images/suites/grand-residence-lounge.jpeg',
                'description' => 'Our flagship 4-bedroom luxury residence featuring a private heated infinity plunge pool, full butler pantry, and master sauna.',
                'features' => [
                    ['icon' => 'wifi', 'text' => 'Fiber-Optic connectivity'],
                    ['icon' => 'countertops', 'text' => 'Gourmet Kitchenette'],
                    ['icon' => 'laptop_mac', 'text' => 'Ergonomic Workplace'],
                ],
                'bedrooms' => 4,
                'max_guests' => 8,
                'is_available' => true,
                'sort_order' => 3,
            ],
            [
                'name' => 'Verbier Alpine Sanctuary',
                'slug' => 'verbier-alpine-sanctuary',
                'tagline' => 'FROM ₦825,000/NT',
                'price_per_night' => 825000.00,
                'currency' => 'NGN',
                'image_url' => '/images/suites/alpine-exterior.jpeg',
                'description' => 'Ski-in ski-out residence with private cinema room, timber beam ceiling, stone fireplace, and custom wine cellar.',
                'features' => [
                    ['icon' => 'fireplace', 'text' => 'Stone Fireplace'],
                    ['icon' => 'movie', 'text' => 'Private Cinema Room'],
                    ['icon' => 'wine_bar', 'text' => 'Private Wine Cellar'],
                ],
                'bedrooms' => 3,
                'max_guests' => 6,
                'is_available' => true,
                'sort_order' => 4,
            ],
            [
                'name' => 'St. Moritz Penthouse',
                'slug' => 'st-moritz-penthouse',
                'tagline' => 'FROM ₦1,425,000/NT',
                'price_per_night' => 1425000.00,
                'currency' => 'NGN',
                'image_url' => '/images/suites/penthouse-grounds.jpeg',
                'description' => '360-degree alpine penthouse featuring direct helipad access, private hydrotherapy spa, and personal 24/7 butler service.',
                'features' => [
                    ['icon' => 'spa', 'text' => 'Hydrotherapy Spa'],
                    ['icon' => 'flight_land', 'text' => 'Helipad Transfer Access'],
                    ['icon' => 'room_service', 'text' => '24/7 Personal Butler'],
                ],
                'bedrooms' => 3,
                'max_guests' => 6,
                'is_available' => true,
                'sort_order' => 5,
            ],
            [
                'name' => 'Zermatt Peak Manor',
                'slug' => 'zermatt-peak-manor',
                'tagline' => 'FROM ₦1,800,000/NT',
                'price_per_night' => 1800000.00,
                'currency' => 'NGN',
                'image_url' => '/images/suites/manor-exterior.jpeg',
                'description' => 'Ultra-exclusive 5-bedroom private chalet with heated outdoor pool, private Michelin-trained chef, and panoramic Matterhorn views.',
                'features' => [
                    ['icon' => 'pool', 'text' => 'Heated Outdoor Pool'],
                    ['icon' => 'restaurant', 'text' => 'Private Michelin Chef'],
                    ['icon' => 'landscape', 'text' => 'Direct Matterhorn View'],
                ],
                'bedrooms' => 5,
                'max_guests' => 10,
                'is_available' => true,
                'sort_order' => 6,
            ],
        ];

        foreach ($suites as $data) {
            Suite::updateOrCreate(
                ['slug' => $data['slug']],
                $data
            );
        }
    }
}

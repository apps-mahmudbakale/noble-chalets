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
                'tagline' => 'FROM $299/NT',
                'price_per_night' => 299.00,
                'currency' => '$',
                'image_url' => 'https://lh3.googleusercontent.com/aida-public/AB6AXuCLeGIzqSxGuJfcT0OCVrlUnwID0V4OLsKEyvOMtyb1yUvyAEMJBo_sR735vsVALUo8vCIBkHfNxRVfxij3Eshumd8Dhs-8Q5CRsxOf7AkvpH5E-E0wWRINQ-H8uacvzXNYzMglD-Ht5ZQCQXj1i0ih8wcnYqSlSrKgtBMOcKWlPWSXB_9mmcHt82-zPV7KBS_NsgLoKIyV-gOMjkRp2Y0M_bMKWLDNiGX9-TMMu7LY2QDeHzVh6U_2K0T_uq9JAreldWyJAD3gq1xX',
                'description' => 'Sophisticated 1-bedroom executive suite with custom walnut finishes, ergonomic workspace, and high-speed fiber-optic connection.',
                'features' => [
                    ['icon' => 'wifi', 'text' => 'Fiber-Optic connectivity'],
                    ['icon' => 'countertops', 'text' => 'Gourmet Kitchenette'],
                    ['icon' => 'laptop_mac', 'text' => 'Ergonomic Workplace']
                ],
                'bedrooms' => 1,
                'max_guests' => 2,
                'is_available' => true,
                'sort_order' => 1,
            ],
            [
                'name' => 'Skyview Heritage Loft',
                'slug' => 'skyview-heritage-loft',
                'tagline' => 'FROM $450/NT',
                'price_per_night' => 450.00,
                'currency' => '$',
                'image_url' => 'https://lh3.googleusercontent.com/aida-public/AB6AXuA16SdCN1SeLt2MkYPLIewvR74OsU14ZFUJxHYSzrIjOROeTs9-TuXBz0o3Z3Y8LPv_NGRLLIlMQAIx5sAV1HVXFwgBKQeW5eDKdpHe3wvijtPQ1tanlVGiO47dkQqGwLuO6RvmEmm8ANwhepnvHUEXQUePXI6g9-QQ9MOCPRYCkHReOdOuV7dqYKr_CJe1TdjtAiscBhWwI9K1BGL5s-AsC05GeZ3cUHC4Ut1IBkAkl1dJh_8IF-O7_lH1wOA6u27auUXFO1bcROiu',
                'description' => 'Panoramic loft featuring floor-to-ceiling mountain views, private terrace, open fireplace, and bespoke Italian leather seating.',
                'features' => [
                    ['icon' => 'wifi', 'text' => 'Fiber-Optic connectivity'],
                    ['icon' => 'countertops', 'text' => 'Gourmet Kitchenette'],
                    ['icon' => 'laptop_mac', 'text' => 'Ergonomic Workplace']
                ],
                'bedrooms' => 2,
                'max_guests' => 4,
                'is_available' => true,
                'sort_order' => 2,
            ],
            [
                'name' => 'Royal Grand Residence',
                'slug' => 'royal-grand-residence',
                'tagline' => 'FROM $799/NT',
                'price_per_night' => 799.00,
                'currency' => '$',
                'image_url' => 'https://lh3.googleusercontent.com/aida-public/AB6AXuCDIGI796JSndj-VRqMV5OM0btUdSiDyonzHg1fgd8I_qrMnwm_q-aez2ZzWLp8Tf1tEkL9gaKHUJRVdRax97-9UAKJG2DySorITsSJrBPL8d_k8CQvXDoP9n5PBc8KMOiUkB3N7J_O_Pz4oT2yEH91L7i5WaCN6Do6kDr65D2zxlYYjHzRW6-pJktiaw2iioRgjllzHquhPitEhoDTV7CZEHJMFCP7RvzofcS_C9rmP4F-UPOUD6yT-lAtNt73FovNj42ihgOhQveb',
                'description' => 'Our flagship 4-bedroom luxury residence featuring a private heated infinity plunge pool, full butler pantry, and master sauna.',
                'features' => [
                    ['icon' => 'wifi', 'text' => 'Fiber-Optic connectivity'],
                    ['icon' => 'countertops', 'text' => 'Gourmet Kitchenette'],
                    ['icon' => 'laptop_mac', 'text' => 'Ergonomic Workplace']
                ],
                'bedrooms' => 4,
                'max_guests' => 8,
                'is_available' => true,
                'sort_order' => 3,
            ],
            [
                'name' => 'Verbier Alpine Sanctuary',
                'slug' => 'verbier-alpine-sanctuary',
                'tagline' => 'FROM $550/NT',
                'price_per_night' => 550.00,
                'currency' => '$',
                'image_url' => 'https://images.unsplash.com/photo-1613977257363-707ba9348227?auto=format&fit=crop&w=1000&q=80',
                'description' => 'Ski-in ski-out residence with private cinema room, timber beam ceiling, stone fireplace, and custom wine cellar.',
                'features' => [
                    ['icon' => 'fireplace', 'text' => 'Stone Fireplace'],
                    ['icon' => 'movie', 'text' => 'Private Cinema Room'],
                    ['icon' => 'wine_bar', 'text' => 'Private Wine Cellar']
                ],
                'bedrooms' => 3,
                'max_guests' => 6,
                'is_available' => true,
                'sort_order' => 4,
            ],
            [
                'name' => 'St. Moritz Penthouse',
                'slug' => 'st-moritz-penthouse',
                'tagline' => 'FROM $950/NT',
                'price_per_night' => 950.00,
                'currency' => '$',
                'image_url' => 'https://images.unsplash.com/photo-1600585154340-be6161a56a0c?auto=format&fit=crop&w=1000&q=80',
                'description' => '360-degree alpine penthouse featuring direct helipad access, private hydrotherapy spa, and personal 24/7 butler service.',
                'features' => [
                    ['icon' => 'spa', 'text' => 'Hydrotherapy Spa'],
                    ['icon' => 'flight_land', 'text' => 'Helipad Transfer Access'],
                    ['icon' => 'room_service', 'text' => '24/7 Personal Butler']
                ],
                'bedrooms' => 3,
                'max_guests' => 6,
                'is_available' => true,
                'sort_order' => 5,
            ],
            [
                'name' => 'Zermatt Peak Manor',
                'slug' => 'zermatt-peak-manor',
                'tagline' => 'FROM $1,200/NT',
                'price_per_night' => 1200.00,
                'currency' => '$',
                'image_url' => 'https://images.unsplash.com/photo-1542314831-068cd1dbfeeb?auto=format&fit=crop&w=1000&q=80',
                'description' => 'Ultra-exclusive 5-bedroom private chalet with heated outdoor pool, private Michelin-trained chef, and panoramic Matterhorn views.',
                'features' => [
                    ['icon' => 'pool', 'text' => 'Heated Outdoor Pool'],
                    ['icon' => 'restaurant', 'text' => 'Private Michelin Chef'],
                    ['icon' => 'landscape', 'text' => 'Direct Matterhorn View']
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

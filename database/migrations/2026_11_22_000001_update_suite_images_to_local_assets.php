<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Support\Facades\DB;

return new class extends Migration
{
    /**
     * Point each suite at the local photo extracted from the gallery bundle.
     */
    public function up(): void
    {
        $images = [
            'noble-executive-suite' => '/images/suites/executive-lounge.jpeg',
            'skyview-heritage-loft' => '/images/suites/heritage-bedroom.jpeg',
            'royal-grand-residence' => '/images/suites/grand-residence-lounge.jpeg',
            'verbier-alpine-sanctuary' => '/images/suites/alpine-exterior.jpeg',
            'st-moritz-penthouse' => '/images/suites/penthouse-grounds.jpeg',
            'zermatt-peak-manor' => '/images/suites/manor-exterior.jpeg',
        ];

        foreach ($images as $slug => $imageUrl) {
            DB::table('suites')
                ->where('slug', $slug)
                ->update(['image_url' => $imageUrl]);
        }
    }

    /**
     * Restore the previous remote images if the migration is rolled back.
     */
    public function down(): void
    {
        $images = [
            'noble-executive-suite' => 'https://lh3.googleusercontent.com/aida-public/AB6AXuCLeGIzqSxGuJfcT0OCVrlUnwID0V4OLsKEyvOMtyb1yUvyAEMJBo_sR735vsVALUo8vCIBkHfNxRVfxij3Eshumd8Dhs-8Q5CRsxOf7AkvpH5E-E0wWRINQ-H8uacvzXNYzMglD-Ht5ZQCQXj1i0ih8wcnYqSlSrKgtBMOcKWlPWSXB_9mmcHt82-zPV7KBS_NsgLoKIyV-gOMjkRp2Y0M_bMKWLDNiGX9-TMMu7LY2QDeHzVh6U_2K0T_uq9JAreldWyJAD3gq1xX',
            'skyview-heritage-loft' => 'https://lh3.googleusercontent.com/aida-public/AB6AXuA16SdCN1SeLt2MkYPLIewvR74OsU14ZFUJxHYSzrIjOROeTs9-TuXBz0o3Z3Y8LPv_NGRLLIlMQAIx5sAV1HVXFwgBKQeW5eDKdpHe3wvijtPQ1tanlVGiO47dkQqGwLuO6RvmEmm8ANwhepnvHUEXQUePXI6g9-QQ9MOCPRYCkHReOdOuV7dqYKr_CJe1TdjtAiscBhWwI9K1BGL5s-AsC05GeZ3cUHC4Ut1IBkAkl1dJh_8IF-O7_lH1wOA6u27auUXFO1bcROiu',
            'royal-grand-residence' => 'https://lh3.googleusercontent.com/aida-public/AB6AXuCDIGI796JSndj-VRqMV5OM0btUdSiDyonzHg1fgd8I_qrMnwm_q-aez2ZzWLp8Tf1tEkL9gaKHUJRVdRax97-9UAKJG2DySorITsSJrBPL8d_k8CQvXDoP9n5PBc8KMOiUkB3N7J_O_Pz4oT2yEH91L7i5WaCN6Do6kDr65D2zxlYYjHzRW6-pJktiaw2iioRgjllzHquhPitEhoDTV7CZEHJMFCP7RvzofcS_C9rmP4F-UPOUD6yT-lAtNt73FovNj42ihgOhQveb',
            'verbier-alpine-sanctuary' => 'https://images.unsplash.com/photo-1613977257363-707ba9348227?auto=format&fit=crop&w=1000&q=80',
            'st-moritz-penthouse' => 'https://images.unsplash.com/photo-1600585154340-be6161a56a0c?auto=format&fit=crop&w=1000&q=80',
            'zermatt-peak-manor' => 'https://images.unsplash.com/photo-1542314831-068cd1dbfeeb?auto=format&fit=crop&w=1000&q=80',
        ];

        foreach ($images as $slug => $imageUrl) {
            DB::table('suites')
                ->where('slug', $slug)
                ->update(['image_url' => $imageUrl]);
        }
    }
};

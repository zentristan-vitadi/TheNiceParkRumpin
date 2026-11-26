<?php

namespace Database\Seeders;

use App\Models\Facility;
use Illuminate\Database\Seeder;

class FacilitySeeder extends Seeder
{
    /**
     * Run the database seeds.
     */
    public function run(): void
    {
        $facilities = [
            [
                'name' => 'Mini Zoo Interaktif',
                'description' => 'Mengenal dan memberi makan beragam satwa jinak seperti domba merino, kelinci, burung unta, dan rusa dalam lingkungan yang bersih.',
                'image' => 'assets/mini_zoo-nicepark.webp',
                'sort_order' => 1,
                'is_active' => true,
            ],
            [
                'name' => 'Rainbow Slide',
                'description' => 'Seluncuran warna-warni raksasa yang seru dan menantang untuk anak-anak maupun dewasa dengan standar keamanan tinggi.',
                'image' => 'assets/rainbow-slide.webp',
                'sort_order' => 2,
                'is_active' => true,
            ],
            [
                'name' => 'Playground Edukatif',
                'description' => 'Area bermain terbuka dan tertutup yang luas dengan aneka wahana ketangkasan motorik anak yang ramah keluarga.',
                'image' => 'assets/TheNicePark.webp',
                'sort_order' => 3,
                'is_active' => true,
            ],
            [
                'name' => 'Resto & Food Court',
                'description' => 'Sajian kuliner nusantara dan aneka camilan lezat dengan pemandangan perbukitan asri yang nyaman untuk santap bersama.',
                'image' => 'assets/about_us.webp',
                'sort_order' => 4,
                'is_active' => true,
            ],
        ];

        foreach ($facilities as $facility) {
            Facility::updateOrCreate(['name' => $facility['name']], $facility);
        }
    }
}

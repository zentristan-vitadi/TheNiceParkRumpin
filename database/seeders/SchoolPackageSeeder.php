<?php

namespace Database\Seeders;

use App\Models\SchoolPackage;
use Illuminate\Database\Seeder;

class SchoolPackageSeeder extends Seeder
{
    /**
     * Run the database seeds.
     */
    public function run(): void
    {
        $packages = [
            [
                'name' => 'Paket Edukasi Satwa Cilik (TK & SD)',
                'description' => 'Program kunjungan edukatif pengenalan fauna jinak, sesi interaktif memberi pakan satwa didampingi pemandu edukasi, serta akses playground bebas.',
                'price_per_person' => 45000,
                'min_participants' => 20,
                'inclusions' => [
                    'Tiket masuk taman & mini zoo',
                    'Pemandu edukasi satwa (tour guide)',
                    'Pakan satwa (feeding pack) per peserta',
                    'Akses bebas ke Kids Playground',
                    'Area kumpul pendopo khusus rombongan',
                ],
                'image' => 'assets/mini_zoo-nicepark.webp',
                'is_active' => true,
            ],
            [
                'name' => 'Paket Petualangan Edukasi Lengkap (SD & SMP)',
                'description' => 'Paket lengkap studi lapangan dengan aktivitas edukasi flora-fauna, wahana bermain Rainbow Slide, serta makan siang bergizi untuk seluruh rombongan.',
                'price_per_person' => 75000,
                'min_participants' => 30,
                'inclusions' => [
                    'Tiket masuk terusan (taman, zoo, playground)',
                    '1x tiket Rainbow Slide per peserta',
                    'Paket pakan satwa & pemandu profesional',
                    'Makan siang (bento box) & air mineral',
                    'Sertifikat kunjungan sekolah',
                    'Area istirahat tenda VIP rombongan',
                ],
                'image' => 'assets/rainbow-slide.webp',
                'is_active' => true,
            ],
        ];

        foreach ($packages as $pkg) {
            SchoolPackage::updateOrCreate(['name' => $pkg['name']], $pkg);
        }
    }
}

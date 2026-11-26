<?php

namespace Database\Seeders;

use App\Enums\DiscountType;
use App\Models\Discount;
use Carbon\Carbon;
use Illuminate\Database\Seeder;

class DiscountSeeder extends Seeder
{
    /**
     * Run the database seeds.
     */
    public function run(): void
    {
        // Contoh diskon pembukaan 10% untuk semua tiket umum
        Discount::updateOrCreate(
            ['name' => 'Promo Diskon Liburan Keluarga 10%'],
            [
                'ticket_id' => null,
                'type' => DiscountType::Percent,
                'value' => 10,
                'min_qty' => 3,
                'start_date' => Carbon::now()->subDays(7)->toDateString(),
                'end_date' => Carbon::now()->addDays(60)->toDateString(),
                'is_active' => true,
            ]
        );
    }
}

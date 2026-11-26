<?php

namespace Database\Seeders;

use App\Models\Ticket;
use Illuminate\Database\Seeder;

class TicketSeeder extends Seeder
{
    /**
     * Run the database seeds.
     */
    public function run(): void
    {
        $tickets = [
            [
                'name' => 'Tiket Dewasa',
                'price' => 30000,
                'description' => 'Akses penuh ke area taman, mini zoo, dan seluruh spot foto untuk pengunjung dewasa (usia di atas 12 tahun).',
                'is_active' => true,
            ],
            [
                'name' => 'Tiket Anak',
                'price' => 25000,
                'description' => 'Akses penuh ke taman, mini zoo, dan area playground khusus anak-anak (usia 2 - 12 tahun). Anak di bawah 2 tahun gratis.',
                'is_active' => true,
            ],
            [
                'name' => 'Tiket Terusan VIP',
                'price' => 60000,
                'description' => 'Tiket terusan all-in-one mencakup akses playground premium, mini zoo interaktif, serta wahana rainbow slide.',
                'is_active' => true,
            ],
        ];

        foreach ($tickets as $ticket) {
            Ticket::updateOrCreate(['name' => $ticket['name']], $ticket);
        }
    }
}

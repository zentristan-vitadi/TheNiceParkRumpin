<?php

use App\Models\Facility;
use App\Models\SchoolPackage;
use App\Models\Ticket;

test('landing page can be rendered with dynamic backend data', function () {
    $ticket = Ticket::create([
        'name' => 'Tiket Uji Coba Beranda',
        'price' => 28000,
        'description' => 'Akses seluruh wahana',
        'is_active' => true,
    ]);

    $facility = Facility::create([
        'name' => 'Wahana Kereta Mini',
        'description' => 'Kereta keliling taman',
        'sort_order' => 1,
        'is_active' => true,
    ]);

    $response = $this->get('/');

    $response->assertStatus(200);
    $response->assertSee('The Nice Park');
    $response->assertSee('Tiket Uji Coba Beranda');
    $response->assertSee('28.000');
    $response->assertSee('Wahana Kereta Mini');
});

test('tickets catalog page renders both general tickets and school packages', function () {
    $ticket = Ticket::create([
        'name' => 'Tiket Dewasa Khusus',
        'price' => 35000,
        'is_active' => true,
    ]);

    $package = SchoolPackage::create([
        'name' => 'Paket Agro Edukasi',
        'price_per_person' => 50000,
        'min_participants' => 30,
        'inclusions' => ['Feeding satwa', 'Makan siang'],
        'is_active' => true,
    ]);

    $response = $this->get('/tickets');

    $response->assertStatus(200);
    $response->assertSee('Tiket Dewasa Khusus');
    $response->assertSee('35.000');
    $response->assertSee('Paket Agro Edukasi');
    $response->assertSee('50.000');
    $response->assertSee('Min. 30 peserta');
});

test('ticket detail page displays ticket information or 404 if inactive', function () {
    $activeTicket = Ticket::create([
        'name' => 'Tiket Terusan Spesial',
        'price' => 45000,
        'description' => 'Termasuk semua wahana bermain',
        'is_active' => true,
    ]);

    $inactiveTicket = Ticket::create([
        'name' => 'Tiket Lama Tidak Aktif',
        'price' => 15000,
        'is_active' => false,
    ]);

    // Active
    $response = $this->get('/tickets/'.$activeTicket->id);
    $response->assertStatus(200);
    $response->assertSee('Tiket Terusan Spesial');
    $response->assertSee('45.000');

    // Inactive
    $responseInactive = $this->get('/tickets/'.$inactiveTicket->id);
    $responseInactive->assertStatus(404);
});

test('school package detail page displays package information or 404 if inactive', function () {
    $activePackage = SchoolPackage::create([
        'name' => 'Paket Outbound Pelajar',
        'price_per_person' => 65000,
        'min_participants' => 25,
        'description' => 'Latihan ketangkasan dan mini zoo',
        'inclusions' => ['Pemandu ramah', 'Sertifikat sekolah'],
        'is_active' => true,
    ]);

    $inactivePackage = SchoolPackage::create([
        'name' => 'Paket Kedaluwarsa',
        'price_per_person' => 40000,
        'min_participants' => 20,
        'is_active' => false,
    ]);

    // Active
    $response = $this->get('/school-packages/'.$activePackage->id);
    $response->assertStatus(200);
    $response->assertSee('Paket Outbound Pelajar');
    $response->assertSee('65.000');
    $response->assertSee('Minimal 25 peserta');
    $response->assertSee('Pemandu ramah');

    // Inactive
    $responseInactive = $this->get('/school-packages/'.$inactivePackage->id);
    $responseInactive->assertStatus(404);
});

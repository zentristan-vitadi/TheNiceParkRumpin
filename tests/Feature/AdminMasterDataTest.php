<?php

use App\Enums\DiscountType;
use App\Enums\UserRole;
use App\Models\Discount;
use App\Models\Facility;
use App\Models\SchoolPackage;
use App\Models\Ticket;
use App\Models\User;
use Illuminate\Http\UploadedFile;
use Illuminate\Support\Facades\Storage;

test('staff and admin can manage tickets', function () {
    $staff = User::factory()->staff()->create();

    // Create
    $response = $this->actingAs($staff)->post(route('admin.tickets.store'), [
        'name' => 'Tiket Uji Coba',
        'price' => 35000,
        'description' => 'Deskripsi tiket uji coba',
        'is_active' => '1',
    ]);
    $response->assertRedirect(route('admin.tickets.index'));
    $this->assertDatabaseHas('tickets', ['name' => 'Tiket Uji Coba', 'price' => 35000]);

    $ticket = Ticket::where('name', 'Tiket Uji Coba')->first();

    // Update
    $responseUpdate = $this->actingAs($staff)->put(route('admin.tickets.update', $ticket), [
        'name' => 'Tiket Uji Coba Diperbarui',
        'price' => 40000,
        'description' => 'Deskripsi baru',
        'is_active' => '1',
    ]);
    $responseUpdate->assertRedirect(route('admin.tickets.index'));
    $this->assertDatabaseHas('tickets', ['name' => 'Tiket Uji Coba Diperbarui', 'price' => 40000]);

    // Delete (soft delete)
    $responseDelete = $this->actingAs($staff)->delete(route('admin.tickets.destroy', $ticket));
    $responseDelete->assertRedirect(route('admin.tickets.index'));
    $this->assertSoftDeleted('tickets', ['id' => $ticket->id]);
});

test('admin can manage school packages with inclusions and image', function () {
    Storage::fake('public');
    $admin = User::factory()->admin()->create();

    $image = UploadedFile::fake()->image('package.jpg');

    $response = $this->actingAs($admin)->post(route('admin.school-packages.store'), [
        'name' => 'Paket Edukasi Anak',
        'price_per_person' => 50000,
        'min_participants' => 25,
        'description' => 'Kunjungan seru',
        'inclusions_text' => "Tiket Taman\nTour Guide\nMakan Siang",
        'image_file' => $image,
        'is_active' => '1',
    ]);

    $response->assertRedirect(route('admin.school-packages.index'));
    $pkg = SchoolPackage::where('name', 'Paket Edukasi Anak')->first();
    expect($pkg)->not->toBeNull();
    expect($pkg->min_participants)->toBe(25);
    expect($pkg->inclusions)->toBe(['Tiket Taman', 'Tour Guide', 'Makan Siang']);
    expect($pkg->image)->not->toBeNull();

    // Soft delete
    $this->actingAs($admin)->delete(route('admin.school-packages.destroy', $pkg));
    $this->assertSoftDeleted('school_packages', ['id' => $pkg->id]);
});

test('admin can manage facilities', function () {
    Storage::fake('public');
    $admin = User::factory()->admin()->create();

    $response = $this->actingAs($admin)->post(route('admin.facilities.store'), [
        'name' => 'Wahana Bianglala',
        'sort_order' => 5,
        'description' => 'Pemandangan indah dari ketinggian',
        'is_active' => '1',
    ]);

    $response->assertRedirect(route('admin.facilities.index'));
    $facility = Facility::where('name', 'Wahana Bianglala')->first();
    expect($facility)->not->toBeNull();
    expect($facility->sort_order)->toBe(5);

    // Soft delete
    $this->actingAs($admin)->delete(route('admin.facilities.destroy', $facility));
    $this->assertSoftDeleted('facilities', ['id' => $facility->id]);
});

test('admin can create staff user, but cannot deactivate or delete themselves', function () {
    $admin = User::factory()->admin()->create();

    // Create staff
    $response = $this->actingAs($admin)->post(route('admin.users.store'), [
        'name' => 'Staf Baru',
        'email' => 'stafbaru@nicepark.com',
        'phone' => '081234567899',
        'password' => 'password123',
        'is_active' => '1',
    ]);
    $response->assertRedirect(route('admin.users.index'));
    $staff = User::where('email', 'stafbaru@nicepark.com')->first();
    expect($staff)->not->toBeNull();
    expect($staff->role)->toBe(UserRole::Staff);

    // Admin tries to deactivate themselves
    $responseDeactivateSelf = $this->actingAs($admin)->put(route('admin.users.update', $admin), [
        'name' => $admin->name,
        'email' => $admin->email,
        'phone' => $admin->phone,
        'is_active' => '0',
    ]);
    $responseDeactivateSelf->assertSessionHas('error');
    expect($admin->fresh()->is_active)->toBeTrue();

    // Admin tries to delete themselves
    $responseDeleteSelf = $this->actingAs($admin)->delete(route('admin.users.destroy', $admin));
    $responseDeleteSelf->assertSessionHas('error');
    expect(User::find($admin->id))->not->toBeNull();
});

test('staff and admin can manage discounts', function () {
    $staff = User::factory()->staff()->create();

    // Percent discount
    $response = $this->actingAs($staff)->post(route('admin.discounts.store'), [
        'name' => 'Diskon Ramadhan 15%',
        'type' => 'percent',
        'value' => 15,
        'min_qty' => 2,
        'start_date' => now()->toDateString(),
        'end_date' => now()->addDays(10)->toDateString(),
        'is_active' => '1',
    ]);
    $response->assertRedirect(route('admin.discounts.index'));
    $this->assertDatabaseHas('discounts', ['name' => 'Diskon Ramadhan 15%', 'type' => DiscountType::Percent->value]);

    // Buy X Get Y discount
    $responseBogo = $this->actingAs($staff)->post(route('admin.discounts.store'), [
        'name' => 'Beli 3 Gratis 1',
        'type' => 'buy_x_get_y',
        'buy_qty' => 3,
        'free_qty' => 1,
        'start_date' => now()->toDateString(),
        'end_date' => now()->addDays(15)->toDateString(),
        'is_active' => '1',
    ]);
    $responseBogo->assertRedirect(route('admin.discounts.index'));
    $this->assertDatabaseHas('discounts', ['name' => 'Beli 3 Gratis 1', 'buy_qty' => 3, 'free_qty' => 1]);
});

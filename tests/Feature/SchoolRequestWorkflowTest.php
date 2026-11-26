<?php

use App\Enums\OrderStatus;
use App\Enums\SchoolRequestStatus;
use App\Enums\UserRole;
use App\Models\Order;
use App\Models\SchoolPackage;
use App\Models\SchoolRequest;
use App\Models\User;
use Carbon\Carbon;
use Database\Seeders\DatabaseSeeder;
use Illuminate\Http\UploadedFile;
use Illuminate\Support\Facades\Storage;

beforeEach(function () {
    $this->seed(DatabaseSeeder::class);
    Storage::fake('local');
});

test('customer can view school requests index and download csv template', function () {
    $customer = User::where('role', UserRole::Customer)->first();

    $response = $this->actingAs($customer)->get(route('school-requests.index'));
    $response->assertOk();
    $response->assertSee('Pengajuan Rombongan');

    $templateResponse = $this->actingAs($customer)->get(route('school-requests.template'));
    $templateResponse->assertOk();
    $templateResponse->assertHeader('content-type', 'text/csv; charset=UTF-8');
});

test('customer can preview valid participant csv file via ajax', function () {
    $customer = User::where('role', UserRole::Customer)->first();
    $package = SchoolPackage::first();

    $csvContent = "No,Nama Lengkap,Peran\n1,Andi Pratama,Siswa\n2,Budi Santoso,Siswa\n3,Citra Dewi,Guru\n";
    $file = UploadedFile::fake()->createWithContent('peserta.csv', $csvContent);

    $response = $this->actingAs($customer)->postJson(route('school-requests.preview'), [
        'participant_file' => $file,
        'package_id' => $package->id,
    ]);

    $response->assertOk();
    $response->assertJson([
        'success' => true,
        'count' => 3,
    ]);
});

test('cannot submit school request with visit date less than H-7', function () {
    $customer = User::where('role', UserRole::Customer)->first();
    $package = SchoolPackage::first();

    $csvContent = "No,Nama Lengkap,Peran\n1,Andi Pratama,Siswa\n";
    $file = UploadedFile::fake()->createWithContent('peserta.csv', $csvContent);
    $letter = UploadedFile::fake()->create('surat.pdf', 100, 'application/pdf');

    $response = $this->actingAs($customer)->post(route('school-requests.store'), [
        'school_package_id' => $package->id,
        'school_name' => 'SD Negeri 01 Rumpin',
        'pic_name' => 'Budi Santoso',
        'pic_phone' => '081234567890',
        'visit_date' => Carbon::today()->addDays(2)->format('Y-m-d'), // Less than H-7
        'letter_file' => $letter,
        'participant_file' => $file,
    ]);

    $response->assertSessionHasErrors('visit_date');
});

test('cannot submit school request if participant count is below package minimum', function () {
    $customer = User::where('role', UserRole::Customer)->first();
    $package = SchoolPackage::first(); // min_participants is typically 20

    // Only 2 participants
    $csvContent = "No,Nama Lengkap,Peran\n1,Andi Pratama,Siswa\n2,Budi Santoso,Guru\n";
    $file = UploadedFile::fake()->createWithContent('peserta.csv', $csvContent);
    $letter = UploadedFile::fake()->create('surat.pdf', 100, 'application/pdf');

    $response = $this->actingAs($customer)->post(route('school-requests.store'), [
        'school_package_id' => $package->id,
        'school_name' => 'SD Negeri 01 Rumpin',
        'pic_name' => 'Budi Santoso',
        'pic_phone' => '081234567890',
        'visit_date' => Carbon::today()->addDays(10)->format('Y-m-d'),
        'letter_file' => $letter,
        'participant_file' => $file,
    ]);

    $response->assertSessionHasErrors('participant_file');
});

test('customer can successfully submit school request with valid data', function () {
    $customer = User::where('role', UserRole::Customer)->first();
    $package = SchoolPackage::first();

    // Create 25 participants to meet package min_participants
    $rows = ['No,Nama Lengkap,Peran'];
    for ($i = 1; $i <= 25; $i++) {
        $rows[] = "{$i},Peserta Murid {$i},Siswa";
    }
    $csvContent = implode("\n", $rows)."\n";
    $file = UploadedFile::fake()->createWithContent('peserta.csv', $csvContent);
    $letter = UploadedFile::fake()->create('surat_permohonan.pdf', 200, 'application/pdf');

    $response = $this->actingAs($customer)->post(route('school-requests.store'), [
        'school_package_id' => $package->id,
        'school_name' => 'SMP Negeri 02 Rumpin',
        'pic_name' => 'Drs. H. Mulyadi',
        'pic_phone' => '081298765432',
        'visit_date' => Carbon::today()->addDays(14)->format('Y-m-d'),
        'letter_file' => $letter,
        'participant_file' => $file,
    ]);

    $requestRecord = SchoolRequest::where('school_name', 'SMP Negeri 02 Rumpin')->first();
    expect($requestRecord)->not->toBeNull();
    expect($requestRecord->participant_count)->toBe(25);
    expect($requestRecord->status)->toBe(SchoolRequestStatus::Pending);

    $response->assertRedirect(route('school-requests.show', $requestRecord));
    Storage::disk('local')->assertExists($requestRecord->letter_file);
});

test('customer cannot view or edit another customer school request', function () {
    $customer1 = User::where('role', UserRole::Customer)->first();
    $customer2 = User::factory()->create(['role' => UserRole::Customer]);
    $package = SchoolPackage::first();

    $schoolRequest = SchoolRequest::create([
        'user_id' => $customer1->id,
        'school_package_id' => $package->id,
        'school_name' => 'SD Harapan Bangsa',
        'pic_name' => 'Ibu Rina',
        'pic_phone' => '081234567890',
        'visit_date' => Carbon::today()->addDays(10),
        'participants' => [['no' => 1, 'name' => 'Ali', 'role' => 'Siswa']],
        'participant_count' => 1,
        'letter_file' => 'school-letters/fake.pdf',
        'status' => SchoolRequestStatus::Pending,
    ]);

    // Customer 2 tries to view customer 1's request -> 403
    $this->actingAs($customer2)->get(route('school-requests.show', $schoolRequest))->assertForbidden();

    // Customer 2 tries to edit customer 1's request -> 403
    $this->actingAs($customer2)->get(route('school-requests.edit', $schoolRequest))->assertForbidden();

    // Customer 2 tries to download letter -> 403
    $this->actingAs($customer2)->get(route('school-requests.letter', $schoolRequest))->assertForbidden();
});

test('staff or admin can approve school request and generate order', function () {
    $staff = User::where('role', UserRole::Staff)->first();
    $customer = User::where('role', UserRole::Customer)->first();
    $package = SchoolPackage::first();

    $schoolRequest = SchoolRequest::create([
        'user_id' => $customer->id,
        'school_package_id' => $package->id,
        'school_name' => 'SMA Negeri 1 Bogor',
        'pic_name' => 'Pak Ahmad',
        'pic_phone' => '081233445566',
        'visit_date' => Carbon::today()->addDays(12),
        'participants' => [
            ['no' => 1, 'name' => 'Siswa 1', 'role' => 'Siswa'],
            ['no' => 2, 'name' => 'Siswa 2', 'role' => 'Siswa'],
        ],
        'participant_count' => 25,
        'letter_file' => 'school-letters/fake.pdf',
        'status' => SchoolRequestStatus::Pending,
    ]);

    $response = $this->actingAs($staff)->post(route('admin.school-requests.approve', $schoolRequest));
    $response->assertRedirect();
    $response->assertSessionHas('success');

    $schoolRequest->refresh();
    expect($schoolRequest->status)->toBe(SchoolRequestStatus::Approved);
    expect($schoolRequest->reviewed_by)->toBe($staff->id);
    expect($schoolRequest->reviewed_at)->not->toBeNull();

    // Check generated order
    $order = Order::where('school_request_id', $schoolRequest->id)->first();
    expect($order)->not->toBeNull();
    expect($order->type)->toBe('school');
    expect($order->status)->toBe(OrderStatus::PendingPayment);
    expect((float) $order->total_amount)->toBe(25 * (float) $package->price_per_person);
    expect($order->items)->toHaveCount(1);
    expect($order->items->first()->quantity)->toBe(25);
});

test('staff or admin can reject school request with reason', function () {
    $admin = User::where('role', UserRole::Admin)->first();
    $customer = User::where('role', UserRole::Customer)->first();
    $package = SchoolPackage::first();

    $schoolRequest = SchoolRequest::create([
        'user_id' => $customer->id,
        'school_package_id' => $package->id,
        'school_name' => 'SMP Budi Utomo',
        'pic_name' => 'Pak Joko',
        'pic_phone' => '081233445577',
        'visit_date' => Carbon::today()->addDays(15),
        'participants' => [['no' => 1, 'name' => 'Siswa 1', 'role' => 'Siswa']],
        'participant_count' => 20,
        'letter_file' => 'school-letters/fake.pdf',
        'status' => SchoolRequestStatus::Pending,
    ]);

    $response = $this->actingAs($admin)->post(route('admin.school-requests.reject', $schoolRequest), [
        'rejection_reason' => 'Kuota pengunjung sekolah pada tanggal tersebut sudah penuh dan melebihi batas harian.',
    ]);

    $response->assertRedirect();
    $response->assertSessionHas('success');

    $schoolRequest->refresh();
    expect($schoolRequest->status)->toBe(SchoolRequestStatus::Rejected);
    expect($schoolRequest->rejection_reason)->toContain('Kuota pengunjung');
    expect($schoolRequest->reviewed_by)->toBe($admin->id);
});

test('admin can export participant roster to csv', function () {
    $admin = User::where('role', UserRole::Admin)->first();
    $customer = User::where('role', UserRole::Customer)->first();
    $package = SchoolPackage::first();

    $schoolRequest = SchoolRequest::create([
        'user_id' => $customer->id,
        'school_package_id' => $package->id,
        'school_name' => 'SMA 1 Rumpin',
        'pic_name' => 'Pak Hendra',
        'pic_phone' => '081299887766',
        'visit_date' => Carbon::today()->addDays(10),
        'participants' => [
            ['no' => 1, 'name' => 'Ahmad Fadhil', 'role' => 'Siswa'],
            ['no' => 2, 'name' => 'Dewi Lestari', 'role' => 'Guru'],
        ],
        'participant_count' => 2,
        'letter_file' => 'school-letters/fake.pdf',
        'status' => SchoolRequestStatus::Pending,
    ]);

    $response = $this->actingAs($admin)->get(route('admin.school-requests.export-participants', $schoolRequest));
    $response->assertOk();
    $response->assertHeader('content-type', 'text/csv; charset=UTF-8');
});

<?php

use App\Enums\OrderStatus;
use App\Enums\SchoolRequestStatus;
use App\Enums\UserRole;
use App\Models\Order;
use App\Models\OrderItem;
use App\Models\SchoolPackage;
use App\Models\SchoolRequest;
use App\Models\Ticket;
use App\Models\User;
use Carbon\Carbon;
use Database\Seeders\DatabaseSeeder;

beforeEach(function () {
    $this->seed(DatabaseSeeder::class);
});

function createGateOrder(User $customer, OrderStatus $status = OrderStatus::Paid, ?Carbon $usedAt = null): Order
{
    $ticket = Ticket::where('name', 'Tiket Dewasa')->first();

    $order = Order::create([
        'user_id' => $customer->id,
        'booking_code' => 'NPR-'.now()->format('Ymd').'-'.strtoupper(bin2hex(random_bytes(3))),
        'type' => 'general',
        'visit_date' => Carbon::today(),
        'subtotal' => 60000,
        'discount_amount' => 0,
        'total_amount' => 60000,
        'status' => $status,
        'expires_at' => Carbon::now()->addHour(),
        'paid_at' => $status === OrderStatus::Paid ? Carbon::now() : null,
        'used_at' => $usedAt,
    ]);

    OrderItem::create([
        'order_id' => $order->id,
        'ticket_id' => $ticket->id,
        'item_name' => $ticket->name,
        'unit_price' => 30000,
        'quantity' => 2,
        'fast_lane_qty' => 1,
        'fast_lane_price' => 25000,
        'is_bonus' => false,
    ]);

    return $order;
}

test('staff and admin can access orders index with operational filters', function () {
    $staff = User::where('role', UserRole::Staff)->first();
    $customer = User::where('role', UserRole::Customer)->first();
    $order = createGateOrder($customer);

    $response = $this->actingAs($staff)->get(route('admin.orders.index'));
    $response->assertOk();
    $response->assertSeeText('Operasional Pesanan');
    $response->assertSee($order->booking_code);
});

test('customer cannot access admin orders index or show', function () {
    $customer = User::where('role', UserRole::Customer)->first();
    $order = createGateOrder($customer);

    $this->actingAs($customer)->get(route('admin.orders.index'))->assertForbidden();
    $this->actingAs($customer)->get(route('admin.orders.show', $order))->assertForbidden();
    $this->actingAs($customer)->patch(route('admin.orders.mark-used', $order))->assertForbidden();
});

test('staff can mark valid paid order as used at gate', function () {
    $staff = User::where('role', UserRole::Staff)->first();
    $customer = User::where('role', UserRole::Customer)->first();
    $order = createGateOrder($customer, OrderStatus::Paid);

    expect($order->isUsed())->toBeFalse();

    $response = $this->actingAs($staff)->patch(route('admin.orders.mark-used', $order));

    $response->assertRedirect();
    $response->assertSessionHas('success');

    $order->refresh();
    expect($order->isUsed())->toBeTrue();
    expect($order->used_at)->not->toBeNull();
});

test('cannot mark unpaid order as used at gate', function () {
    $staff = User::where('role', UserRole::Staff)->first();
    $customer = User::where('role', UserRole::Customer)->first();
    $order = createGateOrder($customer, OrderStatus::PendingPayment);

    $response = $this->actingAs($staff)->patch(route('admin.orders.mark-used', $order));

    $response->assertRedirect();
    $response->assertSessionHas('error');

    $order->refresh();
    expect($order->isUsed())->toBeFalse();
});

test('cannot mark already used order again at gate (prevents double entry)', function () {
    $staff = User::where('role', UserRole::Staff)->first();
    $customer = User::where('role', UserRole::Customer)->first();
    $initialUsedAt = Carbon::now()->subMinutes(15);
    $order = createGateOrder($customer, OrderStatus::Paid, $initialUsedAt);

    $response = $this->actingAs($staff)->patch(route('admin.orders.mark-used', $order));

    $response->assertRedirect();
    $response->assertSessionHas('error');

    $order->refresh();
    expect($order->used_at->toDateTimeString())->toBe($initialUsedAt->toDateTimeString());
});

test('quick scan finds order and redirects to show', function () {
    $staff = User::where('role', UserRole::Staff)->first();
    $customer = User::where('role', UserRole::Customer)->first();
    $order = createGateOrder($customer);

    $response = $this->actingAs($staff)->post(route('admin.orders.quick-scan'), [
        'booking_code' => $order->booking_code,
        'action' => 'show',
    ]);

    $response->assertRedirect(route('admin.orders.show', $order));
});

test('quick scan with validate action marks order used immediately', function () {
    $staff = User::where('role', UserRole::Staff)->first();
    $customer = User::where('role', UserRole::Customer)->first();
    $order = createGateOrder($customer, OrderStatus::Paid);

    $response = $this->actingAs($staff)->post(route('admin.orders.quick-scan'), [
        'booking_code' => $order->booking_code,
        'action' => 'validate',
    ]);

    $response->assertRedirect(route('admin.orders.show', $order));
    $response->assertSessionHas('success');

    $order->refresh();
    expect($order->isUsed())->toBeTrue();
});

test('admin can export school group manifest from order show', function () {
    $admin = User::where('role', UserRole::Admin)->first();
    $customer = User::where('role', UserRole::Customer)->first();
    $package = SchoolPackage::first();

    $schoolReq = SchoolRequest::create([
        'user_id' => $customer->id,
        'school_package_id' => $package->id,
        'school_name' => 'SMP Negeri 1 Bogor',
        'pic_name' => 'Pak Ahmad',
        'pic_phone' => '081234567890',
        'visit_date' => Carbon::today(),
        'participants' => [
            ['no' => 1, 'name' => 'Siswa A', 'role' => 'Siswa'],
            ['no' => 2, 'name' => 'Guru B', 'role' => 'Guru'],
        ],
        'participant_count' => 2,
        'letter_file' => 'school-letters/letter.pdf',
        'status' => SchoolRequestStatus::Approved,
    ]);

    $order = Order::create([
        'user_id' => $customer->id,
        'school_request_id' => $schoolReq->id,
        'booking_code' => 'NPR-SCH-'.now()->format('Ymd').'-123456',
        'type' => 'school',
        'visit_date' => Carbon::today(),
        'subtotal' => 2 * $package->price_per_person,
        'discount_amount' => 0,
        'total_amount' => 2 * $package->price_per_person,
        'status' => OrderStatus::Paid,
        'expires_at' => Carbon::now()->addDay(),
        'paid_at' => Carbon::now(),
    ]);

    $response = $this->actingAs($admin)->get(route('admin.orders.export-manifest', $order));

    $response->assertOk();
    $response->assertHeader('content-type', 'text/csv; charset=UTF-8');
});

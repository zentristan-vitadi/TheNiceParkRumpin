<?php

use App\Enums\OrderStatus;
use App\Enums\UserRole;
use App\Models\Order;
use App\Models\OrderItem;
use App\Models\Ticket;
use App\Models\User;
use Carbon\Carbon;
use Database\Seeders\DatabaseSeeder;

beforeEach(function () {
    $this->seed(DatabaseSeeder::class);
});

function createTestOrder(User $customer, OrderStatus|string $status = OrderStatus::PendingPayment, int $expireMinutes = 60): Order
{
    $ticket = Ticket::where('name', 'Tiket Dewasa')->first();
    $statusEnum = $status instanceof OrderStatus ? $status : OrderStatus::from($status);

    $order = Order::create([
        'user_id' => $customer->id,
        'booking_code' => 'NPR-'.now()->format('Ymd').'-'.strtoupper(bin2hex(random_bytes(3))),
        'type' => 'general',
        'visit_date' => Carbon::today()->addDays(3),
        'subtotal' => 60000,
        'discount_amount' => 0,
        'total_amount' => 60000,
        'status' => $statusEnum,
        'expires_at' => Carbon::now()->addMinutes($expireMinutes),
        'paid_at' => $statusEnum === OrderStatus::Paid ? Carbon::now() : null,
    ]);

    OrderItem::create([
        'order_id' => $order->id,
        'ticket_id' => $ticket->id,
        'item_name' => $ticket->name,
        'unit_price' => 30000,
        'quantity' => 2,
        'fast_lane_qty' => 0,
        'fast_lane_price' => 25000,
        'is_bonus' => false,
    ]);

    return $order;
}

test('customer can access checkout page and receives snap token', function () {
    $customer = User::where('role', UserRole::Customer)->first();
    $order = createTestOrder($customer);

    $response = $this->actingAs($customer)->get(route('orders.checkout', $order));

    $response->assertOk();
    $response->assertSee($order->booking_code);
    $response->assertSee('Bayar Sekarang');
    $response->assertViewHas('snapData');
});

test('past expiry order is marked as expired upon visiting checkout', function () {
    $customer = User::where('role', UserRole::Customer)->first();
    $order = createTestOrder($customer, 'menunggu_pembayaran', -10); // Expired 10 minutes ago

    $response = $this->actingAs($customer)->get(route('orders.checkout', $order));

    $response->assertOk();
    $order->refresh();
    expect($order->status)->toBe(OrderStatus::Expired);
    $response->assertSee('Batas Waktu Pembayaran Telah Berakhir');
});

test('midtrans webhook with settlement confirms order payment', function () {
    $customer = User::where('role', UserRole::Customer)->first();
    $order = createTestOrder($customer);

    $serverKey = config('midtrans.server_key');
    $grossAmount = '60000.00';
    $statusCode = '200';
    $signatureKey = hash('sha512', $order->booking_code.$statusCode.$grossAmount.$serverKey);

    $payload = [
        'order_id' => $order->booking_code,
        'status_code' => $statusCode,
        'gross_amount' => $grossAmount,
        'signature_key' => $signatureKey,
        'transaction_status' => 'settlement',
        'payment_type' => 'qris',
    ];

    $response = $this->postJson(route('midtrans.notification'), $payload);

    $response->assertOk();
    $response->assertJson(['success' => true, 'status' => 'paid']);

    $order->refresh();
    expect($order->isPaid())->toBeTrue();
    expect($order->paid_at)->not->toBeNull();
    expect($order->payments)->toHaveCount(1);
    expect($order->payments->first()->transaction_status)->toBe('settlement');
});

test('midtrans webhook with invalid signature is rejected', function () {
    $customer = User::where('role', UserRole::Customer)->first();
    $order = createTestOrder($customer);

    $payload = [
        'order_id' => $order->booking_code,
        'status_code' => '200',
        'gross_amount' => '60000.00',
        'signature_key' => 'invalid-tampered-signature-key-12345',
        'transaction_status' => 'settlement',
    ];

    $response = $this->postJson(route('midtrans.notification'), $payload);

    $response->assertStatus(400);
    $response->assertJson(['success' => false, 'status' => 'invalid_signature']);

    $order->refresh();
    expect($order->isPaid())->toBeFalse();
});

test('midtrans webhook is idempotent and does not overwrite paid order', function () {
    $customer = User::where('role', UserRole::Customer)->first();
    $order = createTestOrder($customer, OrderStatus::Paid);
    $initialPaidAt = $order->paid_at;

    $serverKey = config('midtrans.server_key');
    $grossAmount = '60000.00';
    $statusCode = '200';
    $signatureKey = hash('sha512', $order->booking_code.$statusCode.$grossAmount.$serverKey);

    $payload = [
        'order_id' => $order->booking_code,
        'status_code' => $statusCode,
        'gross_amount' => $grossAmount,
        'signature_key' => $signatureKey,
        'transaction_status' => 'settlement',
    ];

    $response = $this->postJson(route('midtrans.notification'), $payload);

    $response->assertOk();
    $response->assertJson(['success' => true, 'status' => 'already_paid']);

    $order->refresh();
    expect($order->paid_at->toDateTimeString())->toBe($initialPaidAt->toDateTimeString());
});

test('midtrans webhook with expire status marks order as expired', function () {
    $customer = User::where('role', UserRole::Customer)->first();
    $order = createTestOrder($customer);

    $serverKey = config('midtrans.server_key');
    $grossAmount = '60000.00';
    $statusCode = '202';
    $signatureKey = hash('sha512', $order->booking_code.$statusCode.$grossAmount.$serverKey);

    $payload = [
        'order_id' => $order->booking_code,
        'status_code' => $statusCode,
        'gross_amount' => $grossAmount,
        'signature_key' => $signatureKey,
        'transaction_status' => 'expire',
    ];

    $response = $this->postJson(route('midtrans.notification'), $payload);

    $response->assertOk();
    $order->refresh();
    expect($order->status)->toBe(OrderStatus::Expired);
});

test('customer can simulate sandbox payment directly', function () {
    $customer = User::where('role', UserRole::Customer)->first();
    $order = createTestOrder($customer);

    $response = $this->actingAs($customer)->post(route('orders.simulate-payment', $order));

    $response->assertRedirect(route('orders.ticket', $order));

    $order->refresh();
    expect($order->isPaid())->toBeTrue();
    expect($order->payments)->toHaveCount(1);
    expect($order->payments->first()->transaction_status)->toBe('settlement');
});

test('unpaid order cannot access e-ticket page', function () {
    $customer = User::where('role', UserRole::Customer)->first();
    $order = createTestOrder($customer, 'menunggu_pembayaran');

    $response = $this->actingAs($customer)->get(route('orders.ticket', $order));

    $response->assertRedirect(route('orders.show', $order));
    $response->assertSessionHas('error');
});

test('customer can view their e-ticket when paid and see qr and barcode', function () {
    $customer = User::where('role', UserRole::Customer)->first();
    $order = createTestOrder($customer, OrderStatus::Paid);

    $response = $this->actingAs($customer)->get(route('orders.ticket', $order));

    $response->assertOk();
    $response->assertSee($order->booking_code);
    $response->assertSee('E-Ticket Resmi Masuk');
    $response->assertSee('Pindai di Gerbang Masuk');
    $response->assertSee('Unduh PDF');
    $response->assertSee('Cetak');
});

test('other customer cannot view someone else e-ticket', function () {
    $customer1 = User::where('role', UserRole::Customer)->first();
    $customer2 = User::factory()->create(['role' => UserRole::Customer]);
    $order = createTestOrder($customer1, OrderStatus::Paid);

    $response = $this->actingAs($customer2)->get(route('orders.ticket', $order));

    $response->assertForbidden();
});

test('customer can access printable e-ticket view', function () {
    $customer = User::where('role', UserRole::Customer)->first();
    $order = createTestOrder($customer, OrderStatus::Paid);

    $response = $this->actingAs($customer)->get(route('orders.ticket.print', $order));

    $response->assertOk();
    $response->assertSee($order->booking_code);
    $response->assertSee('window.print()', false);
});

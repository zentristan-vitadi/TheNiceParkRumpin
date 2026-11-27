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

/**
 * Create a pending-payment order for testing.
 */
function createQrisTestOrder(User $customer, OrderStatus $status = OrderStatus::PendingPayment): Order
{
    $ticket = Ticket::where('name', 'Tiket Dewasa')->first();

    $order = Order::create([
        'user_id' => $customer->id,
        'booking_code' => 'NPR-'.now()->format('Ymd').'-'.strtoupper(bin2hex(random_bytes(3))),
        'type' => 'general',
        'visit_date' => Carbon::today()->addDays(2),
        'subtotal' => 60000,
        'discount_amount' => 0,
        'total_amount' => 60000,
        'status' => $status,
        'expires_at' => Carbon::now()->addHour(),
        'paid_at' => $status === OrderStatus::Paid ? Carbon::now() : null,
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

// ============================================================
//  GET /orders/{order}/status  (JSON polling endpoint)
// ============================================================

test('status endpoint returns is_paid false for pending order', function () {
    $customer = User::where('role', UserRole::Customer)->first();
    $order = createQrisTestOrder($customer);

    $response = $this->actingAs($customer)
        ->getJson(route('orders.status', $order));

    $response->assertOk()
        ->assertJsonStructure(['is_paid', 'status', 'status_label', 'redirect_url'])
        ->assertJson(['is_paid' => false, 'status' => OrderStatus::PendingPayment->value]);
});

test('status endpoint returns is_paid true and redirect_url for paid order', function () {
    $customer = User::where('role', UserRole::Customer)->first();
    $order = createQrisTestOrder($customer, OrderStatus::Paid);

    $response = $this->actingAs($customer)
        ->getJson(route('orders.status', $order));

    $response->assertOk()
        ->assertJson([
            'is_paid' => true,
            'status' => OrderStatus::Paid->value,
            'redirect_url' => route('orders.ticket', $order),
        ]);
});

// ============================================================
//  GET /orders/{order}/qris-pay  (mobile scan landing page)
// ============================================================

test('qris mobile page loads for pending order without authentication', function () {
    $customer = User::where('role', UserRole::Customer)->first();
    $order = createQrisTestOrder($customer);

    // Intentionally NOT authenticating – simulates phone camera scan
    $response = $this->get(route('orders.qris-pay', $order));

    $response->assertOk();
    $response->assertSee($order->booking_code);
    $response->assertSee('Konfirmasi Pembayaran QRIS');
    $response->assertSee('Bayar Sekarang');
});

test('qris mobile page redirects to ticket if order is already paid', function () {
    $customer = User::where('role', UserRole::Customer)->first();
    $order = createQrisTestOrder($customer, OrderStatus::Paid);

    $response = $this->get(route('orders.qris-pay', $order));

    $response->assertRedirect(route('orders.ticket', $order));
    $response->assertSessionHas('success');
});

// ============================================================
//  POST /orders/{order}/qris-pay  (complete payment via mobile / 1-click)
// ============================================================

test('posting to qris-pay confirms payment and renders success view', function () {
    $customer = User::where('role', UserRole::Customer)->first();
    $order = createQrisTestOrder($customer);

    // Simulate phone tap "Bayar Sekarang" (no auth required – public route)
    $response = $this->post(route('orders.qris-pay.submit', $order), [
        'channel' => 'qris_sandbox',
    ]);

    $response->assertOk();
    $response->assertSee('Pembayaran Berhasil');
    $response->assertSee($order->booking_code);

    $order->refresh();
    expect($order->isPaid())->toBeTrue();
    expect($order->payments)->toHaveCount(1);
    expect($order->payments->first()->transaction_status)->toBe('settlement');
});

test('posting to qris-pay with virtual account channel also confirms payment', function () {
    $customer = User::where('role', UserRole::Customer)->first();
    $order = createQrisTestOrder($customer);

    $response = $this->post(route('orders.qris-pay.submit', $order), [
        'channel' => 'bca_va',
    ]);

    $response->assertOk();

    $order->refresh();
    expect($order->isPaid())->toBeTrue();
});

test('posting to qris-pay when order is already paid redirects to ticket', function () {
    $customer = User::where('role', UserRole::Customer)->first();
    $order = createQrisTestOrder($customer, OrderStatus::Paid);

    $response = $this->post(route('orders.qris-pay.submit', $order), [
        'channel' => 'qris_sandbox',
    ]);

    $response->assertRedirect(route('orders.ticket', $order));
});

// ============================================================
//  Live polling round-trip: status changes after mobile pay
// ============================================================

test('status endpoint detects payment after qris-pay submit', function () {
    $customer = User::where('role', UserRole::Customer)->first();
    $order = createQrisTestOrder($customer);

    // Before payment
    $before = $this->actingAs($customer)
        ->getJson(route('orders.status', $order));
    $before->assertJson(['is_paid' => false]);

    // Phone scans and pays (unauthenticated)
    $this->post(route('orders.qris-pay.submit', $order), ['channel' => 'qris_sandbox']);

    // After payment – desktop polling should now see is_paid: true
    $after = $this->actingAs($customer)
        ->getJson(route('orders.status', $order));
    $after->assertJson([
        'is_paid' => true,
        'redirect_url' => route('orders.ticket', $order),
    ]);
});

// ============================================================
//  Checkout page now shows QRIS modal structure (no alert)
// ============================================================

test('checkout page contains qris modal markup instead of alert', function () {
    $customer = User::where('role', UserRole::Customer)->first();
    $order = createQrisTestOrder($customer);

    $response = $this->actingAs($customer)->get(route('orders.checkout', $order));

    $response->assertOk();
    // Modal markup is present
    $response->assertSee('payment-modal', false);
    $response->assertSee('panel-qris', false);
    $response->assertSee('panel-va', false);
    $response->assertSee('openPaymentModal', false);
    $response->assertSee('checkPaymentStatus', false);
    // The old alert() / confirm() must NOT be present
    $response->assertDontSee("confirm('Anda berada di mode sandbox", false);
    $response->assertDontSee('confirm(', false);
});

test('checkout page contains link to qris mobile pay page', function () {
    $customer = User::where('role', UserRole::Customer)->first();
    $order = createQrisTestOrder($customer);

    $response = $this->actingAs($customer)->get(route('orders.checkout', $order));

    $response->assertOk();
    $response->assertSee(route('orders.qris-pay', $order));
    $response->assertSee(route('orders.status', $order));
});

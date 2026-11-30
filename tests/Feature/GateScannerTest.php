<?php

use App\Enums\OrderStatus;
use App\Enums\UserRole;
use App\Models\GateScan;
use App\Models\Order;
use App\Models\OrderItem;
use App\Models\Ticket;
use App\Models\User;
use Carbon\Carbon;
use Database\Seeders\DatabaseSeeder;

beforeEach(function () {
    $this->seed(DatabaseSeeder::class);

    $this->staff = User::where('role', UserRole::Staff)->first();
    $this->admin = User::where('role', UserRole::Admin)->first();
    $this->customer = User::where('role', UserRole::Customer)->first();
});

/**
 * Create a bare Order (paid, today) with one OrderItem.
 */
function makeOrder(User $customer, OrderStatus $status = OrderStatus::Paid, ?Carbon $visitDate = null, ?Carbon $usedAt = null): Order
{
    $ticket = Ticket::where('name', 'Tiket Dewasa')->first();

    $order = Order::create([
        'user_id' => $customer->id,
        'booking_code' => 'NPR-'.now()->format('Ymd').'-'.strtoupper(bin2hex(random_bytes(3))),
        'type' => 'general',
        'visit_date' => $visitDate ?? Carbon::today(),
        'subtotal' => 60000,
        'discount_amount' => 0,
        'total_amount' => 60000,
        'status' => $status,
        'expires_at' => Carbon::now()->addHour(),
        'paid_at' => $status === OrderStatus::Paid ? Carbon::now() : null,
        'used_at' => $usedAt,
        'used_by' => $usedAt ? User::where('role', UserRole::Staff)->first()->id : null,
    ]);

    OrderItem::create([
        'order_id' => $order->id,
        'ticket_id' => $ticket->id,
        'item_name' => $ticket->name,
        'unit_price' => 30000,
        'quantity' => 2,
        'fast_lane_qty' => 0,
        'fast_lane_price' => 0,
        'is_bonus' => false,
    ]);

    return $order;
}

// ─── Access Control ────────────────────────────────────────────────────────

test('guest is redirected from gate index', function () {
    $this->get(route('admin.gate.index'))->assertRedirect(route('login'));
});

test('customer cannot access gate scanner', function () {
    $this->actingAs($this->customer)->get(route('admin.gate.index'))->assertForbidden();
});

test('staff and admin can open gate scanner page', function () {
    $this->actingAs($this->staff)->get(route('admin.gate.index'))->assertOk();
    $this->actingAs($this->admin)->get(route('admin.gate.index'))->assertOk();
});

// ─── /gate/check ───────────────────────────────────────────────────────────

test('check returns tidak_ditemukan for unknown code', function () {
    $response = $this->actingAs($this->staff)
        ->postJson(route('admin.gate.check'), ['code' => 'NPR-UNKNOWN-XXXX']);

    $response->assertOk()
        ->assertJson(['valid' => false, 'code' => 'tidak_ditemukan']);

    // Scan is recorded
    expect(GateScan::where('code', 'NPR-UNKNOWN-XXXX')->exists())->toBeTrue();
});

test('check returns belum_lunas for unpaid order', function () {
    $order = makeOrder($this->customer, OrderStatus::PendingPayment);

    $response = $this->actingAs($this->staff)
        ->postJson(route('admin.gate.check'), ['code' => $order->booking_code]);

    $response->assertOk()
        ->assertJson(['valid' => false, 'code' => 'belum_lunas']);
});

test('check returns belum_waktunya for future visit date', function () {
    $order = makeOrder($this->customer, OrderStatus::Paid, Carbon::tomorrow());

    $response = $this->actingAs($this->staff)
        ->postJson(route('admin.gate.check'), ['code' => $order->booking_code]);

    $response->assertOk()
        ->assertJson(['valid' => false, 'code' => 'belum_waktunya']);
});

test('check returns kedaluwarsa for past visit date', function () {
    $order = makeOrder($this->customer, OrderStatus::Paid, Carbon::yesterday());

    $response = $this->actingAs($this->staff)
        ->postJson(route('admin.gate.check'), ['code' => $order->booking_code]);

    $response->assertOk()
        ->assertJson(['valid' => false, 'code' => 'kedaluwarsa']);
});

test('check returns valid for paid order with today visit date', function () {
    $order = makeOrder($this->customer);

    $response = $this->actingAs($this->staff)
        ->postJson(route('admin.gate.check'), ['code' => $order->booking_code]);

    $response->assertOk()
        ->assertJson(['valid' => true, 'code' => 'valid'])
        ->assertJsonPath('order.booking_code', $order->booking_code);
});

test('check returns sudah_digunakan for already used order', function () {
    $order = makeOrder($this->customer, OrderStatus::Paid, Carbon::today(), Carbon::now()->subMinutes(10));

    $response = $this->actingAs($this->staff)
        ->postJson(route('admin.gate.check'), ['code' => $order->booking_code]);

    $response->assertOk()
        ->assertJson(['valid' => false, 'code' => 'sudah_digunakan']);
});

test('check is case-insensitive for booking code', function () {
    $order = makeOrder($this->customer);

    $lower = strtolower($order->booking_code);

    $this->actingAs($this->staff)
        ->postJson(route('admin.gate.check'), ['code' => $lower])
        ->assertJson(['valid' => true, 'code' => 'valid']);
});

// ─── /gate/confirm ─────────────────────────────────────────────────────────

test('confirm marks valid order as used and returns masuk', function () {
    $order = makeOrder($this->customer);

    $response = $this->actingAs($this->staff)
        ->postJson(route('admin.gate.confirm'), ['code' => $order->booking_code]);

    $response->assertOk()
        ->assertJson(['valid' => true, 'code' => 'masuk']);

    $order->refresh();
    expect($order->used_at)->not->toBeNull();
    expect($order->used_by)->toBe($this->staff->id);
});

test('confirm records a masuk gate scan', function () {
    $order = makeOrder($this->customer);

    $this->actingAs($this->staff)
        ->postJson(route('admin.gate.confirm'), ['code' => $order->booking_code]);

    expect(GateScan::where('order_id', $order->id)->where('result', 'masuk')->exists())->toBeTrue();
});

test('confirm returns sudah_digunakan on race condition (double confirm)', function () {
    $order = makeOrder($this->customer);

    // First confirm succeeds
    $this->actingAs($this->staff)
        ->postJson(route('admin.gate.confirm'), ['code' => $order->booking_code])
        ->assertJson(['valid' => true, 'code' => 'masuk']);

    // Second confirm on same ticket should fail
    $this->actingAs($this->staff)
        ->postJson(route('admin.gate.confirm'), ['code' => $order->booking_code])
        ->assertJson(['valid' => false, 'code' => 'sudah_digunakan']);
});

test('confirm requires valid code field', function () {
    $this->actingAs($this->staff)
        ->postJson(route('admin.gate.confirm'), [])
        ->assertUnprocessable();
});

// ─── /gate/entries ─────────────────────────────────────────────────────────

test('entries page shows today used orders', function () {
    $order = makeOrder($this->customer, OrderStatus::Paid, Carbon::today(), Carbon::now());

    $this->actingAs($this->staff)
        ->get(route('admin.gate.entries'))
        ->assertOk()
        ->assertSee($order->booking_code);
});

test('entries page filters by date', function () {
    $today = makeOrder($this->customer, OrderStatus::Paid, Carbon::today(), Carbon::now());
    $yesterday = makeOrder($this->customer, OrderStatus::Paid, Carbon::yesterday(), Carbon::yesterday());

    $response = $this->actingAs($this->staff)
        ->get(route('admin.gate.entries', ['date' => Carbon::yesterday()->toDateString()]));

    $response->assertOk()
        ->assertSee($yesterday->booking_code)
        ->assertDontSee($today->booking_code);
});

// ─── /gate/entries/{order}/cancel ──────────────────────────────────────────

test('admin can cancel a gate entry', function () {
    $order = makeOrder($this->customer, OrderStatus::Paid, Carbon::today(), Carbon::now());

    $this->actingAs($this->admin)
        ->post(route('admin.gate.entries.cancel', $order), ['note' => 'Tiket duplikat ditemukan'])
        ->assertRedirect();

    $order->refresh();
    expect($order->used_at)->toBeNull();
    expect($order->used_by)->toBeNull();

    expect(GateScan::where('order_id', $order->id)->where('result', 'dibatalkan_masuk')->exists())->toBeTrue();
});

test('staff cannot cancel a gate entry', function () {
    $order = makeOrder($this->customer, OrderStatus::Paid, Carbon::today(), Carbon::now());

    $this->actingAs($this->staff)
        ->post(route('admin.gate.entries.cancel', $order), ['note' => 'Mencoba batalkan'])
        ->assertForbidden();

    $order->refresh();
    expect($order->used_at)->not->toBeNull();
});

test('cancel requires a note with at least 5 characters', function () {
    $order = makeOrder($this->customer, OrderStatus::Paid, Carbon::today(), Carbon::now());

    $this->actingAs($this->admin)
        ->post(route('admin.gate.entries.cancel', $order), ['note' => 'ya'])
        ->assertSessionHasErrors('note');
});

test('cancel fails if order is not marked as used', function () {
    $order = makeOrder($this->customer); // not used

    $this->actingAs($this->admin)
        ->post(route('admin.gate.entries.cancel', $order), ['note' => 'Batalkan masuk'])
        ->assertRedirect()
        ->assertSessionHas('error');
});

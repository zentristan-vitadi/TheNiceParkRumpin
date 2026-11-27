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

function createPaidReportOrder(
    User $customer,
    Carbon $paidAt,
    float $subtotal = 60000,
    float $discount = 0,
    float $totalAmount = 60000,
    int $regularQty = 2,
    int $bonusQty = 0,
    int $fastLaneQty = 0
): Order {
    $ticket = Ticket::where('name', 'Tiket Dewasa')->first();

    $order = Order::create([
        'user_id' => $customer->id,
        'booking_code' => 'NPR-REP-'.$paidAt->format('Ymd').'-'.strtoupper(bin2hex(random_bytes(3))),
        'type' => 'general',
        'visit_date' => $paidAt->copy()->addDays(2),
        'subtotal' => $subtotal,
        'discount_amount' => $discount,
        'total_amount' => $totalAmount,
        'status' => OrderStatus::Paid,
        'expires_at' => $paidAt->copy()->addHour(),
        'paid_at' => $paidAt,
    ]);

    // Paid item
    OrderItem::create([
        'order_id' => $order->id,
        'ticket_id' => $ticket->id,
        'item_name' => $ticket->name,
        'unit_price' => 30000,
        'quantity' => $regularQty,
        'fast_lane_qty' => $fastLaneQty,
        'fast_lane_price' => 25000,
        'is_bonus' => false,
    ]);

    // Bonus item if any
    if ($bonusQty > 0) {
        OrderItem::create([
            'order_id' => $order->id,
            'ticket_id' => $ticket->id,
            'item_name' => $ticket->name,
            'unit_price' => 0,
            'quantity' => $bonusQty,
            'fast_lane_qty' => 0,
            'fast_lane_price' => 0,
            'is_bonus' => true,
        ]);
    }

    return $order;
}

test('admin can access monthly financial report and sees accurate revenue', function () {
    $admin = User::where('role', UserRole::Admin)->first();
    $customer = User::where('role', UserRole::Customer)->first();

    $targetDate = Carbon::create(2026, 11, 15, 10, 0, 0);

    // Order 1 in Nov 2026: Rp 60.000 (2 tickets, 1 fast lane)
    createPaidReportOrder($customer, $targetDate, 85000, 0, 85000, 2, 0, 1);

    // Order 2 in Nov 2026: Rp 60.000 with 1 bonus ticket (Buy 2 Get 1)
    createPaidReportOrder($customer, $targetDate->copy()->addDays(1), 60000, 0, 60000, 2, 1, 0);

    // Order 3 in Oct 2026 (Different month, should NOT be counted in Nov)
    createPaidReportOrder($customer, Carbon::create(2026, 10, 20, 10, 0, 0), 100000, 0, 100000, 3, 0, 0);

    // Unpaid Order in Nov 2026 (should NOT be counted)
    $unpaidOrder = Order::create([
        'user_id' => $customer->id,
        'booking_code' => 'NPR-UNPAID-123',
        'type' => 'general',
        'visit_date' => $targetDate,
        'subtotal' => 50000,
        'discount_amount' => 0,
        'total_amount' => 50000,
        'status' => OrderStatus::PendingPayment,
        'expires_at' => $targetDate->copy()->addHour(),
        'paid_at' => null,
    ]);

    $response = $this->actingAs($admin)->get(route('admin.reports.index', ['month' => 11, 'year' => 2026]));

    $response->assertOk();
    $response->assertSee('Laporan Keuangan Bulanan');
    // Total Revenue in Nov: 85,000 + 60,000 = 145,000
    $response->assertSee('145.000');
    // Total Tickets: 4 paid + 1 bonus
    $response->assertSee('4');
    $response->assertSee('1 Tiket Gratis');
});

test('staff and customer cannot access financial reports', function () {
    $staff = User::where('role', UserRole::Staff)->first();
    $customer = User::where('role', UserRole::Customer)->first();

    $this->actingAs($staff)->get(route('admin.reports.index'))->assertForbidden();
    $this->actingAs($staff)->get(route('admin.reports.export'))->assertForbidden();

    $this->actingAs($customer)->get(route('admin.reports.index'))->assertForbidden();
    $this->actingAs($customer)->get(route('admin.reports.export'))->assertForbidden();
});

test('admin can export monthly financial report as csv', function () {
    $admin = User::where('role', UserRole::Admin)->first();
    $customer = User::where('role', UserRole::Customer)->first();

    $targetDate = Carbon::create(2026, 11, 10, 14, 0, 0);
    $order = createPaidReportOrder($customer, $targetDate, 60000, 0, 60000, 2, 0, 0);

    $response = $this->actingAs($admin)->get(route('admin.reports.export', ['month' => 11, 'year' => 2026]));

    $response->assertOk();
    $response->assertHeader('content-type', 'text/csv; charset=UTF-8');
    $response->assertHeader('content-disposition', 'attachment; filename="laporan-keuangan-theniceparkrumpin-2026-11.csv"');

    // Assert CSV contains order booking code and summary header
    $csvContent = $response->getContent();
    expect($csvContent)->toContain('LAPORAN KEUANGAN BULANAN - THE NICE PARK RUMPIN');
    expect($csvContent)->toContain($order->booking_code);
    expect($csvContent)->toContain('Rp 60.000');
});

test('admin and staff can view operational dashboard', function () {
    $admin = User::where('role', UserRole::Admin)->first();
    $staff = User::where('role', UserRole::Staff)->first();

    // Admin view
    $adminResponse = $this->actingAs($admin)->get(route('admin.dashboard'));
    $adminResponse->assertOk();
    $adminResponse->assertSee('Pendapatan Bulan Ini');

    // Staff view
    $staffResponse = $this->actingAs($staff)->get(route('admin.dashboard'));
    $staffResponse->assertOk();
    $staffResponse->assertSee('Check-in Hari Ini');
});

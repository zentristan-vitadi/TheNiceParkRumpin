<?php

use App\Enums\OrderStatus;
use App\Models\Order;
use App\Models\Ticket;
use App\Models\User;
use Carbon\Carbon;
use Database\Seeders\DatabaseSeeder;

beforeEach(function () {
    $this->seed(DatabaseSeeder::class);
});

test('guests are redirected to login when trying to order tickets', function () {
    $response = $this->get(route('orders.create'));
    $response->assertRedirect('/login');

    $responsePost = $this->post(route('orders.store'), [
        'visit_date' => Carbon::tomorrow()->toDateString(),
        'tickets' => [1 => ['quantity' => 1]],
    ]);
    $responsePost->assertRedirect('/login');
});

test('ticket prices reflect adult 30000 and child 20000 in ordering page', function () {
    $customer = User::factory()->customer()->create();

    $adultTicket = Ticket::where('name', 'Tiket Dewasa')->first();
    $childTicket = Ticket::where('name', 'Tiket Anak')->first();

    expect($adultTicket)->not->toBeNull();
    expect((int) $adultTicket->price)->toBe(30000);

    expect($childTicket)->not->toBeNull();
    expect((int) $childTicket->price)->toBe(20000);

    $response = $this->actingAs($customer)->get(route('orders.create'));
    $response->assertStatus(200);
    $response->assertSee('Tiket Dewasa');
    $response->assertSee('Tiket Anak');
    $response->assertSee('30.000');
    $response->assertSee('20.000');
});

test('fast lane quantity cannot exceed ticket quantity', function () {
    $customer = User::factory()->customer()->create();
    $adultTicket = Ticket::where('name', 'Tiket Dewasa')->first();

    $response = $this->actingAs($customer)->post(route('orders.store'), [
        'visit_date' => Carbon::tomorrow()->toDateString(),
        'tickets' => [
            $adultTicket->id => [
                'quantity' => 2,
                'fast_lane_qty' => 3, // invalid: 3 > 2
            ],
        ],
    ]);

    $response->assertSessionHasErrors("tickets.{$adultTicket->id}.fast_lane_qty");
});

test('total tickets cannot exceed 20 per order', function () {
    $customer = User::factory()->customer()->create();
    $adultTicket = Ticket::where('name', 'Tiket Dewasa')->first();

    $response = $this->actingAs($customer)->post(route('orders.store'), [
        'visit_date' => Carbon::tomorrow()->toDateString(),
        'tickets' => [
            $adultTicket->id => [
                'quantity' => 21, // invalid: > 20
                'fast_lane_qty' => 0,
            ],
        ],
    ]);

    $response->assertSessionHasErrors('tickets');
});

test('visit date must be between today and 90 days ahead', function () {
    $customer = User::factory()->customer()->create();
    $adultTicket = Ticket::where('name', 'Tiket Dewasa')->first();

    // Past date
    $responsePast = $this->actingAs($customer)->post(route('orders.store'), [
        'visit_date' => Carbon::yesterday()->toDateString(),
        'tickets' => [
            $adultTicket->id => ['quantity' => 1, 'fast_lane_qty' => 0],
        ],
    ]);
    $responsePast->assertSessionHasErrors('visit_date');

    // Over 90 days
    $responseFar = $this->actingAs($customer)->post(route('orders.store'), [
        'visit_date' => Carbon::today()->addDays(95)->toDateString(),
        'tickets' => [
            $adultTicket->id => ['quantity' => 1, 'fast_lane_qty' => 0],
        ],
    ]);
    $responseFar->assertSessionHasErrors('visit_date');
});

test('order calculation accurately computes tickets, fast lane, and server prices', function () {
    $customer = User::factory()->customer()->create();
    $adultTicket = Ticket::where('name', 'Tiket Dewasa')->first(); // 30000
    $childTicket = Ticket::where('name', 'Tiket Anak')->first();   // 20000

    $response = $this->actingAs($customer)->post(route('orders.store'), [
        'visit_date' => Carbon::tomorrow()->toDateString(),
        'tickets' => [
            $adultTicket->id => ['quantity' => 2, 'fast_lane_qty' => 1], // 2x30000 + 1x25000 = 85000
            $childTicket->id => ['quantity' => 1, 'fast_lane_qty' => 0], // 1x20000 = 20000
        ],
    ]);

    $order = Order::where('user_id', $customer->id)->latest()->first();
    expect($order)->not->toBeNull();
    $response->assertRedirect(route('orders.checkout', $order));

    // Expected subtotal: 85.000 + 20.000 = 105.000
    // 3 tickets bought qualifies for 10% promo: 10% of (2*30000 + 1*20000 = 80.000) = 8.000
    // Total = 105.000 - 8.000 = 97.000
    expect((int) $order->subtotal)->toBe(105000);
    expect((int) $order->discount_amount)->toBe(8000);
    expect((int) $order->total_amount)->toBe(97000);
    expect($order->status)->toBe(OrderStatus::PendingPayment);
    expect($order->booking_code)->toStartWith('NPR-');
    expect($order->items)->toHaveCount(2);
});

test('customers cannot view or checkout orders belonging to other customers', function () {
    $customerA = User::factory()->customer()->create();
    $customerB = User::factory()->customer()->create();

    $orderA = Order::create([
        'user_id' => $customerA->id,
        'booking_code' => 'NPR-TEST-123456',
        'type' => 'general',
        'visit_date' => Carbon::tomorrow()->toDateString(),
        'subtotal' => 60000,
        'discount_amount' => 0,
        'total_amount' => 60000,
        'status' => OrderStatus::PendingPayment,
        'expires_at' => Carbon::now()->addHour(),
    ]);

    $response = $this->actingAs($customerB)->get(route('orders.checkout', $orderA));
    $response->assertStatus(403);

    $responseShow = $this->actingAs($customerB)->get(route('orders.show', $orderA));
    $responseShow->assertStatus(403);
});

test('staff and admin can access school requests review', function () {
    $staff = User::factory()->staff()->create();
    $admin = User::factory()->admin()->create();

    $responseStaff = $this->actingAs($staff)->get(route('admin.school-requests.index'));
    $responseStaff->assertStatus(200);

    $responseAdmin = $this->actingAs($admin)->get(route('admin.school-requests.index'));
    $responseAdmin->assertStatus(200);
});

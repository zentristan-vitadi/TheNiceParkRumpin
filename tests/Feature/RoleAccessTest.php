<?php

use App\Models\User;

test('guests are redirected to login when accessing admin', function () {
    $response = $this->get('/admin');

    $response->assertRedirect('/login');
});

test('customers receive 403 forbidden when accessing admin', function () {
    $customer = User::factory()->customer()->create();

    $response = $this->actingAs($customer)->get('/admin');

    $response->assertStatus(403);
});

test('staff can access admin dashboard but cannot access admin only routes', function () {
    $staff = User::factory()->staff()->create();

    $response = $this->actingAs($staff)->get('/admin');
    $response->assertStatus(200);

    // Staff accessing admin-only routes like user management or school packages
    $responseAdminOnly = $this->actingAs($staff)->get('/admin/users');
    $responseAdminOnly->assertStatus(403);

    $responsePackages = $this->actingAs($staff)->get('/admin/school-packages');
    $responsePackages->assertStatus(403);
});

test('admins can access admin dashboard and admin only routes', function () {
    $admin = User::factory()->admin()->create();

    $response = $this->actingAs($admin)->get('/admin');
    $response->assertStatus(200);

    $responseUsers = $this->actingAs($admin)->get('/admin/users');
    $responseUsers->assertStatus(200);
});

test('deactivated users are denied access and logged out by role middleware', function () {
    $inactiveStaff = User::factory()->staff()->inactive()->create();

    $response = $this->actingAs($inactiveStaff)->get('/admin');

    $this->assertGuest();
    $response->assertRedirect('/login');
    $response->assertSessionHasErrors('email');
});

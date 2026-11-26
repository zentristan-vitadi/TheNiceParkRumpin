<?php

use App\Enums\UserRole;
use App\Models\User;

test('registration screen can be rendered', function () {
    $response = $this->get('/register');

    $response->assertStatus(200);
});

test('new users can register as customer with phone', function () {
    $response = $this->post('/register', [
        'name' => 'Budi Baru',
        'email' => 'budibaru@example.com',
        'phone' => '081299998888',
        'password' => 'password',
        'password_confirmation' => 'password',
        'role' => 'admin', // Attempted role manipulation
    ]);

    $this->assertAuthenticated();
    $response->assertRedirect('/');

    $user = User::where('email', 'budibaru@example.com')->first();
    expect($user)->not->toBeNull();
    expect($user->phone)->toBe('081299998888');
    expect($user->role)->toBe(UserRole::Customer); // Role manipulation must be ignored
});

<?php

use App\Models\User;
use Illuminate\Foundation\Testing\RefreshDatabase;

uses(RefreshDatabase::class);

it('stores the selected role during registration', function () {
    $response = $this->post('/register', [
        'name' => 'Jane Doe',
        'email' => 'jane@example.com',
        'password' => 'password123',
        'password_confirmation' => 'password123',
        'role' => 'admin',
    ]);

    $response->assertRedirect('/home');

    $this->assertDatabaseHas('users', [
        'email' => 'jane@example.com',
        'role' => 'admin',
    ]);

    $user = User::where('email', 'jane@example.com')->first();
    expect($user->role)->toBe('admin');
});

<?php

use App\Models\User;
use Illuminate\Foundation\Testing\RefreshDatabase;

uses(RefreshDatabase::class);

it('shows the logout link for authenticated users on the landing page', function () {
    $user = User::factory()->create(['name' => 'Jane Doe']);

    $this->actingAs($user);

    $response = $this->get('/');

    $response->assertOk()
        ->assertSeeText('Logout')
        ->assertSeeText('Jane Doe');
});

<?php

use App\Models\User;
use Illuminate\Foundation\Testing\RefreshDatabase;

uses(RefreshDatabase::class);

it('shows the user tickets page with the user when email is provided and exists', function () {
    $user = User::factory()->create([
        'email_address' => 'test@example.com',
    ]);

    $response = $this->get('/user/test@example.com/tickets');

    $response->assertOk();
    $response->assertViewIs('tickets.user');
    $response->assertViewHas('user', function ($viewUser) use ($user) {
        return $viewUser->id === $user->id;
    });
});

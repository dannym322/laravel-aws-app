<?php

use Illuminate\Foundation\Testing\RefreshDatabase;

uses(RefreshDatabase::class);

it('loads the ticket search view', function () {
    $response = $this->get(route('user_ticket_search'));

    $response->assertOk()
        ->assertViewIs('tickets.user_ticket_search');
});

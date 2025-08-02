<?php

use Illuminate\Foundation\Testing\RefreshDatabase;

uses(RefreshDatabase::class);

it('loads the closed tickets view', function () {
    $response = $this->get(route('closed.tickets.page'));

    $response->assertOk()
        ->assertViewIs('tickets.closed');
});

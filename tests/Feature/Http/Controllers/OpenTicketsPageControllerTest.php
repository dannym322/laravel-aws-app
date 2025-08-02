<?php

use Illuminate\Foundation\Testing\RefreshDatabase;

uses(RefreshDatabase::class);

it('loads the open tickets view', function () {
    $response = $this->get(route('open.tickets.page'));

    $response->assertOk()
        ->assertViewIs('tickets.open');
});

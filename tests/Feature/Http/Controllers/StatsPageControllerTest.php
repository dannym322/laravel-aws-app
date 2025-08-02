<?php

use Illuminate\Foundation\Testing\RefreshDatabase;

uses(RefreshDatabase::class);

it('loads the stats view', function () {
    $response = $this->get(route('stats'));

    $response->assertOk()
        ->assertViewIs('tickets.stats');
});

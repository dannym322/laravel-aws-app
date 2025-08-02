<?php

use App\Models\Ticket;
use Illuminate\Foundation\Testing\RefreshDatabase;

uses(RefreshDatabase::class);

it('renders the ticket list page', function () {
    $response = $this->get(route('ticket_list'));

    $response->assertOk()
        ->assertViewIs('tickets.ticket_list');
});

it('returns a JSON list of tickets ordered by created_at descending', function () {

    $tickets = Ticket::factory()->count(3)->sequence(
        ['created_at' => now()->subDays(2)],
        ['created_at' => now()->subDay()],
        ['created_at' => now()]
    )->create();

    $response = $this->getJson(route('api.all_tickets'));

    $response->assertOk()
        ->assertJsonStructure([
            '*' => ['id', 'subject', 'content', 'user_id', 'status', 'deleted_at', 'created_at', 'updated_at'], // Adjust fields based on your Ticket model
        ]);

    $responseData = $response->json();

    expect($responseData[0]['id'])->toBe($tickets[2]->id)
        ->and($responseData[1]['id'])->toBe($tickets[1]->id)
        ->and($responseData[2]['id'])->toBe($tickets[0]->id);
});

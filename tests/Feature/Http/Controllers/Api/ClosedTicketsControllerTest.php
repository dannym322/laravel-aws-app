<?php

use App\Models\Ticket;
use App\Models\User;
use Illuminate\Foundation\Testing\RefreshDatabase;

uses(RefreshDatabase::class);

beforeEach(function () {
    $this->users = User::factory()->count(3)->create([
        'email_address' => fn () => fake()->unique()->email(),
    ]);

    $this->closedTickets = collect();
    foreach ($this->users as $user) {
        $tickets = Ticket::factory()->count(2)->create([
            'user_id' => $user->id,
            'status' => true,
            'created_at' => now()->subDays(rand(1, 10)),
        ]);
        $this->closedTickets = $this->closedTickets->merge($tickets);
    }

    Ticket::factory()->count(3)->create([
        'user_id' => $this->users->first()->id,
        'status' => false,
    ]);
});

it('returns only closed tickets with pagination', function () {
    $response = $this->getJson('/api/tickets/closed');

    $response->assertStatus(200)
        ->assertJsonStructure([
            'data' => [
                '*' => [
                    'id',
                    'subject',
                    'content',
                    'created_by_name',
                    'created_by_email',
                    'status',
                ],
            ],
            'links',
            'meta' => [
                'current_page',
                'per_page',
                'total',
            ],
        ]);

    expect($response->json('meta.total'))->toBe(6)
        ->and($response->json('meta.per_page'))->toBe(10);

    foreach ($response->json('data') as $ticket) {
        expect($ticket['status'])->toBe('Closed');
    }
});

it('returns empty results when filtering by non-existent user_id', function () {
    $response = $this->getJson('/api/tickets/closed?user_id=99999');

    $response->assertStatus(200);
    expect($response->json('meta.total'))->toBe(0)
        ->and($response->json('data'))->toBe([]);
});

it('returns empty results when filtering by non-existent email', function () {
    $response = $this->getJson('/api/tickets/closed?email_address=nonexistent@example.com');

    $response->assertStatus(200);
    expect($response->json('meta.total'))->toBe(0)
        ->and($response->json('data'))->toBe([]);
});

it('sorts tickets by id in ascending order', function () {
    $response = $this->getJson('/api/tickets/closed?sort_by=id&sort_order=asc');

    $response->assertStatus(200);

    $tickets = $response->json('data');
    $ids = array_column($tickets, 'id');

    expect($ids)->toBe(collect($ids)->sort()->values()->toArray());
});

it('sorts tickets by id in descending order', function () {
    $response = $this->getJson('/api/tickets/closed?sort_by=id&sort_order=desc');

    $response->assertStatus(200);

    $tickets = $response->json('data');
    $ids = array_column($tickets, 'id');

    expect($ids)->toBe(collect($ids)->sortDesc()->values()->toArray());
});

it('defaults to ascending order when sort_order is not specified', function () {
    $response = $this->getJson('/api/tickets/closed?sort_by=id');

    $response->assertStatus(200);

    $tickets = $response->json('data');
    $ids = array_column($tickets, 'id');

    expect($ids)->toBe(collect($ids)->sort()->values()->toArray());
});

it('paginates results correctly', function () {
    Ticket::factory()->count(15)->create([
        'user_id' => $this->users->first()->id,
        'status' => true,
    ]);

    $response = $this->getJson('/api/tickets/closed');

    $response->assertStatus(200);

    expect(count($response->json('data')))->toBe(10)
        ->and($response->json('meta.per_page'))->toBe(10)
        ->and($response->json('meta.current_page'))->toBe(1)
        ->and($response->json('meta.total'))->toBe(21);

    $response = $this->getJson('/api/tickets/closed?page=2');
    $response->assertStatus(200);
    expect(count($response->json('data')))->toBe(10)
        ->and($response->json('meta.current_page'))->toBe(2);

    $response = $this->getJson('/api/tickets/closed?page=3');
    $response->assertStatus(200);
    expect(count($response->json('data')))->toBe(1)
        ->and($response->json('meta.current_page'))->toBe(3);
});

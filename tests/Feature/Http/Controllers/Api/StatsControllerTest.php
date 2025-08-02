<?php

use App\Models\Ticket;
use App\Models\User;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Illuminate\Support\Carbon;

uses(RefreshDatabase::class);

it('returns the correct statistics structure and values', function () {
    $user1 = User::factory()->create(['name' => 'User One', 'email_address' => 'one@example.com']);
    $user2 = User::factory()->create(['name' => 'User Two', 'email_address' => 'two@example.com']);

    Ticket::factory()->count(3)->for($user1)->create();

    Ticket::factory()->for($user2)->create(['status' => false]);
    Ticket::factory()->for($user2)->create(['status' => true]);
    Ticket::factory()->create()->delete();

    $latestTicket = Ticket::latest()->first();
    $latestTicket->updated_at = Carbon::now()->addMinutes(5);
    $latestTicket->save();

    $response = $this->getJson('/api/stats');

    $response->assertOk()
        ->assertJsonStructure([
            'total_tickets',
            'total_open',
            'most_tickets' => [
                'name',
                'email_address',
                'ticket_count',
            ],
            'last_ticket_updated' => [
                'id',
                'last_updated',
            ],
        ]);

    $responseData = $response->json();

    expect($responseData['total_tickets'])->toBe(Ticket::withTrashed()->count())
        ->and($responseData['total_open'])->toBe(Ticket::where('status', false)->count())
        ->and($responseData['most_tickets']['name'])->toBe($user1->name)
        ->and($responseData['most_tickets']['email_address'])->toBe($user1->email_address)
        ->and($responseData['most_tickets']['ticket_count'])->toBe(3)
        ->and((int) $responseData['last_ticket_updated']['id'])->toBe($latestTicket->id)
        ->and($responseData['last_ticket_updated']['last_updated'])->toBe($latestTicket->updated_at->format('Y-m-d H:i:s'));
});

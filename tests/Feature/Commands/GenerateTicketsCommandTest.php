<?php

use App\Models\Ticket;
use App\Models\User;
use Illuminate\Console\Command;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Illuminate\Support\Facades\Log;
use TiMacDonald\Log\LogEntry;
use TiMacDonald\Log\LogFake;

uses(RefreshDatabase::class);

beforeEach(function () {
    User::query()->delete();
    Ticket::query()->delete();
    LogFake::bind();
});

it('generates a single ticket by default', function () {

    $this->artisan('tickets:generate')
        ->assertExitCode(Command::SUCCESS);

    expect(User::count())->toBe(1)
        ->and(Ticket::count())->toBe(1);

    $user = User::first();
    $ticket = Ticket::first();

    expect($ticket->user_id)->toBe($user->id);

    Log::assertLogged(fn (LogEntry $log) => $log->level === 'info'
        && $log->message === 'Starting command to generate Tickets'
    );

    Log::assertLogged(fn (LogEntry $log) => $log->level === 'info'
        && $log->message === 'Ticket generation complete'
    );

});

it('generates multiple tickets when count option is provided', function () {
    $count = 5;

    $this->artisan('tickets:generate', ['--count' => $count])
        ->assertExitCode(Command::SUCCESS);

    Log::assertLogged(fn (LogEntry $log) => $log->level === 'info'
        && $log->message === 'Starting command to generate Tickets'
    );

    Log::assertLogged(fn (LogEntry $log) => $log->level === 'info'
        && $log->message === 'Ticket generation complete'
    );

    expect(User::count())->toBe(1)
        ->and(Ticket::count())->toBe($count);

    $user = User::first();
    $tickets = Ticket::all();

    $tickets->each(function ($ticket) use ($user) {
        expect($ticket->user_id)->toBe($user->id);
    });

});

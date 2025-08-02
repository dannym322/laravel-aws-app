<?php

use App\Models\Ticket;
use Illuminate\Console\Command;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Illuminate\Support\Facades\Log;
use TiMacDonald\Log\LogEntry;
use TiMacDonald\Log\LogFake;

uses(RefreshDatabase::class);

beforeEach(function () {
    LogFake::bind();
});

it('processes unprocessed tickets and logs correctly', function () {
    $tickets = Ticket::factory()->count(3)->create(['status' => false]);
    Ticket::factory()->create(['status' => true]);

    $this->artisan('tickets:process')->assertExitCode(Command::SUCCESS);

    foreach ($tickets as $ticket) {
        Log::assertLogged(fn (LogEntry $log) => $log->level === 'info'
            && $log->message === 'Ticket '.$ticket->id.' marked as processed'
        );

    }

    Log::assertLogged(fn (LogEntry $log) => $log->level === 'info'
        && $log->message === 'Starting command to process Ticket statuses'
    );

    Log::assertLogged(fn (LogEntry $log) => $log->level === 'info'
        && $log->message === 'Ticket processing complete'
    );

    expect(Ticket::where('status', false)->count())->toBe(0)
        ->and(Ticket::where('status', true)->count())->toBe(4);
});

it('handles no unprocessed tickets gracefully', function () {
    Ticket::factory()->count(2)->create(['status' => true]);

    $this->artisan('tickets:process')->assertExitCode(Command::SUCCESS);

    Log::assertLogged(fn (LogEntry $log) => $log->level === 'info'
        && $log->message === 'Starting command to process Ticket statuses'
    );

    Log::assertLogged(fn (LogEntry $log) => $log->level === 'info'
        && $log->message === 'Ticket processing complete'
    );
});

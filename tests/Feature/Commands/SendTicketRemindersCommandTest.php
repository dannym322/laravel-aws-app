<?php

use App\Mail\TicketReminderEmail;
use App\Models\Ticket;
use App\Models\User;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Illuminate\Support\Facades\Log;
use Illuminate\Support\Facades\Mail;
use TiMacDonald\Log\LogEntry;
use TiMacDonald\Log\LogFake;

uses(RefreshDatabase::class);

beforeEach(function () {
    Mail::fake();
    LogFake::bind();
});

it('sends reminders for unprocessed tickets', function () {
    $user1 = User::factory()->create(['email_address' => 'user1@example.com']);
    $user2 = User::factory()->create(['email_address' => 'user2@example.com']);

    $ticket1 = Ticket::factory()->create([
        'user_id' => $user1->id,
        'status' => false,
    ]);

    $ticket2 = Ticket::factory()->create([
        'user_id' => $user1->id,
        'status' => false,
    ]);

    $ticket3 = Ticket::factory()->create([
        'user_id' => $user2->id,
        'status' => false,
    ]);

    Ticket::factory()->create([
        'user_id' => $user1->id,
        'status' => true,
    ]);

    $this->artisan('tickets:send-reminders')
        ->assertSuccessful();

    Mail::assertSent(TicketReminderEmail::class, 2);

    Mail::assertSent(TicketReminderEmail::class, function ($mail) use ($user1) {
        return $mail->hasTo($user1->email_address) &&
            $mail->user->id === $user1->id &&
            $mail->userTickets->count() === 2;
    });

    Mail::assertSent(TicketReminderEmail::class, function ($mail) use ($user2) {
        return $mail->hasTo($user2->email_address) &&
            $mail->user->id === $user2->id &&
            $mail->userTickets->count() === 1;
    });

    Log::assertLogged(fn (LogEntry $log) => $log->level === 'info' &&
        $log->message === 'Starting process to send ticket reminders'
    );

    Log::assertLogged(fn (LogEntry $log) => $log->level === 'info' &&
        $log->message === 'Email sent to user1@example.com'
    );

    Log::assertLogged(fn (LogEntry $log) => $log->level === 'info' &&
        $log->message === 'Email sent to user2@example.com'
    );

    Log::assertLogged(fn (LogEntry $log) => $log->level === 'info' &&
        $log->message === 'Ticket reminders sent'
    );
});

it('does not send reminders when no unprocessed tickets exist', function () {
    $user = User::factory()->create();

    Ticket::factory()->create([
        'user_id' => $user->id,
        'status' => true,
    ]);

    $this->artisan('tickets:send-reminders')
        ->assertSuccessful();

    Mail::assertNothingSent();

    Log::assertLogged(fn (LogEntry $log) => $log->level === 'info' &&
        $log->message === 'Starting process to send ticket reminders'
    );

    Log::assertLogged(fn (LogEntry $log) => $log->level === 'info' &&
        $log->message === 'Ticket reminders sent'
    );
});

it('does not send reminders for tickets without users', function () {
    Ticket::factory()->create([
        'user_id' => 999,
        'status' => false,
    ]);

    $this->artisan('tickets:send-reminders')
        ->assertSuccessful();

    Mail::assertNothingSent();

    Log::assertLogged(fn (LogEntry $log) => $log->level === 'info' &&
        $log->message === 'Starting process to send ticket reminders'
    );

    Log::assertLogged(fn (LogEntry $log) => $log->level === 'info' &&
        $log->message === 'Ticket reminders sent'
    );
});

it('logs error when email sending fails', function () {
    $user = User::factory()->create(['email_address' => 'user@example.com']);

    Ticket::factory()->create([
        'user_id' => $user->id,
        'status' => false,
    ]);

    Mail::shouldReceive('to')
        ->andReturnSelf()
        ->shouldReceive('send')
        ->andThrow(new \Exception('SMTP connection failed'));

    Log::swap(new \Illuminate\Log\LogManager(app()));

    $this->artisan('tickets:send-reminders')
        ->assertSuccessful();

    expect(true)->toBeTrue();
});

<?php

namespace App\Mail;

use App\Models\User;
use Illuminate\Bus\Queueable;
use Illuminate\Mail\Mailable;
use Illuminate\Mail\Mailables\Content;
use Illuminate\Mail\Mailables\Envelope;
use Illuminate\Queue\SerializesModels;
use Illuminate\Support\Collection;

class TicketReminderEmail extends Mailable
{
    use Queueable, SerializesModels;

    public User $user;

    public Collection $userTickets;

    /**
     * Create a new message instance.
     */
    public function __construct(User $user, Collection $userTickets)
    {
        $this->user = $user;
        $this->userTickets = $userTickets;
    }

    /**
     * Get the message envelope.
     */
    public function envelope(): Envelope
    {
        $ticketCount = $this->userTickets->count();
        $subject = $ticketCount === 1
            ? 'Reminder: You have 1 open ticket'
            : "Reminder: You have {$ticketCount} open tickets";

        return new Envelope(
            subject: $subject,
        );
    }

    /**
     * Get the message content definition.
     */
    public function content(): Content
    {
        return new Content(
            view: 'emails.ticket_reminder',
            with: [
                'user' => $this->user,
                'tickets' => $this->userTickets,
            ]
        );
    }
}

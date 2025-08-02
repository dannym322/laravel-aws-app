<?php

namespace App\Console\Commands;

use App\Mail\TicketReminderEmail;
use App\Models\Ticket;
use Illuminate\Console\Command;
use Illuminate\Support\Facades\Log;
use Illuminate\Support\Facades\Mail;

class SendTicketRemindersCommand extends Command
{
    /**
     * The name and signature of the console command.
     *
     * @var string
     */
    protected $signature = 'tickets:send-reminders';

    /**
     * The console command description.
     *
     * @var string
     */
    protected $description = 'Notify users of unprocessed tickets';

    /**
     * Execute the console command.
     */
    public function handle()
    {
        Log::info('Starting process to send ticket reminders');

        $unprocessedTickets = Ticket::with('user')
            ->where('status', false)
            ->whereHas('user')
            ->get()
            ->groupBy('user_id');

        foreach ($unprocessedTickets as $userTickets) {

            $user = $userTickets->first()->user;

            try {
                Mail::to($user->email_address)->send(new TicketReminderEmail($user, $userTickets));

                Log::info('Email sent to ' . $user->email_address);

            } catch (\Exception $e) {
                Log::error('Failed to send email to ' . $user->email_address . ': ' . $e->getMessage());
            }
        }

        Log::info('Ticket reminders sent');

        return Command::SUCCESS;
    }
}

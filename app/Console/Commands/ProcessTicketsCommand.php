<?php

namespace App\Console\Commands;

use App\Models\Ticket;
use App\Models\User;
use Illuminate\Console\Command;
use Illuminate\Support\Facades\Log;

class ProcessTicketsCommand extends Command
{
    /**
     *
     * @var string
     */
    protected $signature = 'tickets:process';

    /**
     *
     * @var string
     */
    protected $description = 'Processes Ticket statuses';

    /**
     *
     * @return void
     */
    public function __construct()
    {
        parent::__construct();
    }

    /**
     * Execute the console command.
     *
     * @return int
     */
    public function handle()
    {
        Log::info('Starting command to process Ticket statuses');

        $tickets = Ticket::where('status', false)
            ->orderBy('created_at')
            ->get();

        foreach ($tickets as $ticket) {

            $ticket->update([
               'status' => true
            ]);

            Log::info('Ticket ' . $ticket->id . ' marked as processed');
        }

        Log::info('Ticket processing complete');

        return Command::SUCCESS;
    }
}

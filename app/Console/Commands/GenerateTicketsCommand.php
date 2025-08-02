<?php

namespace App\Console\Commands;

use App\Events\TicketCreated;
use App\Models\Ticket;
use App\Models\User;
use Illuminate\Console\Command;
use Illuminate\Support\Facades\Log;

class GenerateTicketsCommand extends Command
{
    /**
     * @var string
     */
    protected $signature = 'tickets:generate {--count=}';

    /**
     * @var string
     */
    protected $description = 'Generates a Ticket every minute';

    /**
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
        Log::info('Starting command to generate Tickets');

        $count = $this->option('count') ?: 1;

        // create a dummy user for now, just so the ticket is stored against an actual user
        $user = User::factory()->create();

        $tickets = Ticket::factory()->count($count)->create([
            'user_id' => $user->id,
        ]);

        // real time update setup
        //        if ($tickets->isNotEmpty()) {
        //            foreach ($tickets as $ticket) {
        //                broadcast(new TicketCreated($ticket));
        //            }
        //        }

        Log::info('Ticket generation complete');

        return Command::SUCCESS;
    }
}

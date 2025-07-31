<?php

namespace App\Http\Controllers\Api;

use App\Http\Controllers\Controller;
use App\Models\Ticket;
use App\Models\User;

class StatsController extends Controller
{
    public function index()
    {
        $ticketCounts = User::withCount('tickets')
            ->orderBy('tickets_count', 'desc')
            ->first();

        $mostRecentTicket = Ticket::select('id', 'updated_at')
            ->latest('updated_at')
            ->first();

        return response()->json([
            'total_tickets' => Ticket::withTrashed()->count(),
            'total_open' => Ticket::where('status', false)->count(),
            'most_tickets' => [
                'name' => $ticketCounts->name,
                'email_address' => $ticketCounts->email_address,
                'ticket_count' => $ticketCounts->tickets_count,
            ],
            'last_ticket_updated' => [
                'id' => $mostRecentTicket->id,
                'last_updated' => $mostRecentTicket->updated_at->format('Y-m-d H:i:s'),
            ],
        ]);
    }
}

<?php

namespace App\Http\Controllers;

use App\Models\Ticket;

class TicketListController extends Controller
{
    public function apiIndex()
    {
        $tickets = Ticket::orderBy('created_at', 'desc')->get();

        return response()->json($tickets);
    }

    public function index()
    {
        return view('tickets.ticket_list');
    }
}

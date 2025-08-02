<?php

namespace App\Http\Controllers;

class UserTicketSearchController extends Controller
{
    public function index()
    {
        return view('tickets.user_ticket_search');
    }
}

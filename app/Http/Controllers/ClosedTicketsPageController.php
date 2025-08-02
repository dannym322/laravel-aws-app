<?php

namespace App\Http\Controllers;

class ClosedTicketsPageController extends Controller
{
    public function index()
    {
        return view('tickets.closed');
    }
}

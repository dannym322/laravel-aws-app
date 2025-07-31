<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;

class ClosedTicketsPageController extends Controller
{
    public function index()
    {
        return view('tickets.closed');
    }
}

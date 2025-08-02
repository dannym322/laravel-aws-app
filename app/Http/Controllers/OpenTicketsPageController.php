<?php

namespace App\Http\Controllers;

class OpenTicketsPageController extends Controller
{
    public function index()
    {
        return view('tickets.open');
    }
}

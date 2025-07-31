<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;

class OpenTicketsPageController extends Controller
{
    public function index()
    {
        return view('tickets.open');
    }
}

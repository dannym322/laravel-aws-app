<?php

namespace App\Http\Controllers;

class StatsPageController extends Controller
{
    public function index()
    {
        return view('tickets.stats');
    }
}

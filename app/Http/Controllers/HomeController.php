<?php

namespace App\Http\Controllers;

class HomeController extends Controller
{
    public function index()
    {
        dd('home');

        return view('home',
            compact('')
        );
    }
}

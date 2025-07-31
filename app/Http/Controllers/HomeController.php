<?php

namespace App\Http\Controllers;

use App\Models\User;

class HomeController extends Controller
{
    public function index()
    {
//        $user = User::with(['tickets'])
//            ->where('email_address', 'juanita06@gmail.com')
//            ->first();

        //dd($user->tickets);

//        if (!$user) {
//            return response()->json(['message' => 'User not found'], 404);
//        }

        //return response()->json(TicketResource::collection($user->tickets));

        return view('home',
            compact('')
        );
    }
}

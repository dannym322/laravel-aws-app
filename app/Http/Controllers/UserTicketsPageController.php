<?php

namespace App\Http\Controllers;

use App\Models\User;
use Illuminate\Http\Request;

class UserTicketsPageController extends Controller
{
    public function index(Request $request)
    {
        $user = '';
        $email = $request->email;

        if (! empty($email)) {
            $user = User::where('email_address', $email)
                ->first();
        }

        return view('tickets.user',
            compact('user')
        );
    }
}

<?php

namespace App\Http\Controllers\Api;

use App\Http\Controllers\Controller;
use App\Http\Resources\TicketResource;
use App\Models\Ticket;
use Illuminate\Http\Request;

class ClosedTicketsController extends Controller
{
    public function index(Request $request)
    {
        // Filters and Sorting - Bonus Challenges (Point 1)
        $query = Ticket::where('status', true)->with(['user']);

        if ($request->has('user_id')) {
            $query->where('user_id', $request->input('user_id'));
        }

        if ($request->has('email_address')) {
            $query->whereHas('user', function ($q) use ($request) {
                $q->where('email_address', 'like', '%' . $request->input('email_address') . '%');
            });
        }

        if ($request->has('sort_by')) {
            $query->orderBy(
                $request->input('sort_by'),
                $request->input('sort_order', 'asc')
            );
        }

        return TicketResource::collection($query->paginate(10));
    }
}

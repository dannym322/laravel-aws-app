<?php

use App\Http\Controllers\TicketListController;
use App\Http\Resources\TicketResource;
use App\Models\User;
use Illuminate\Support\Facades\Route;

Route::get('/tickets/open', [\App\Http\Controllers\Api\OpenTicketsController::class, 'index'])
    ->name('api.tickets.open');

Route::get('/tickets/closed', [\App\Http\Controllers\Api\ClosedTicketsController::class, 'index'])
    ->name('api.tickets.closed');

// Bonus Challenges Point 2 - RBAC - currently just an example of how it's done as there's no login functionality
// Bonus Challenges Point 4 - Rate Limit / Throttling - example using laravel passport

// Route::middleware(['auth:api', 'admin_user', 'throttle:60,1'])->group(function () {
//    Route::get('/tickets/open', [\App\Http\Controllers\Api\OpenTicketsController::class, 'index'])
//        ->name('api.tickets.open');
//
//    Route::get('/tickets/closed', [\App\Http\Controllers\Api\ClosedTicketsController::class, 'index'])
//        ->name('api.tickets.closed');
// });

Route::get('/users/{email_address}/tickets', function ($emailAddress) {
    $user = User::with(['tickets'])
        ->where('email_address', $emailAddress)
        ->first();

    if (! $user) {
        return response()->json(['message' => 'User not found'], 404);
    }

    return TicketResource::collection(
        $user->tickets()->paginate(10)
    );
})->name('api.users.tickets');

Route::get('/stats', [\App\Http\Controllers\Api\StatsController::class, 'index'])
    ->name('api.stats');

Route::get('/all_tickets', [TicketListController::class, 'apiIndex'])
    ->name('api.all_tickets');

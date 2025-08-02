<?php

use App\Http\Controllers\OpenTicketsPageController;
use App\Http\Controllers\ClosedTicketsPageController;
use App\Http\Controllers\StatsPageController;
use App\Http\Controllers\TicketListController;
use App\Http\Controllers\UserTicketSearchController;
use App\Http\Controllers\UserTicketsPageController;
use Illuminate\Support\Facades\Route;

Route::get('/', [TicketListController::class, 'index'])
    ->name('ticket_list');

Route::get('/user_ticket_search', [UserTicketSearchController::class, 'index'])
    ->name('user_ticket_search');

Route::prefix('tickets')->group(function () {
    Route::get('/open', [OpenTicketsPageController::class, 'index'])
        ->name('open.tickets.page');
    Route::get('/closed', [ClosedTicketsPageController::class, 'index'])
        ->name('closed.tickets.page');
});

Route::get('/user/{email}/tickets', [UserTicketsPageController::class, 'index'])
    ->name('user.tickets.page');

Route::get('/stats', [StatsPageController::class, 'index'])
    ->name('stats');

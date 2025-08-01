<?php

use App\Http\Controllers\OpenTicketsPageController;
use App\Http\Controllers\ClosedTicketsPageController;
use App\Http\Controllers\StatsPageController;
use App\Http\Controllers\TicketListController;
use App\Http\Controllers\UserTicketsPageController;
use Illuminate\Support\Facades\Route;

Route::get('/', [App\Http\Controllers\HomeController::class, 'index'])->name('index');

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

Route::get('/ticket_list', [TicketListController::class, 'index'])
    ->name('ticket_list');

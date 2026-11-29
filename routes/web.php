<?php

use App\Http\Controllers\GroupController;
use App\Http\Controllers\MessageController;
use App\Http\Controllers\OrganizationController;
use App\Http\Controllers\StatusController;
use App\Http\Controllers\TicketController;
use App\Http\Controllers\TicketEventsController;
use Illuminate\Support\Facades\Route;

Route::view('/', 'welcome')->name('home');

Route::middleware(['auth', 'verified'])->group(function () {
    Route::livewire('dashboard', 'pages::dashboard')->name('dashboard');

    Route::resource('organizations', OrganizationController::class);
    Route::resource('groups', GroupController::class);
    Route::resource('statuses', StatusController::class);
    Route::resource('tickets', TicketController::class);
    Route::resource('messages', MessageController::class);
    Route::resource('ticket-events', TicketEventsController::class)
        ->parameters(['ticket-events' => 'ticketEvents']);
});

require __DIR__.'/settings.php';

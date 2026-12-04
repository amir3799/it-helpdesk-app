<?php

use App\Http\Controllers\AttachmentController;
use App\Http\Controllers\GroupController;
use App\Http\Controllers\HomeController;
use App\Http\Controllers\MessageController;
use App\Http\Controllers\OrganizationController;
use App\Http\Controllers\StatusController;
use App\Http\Controllers\TicketController;
use App\Http\Controllers\TicketEventsController;
use App\Http\Controllers\UserController;
use App\Http\Controllers\VerifyEmailController;
use Illuminate\Support\Facades\Route;

Route::get('/', HomeController::class)->name('home');

Route::get('email/confirm/{id}/{hash}', VerifyEmailController::class)
    ->middleware(['signed', 'throttle:6,1'])
    ->name('verification.verify.public');

Route::middleware(['auth', 'verified'])->group(function () {
    Route::livewire('profile', 'pages::profile')->name('profile.show');

    Route::livewire('dashboard', 'pages::dashboard')->name('dashboard');

    Route::get('attachments/{attachment}/view', [AttachmentController::class, 'inline'])
        ->name('attachments.inline');
    Route::get('attachments/{attachment}', [AttachmentController::class, 'download'])
        ->name('attachments.download');
    Route::post('tickets/{ticket}/messages', [MessageController::class, 'storeReply'])
        ->name('tickets.messages.store');
    Route::patch('tickets/{ticket}/messages/{message}', [MessageController::class, 'updateReply'])
        ->name('tickets.messages.update');
    Route::resource('tickets', TicketController::class);
    Route::resource('messages', MessageController::class);
    Route::resource('ticket-events', TicketEventsController::class)
        ->parameters(['ticket-events' => 'ticketEvents']);
});

Route::middleware(['auth', 'verified', 'can:staff'])->group(function () {
    Route::resource('organizations', OrganizationController::class);
    Route::resource('groups', GroupController::class);
    Route::resource('statuses', StatusController::class);
});

Route::middleware(['auth', 'verified', 'can:admin'])->group(function () {
    Route::resource('users', UserController::class);
});

require __DIR__.'/settings.php';

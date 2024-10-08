<?php

use App\Http\Controllers\TicketController;
use Illuminate\Support\Facades\Route;


Route::prefix('/support/user')->name('support.ticket.user.')->group(function () {
    Route::get('/tickets', [TicketController::class, 'userIndex'])->name('view');
    Route::get('/admin-tickets', [TicketController::class, 'adminTickets'])->name('admin.tickets');
    Route::get('/tickets/create', [TicketController::class, 'createTicket'])->name('create.view');
    Route::post('/tickets/create', [TicketController::class, 'create'])->name('create');
    Route::get('/tickets/show/{id?}', [TicketController::class, 'showTicket'])->name('show');
    Route::post('/tickets/edit', [TicketController::class, 'editTicket'])->name('edit');
    Route::post('/tickets/message/viewed/{id}', [TicketController::class, 'messageViewed'])->name('message.viewed');

    Route::get('/notifications/{id}', [TicketController::class, 'showTicketNotification'])->name('show.notification');
    Route::get('/customer-support/{email?}', [TicketController::class, 'customerSupport'])->name('customer-care');
});

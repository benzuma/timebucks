<?php

use App\Http\Controllers\ReplyClipController;
use App\Http\Controllers\TicketController;
use Illuminate\Support\Facades\Route;


Route::prefix('/support')->name('support.ticket.user.')->group(function () {
    Route::get('/tickets', [TicketController::class, 'userIndex'])->name('view');
    Route::get('/admin-tickets', [TicketController::class, 'adminTickets'])->name('admin.tickets');
    Route::get('/tickets/create', [TicketController::class, 'createTicket'])->name('create.view');
    Route::post('/tickets/create', [TicketController::class, 'create'])->name('create');
    Route::get('/tickets/show/{id?}', [TicketController::class, 'showTicket'])->name('show');
    Route::get('/tickets/messages/{id}', [TicketController::class, 'ticketMessages'])->name('messages');
    Route::post('/tickets/edit', [TicketController::class, 'editTicket'])->name('edit');
    Route::post('/tickets/request-human', [TicketController::class, 'requestHuman'])->name('request.human');
    Route::post('/tickets/message/viewed/{id}', [TicketController::class, 'messageViewed'])->name('message.viewed');

    // Shared desk clipboard: saved reply shortcuts for the support team.
    Route::get('/reply-clips', [ReplyClipController::class, 'index'])->name('reply.clips');
    Route::post('/reply-clips', [ReplyClipController::class, 'store'])->name('reply.clips.store');
    Route::put('/reply-clips/{clip}', [ReplyClipController::class, 'update'])->name('reply.clips.update');
    Route::delete('/reply-clips/{clip}', [ReplyClipController::class, 'destroy'])->name('reply.clips.destroy');

    Route::get('/notifications/{id}', [TicketController::class, 'showTicketNotification'])->name('show.notification');
    Route::get('/customer-support/{email?}', [TicketController::class, 'customerSupport'])->name('customer-care');
});

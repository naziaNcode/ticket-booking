<?php
use App\Http\Controllers\TicketBookingController;
use Illuminate\Support\Facades\Cache;

Route::get('ticketbooking', [TicketBookingController::class, 'create']);
Route::post('ticketbooking', [TicketBookingController::class, 'store']);

Route::get('listen-ticket-event', function () {
    return response()->json([
        'message' => Cache::pull('ticket_notification')
    ]);
});

Route::get('booking-com', function () {
    return view('booking');
});

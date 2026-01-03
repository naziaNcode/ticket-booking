<?php

namespace App\Http\Controllers;

use App\Events\MyCustomNotification;
use App\Models\Ticket;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Cache;

class TicketBookingController extends Controller
{
    // show booking form
    public function create()
    {
        return view('ticket-booking');
    }

    // store ticket
    public function store(Request $request)
    {
        $request->validate([
            'name'       => 'required',
            'email'      => 'required|email',
            'event_name' => 'required',
        ]);

        Ticket::create($request->all());

        $message = 'A ticket was booked for You';

        event(new MyCustomNotification($message));
        Cache::put('ticket_notification', $message, now()->addSeconds(10));

        return redirect()->back()->with('success', 'Ticket booked successfully');
    }
}

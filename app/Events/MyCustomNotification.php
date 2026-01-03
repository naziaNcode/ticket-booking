<?php

namespace App\Events;

use Illuminate\Foundation\Events\Dispatchable;
use Illuminate\Queue\SerializesModels;

class MyCustomNotification
{
    use Dispatchable, SerializesModels;

    public string $message;

    public function __construct(string $message)
    {
        $this->message = $message;
    }

    // event name
    public function broadcastAs()
    {
        return 'my-ticket-booking-event';
    }

    // channel name
    public function broadcastOn()
    {
        return ['my-custom-notification'];
    }
}

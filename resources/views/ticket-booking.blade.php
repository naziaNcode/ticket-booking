<!DOCTYPE html>
<html>
<head>
    <title>Ticket Booking</title>
    <meta name="csrf-token" content="{{ csrf_token() }}">
</head>
<body>

<h2>🎟 Ticket Booking System</h2>

@if(session('success'))
    <p style="color:green">{{ session('success') }}</p>
@endif

<form method="POST" action="/ticketbooking">
    @csrf

    <div>
        <label>Name</label><br>
        <input type="text" name="name">
    </div><br>

    <div>
        <label>Email</label><br>
        <input type="email" name="email">
    </div><br>

    <div>
        <label>Event Name</label><br>
        <input type="text" name="event_name">
    </div><br>

    <button type="submit">Book Ticket</button>
</form>

</body>
</html>

<!DOCTYPE html>
<html>
<head>
    <title>Booking.com Notification</title>
</head>
<body>

<h2>📢 Booking.com Notification Panel</h2>

<script>
    setInterval(() => {
        fetch('/listen-ticket-event')
            .then(res => res.json())
            .then(data => {
                if (data.message) {
                    alert(data.message);
                }
            });
    }, 2000);
</script>

</body>
</html>

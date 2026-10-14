<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Client Dashboard - The Event House</title>
    <link rel="stylesheet" href="style.css">

</head>
<body>
<header class="client-header">
    <h1>Client Dashboard</h1>
    <a href="index.php">← Back to Home</a>
</header>
<nav class="client-nav">
    <a href="services.php">Browse Services</a>
    <a href="professionals.php">Browse Professionals</a>
    <a href="booking.php">Request a Booking</a>
</nav>

<section class="client-bookings">
    <h2>My Bookings</h2>
    <p>These bookings are examples for the frontend.</p>
    <table>
        <thead>
        <tr>
            <th scope="col">Professional</th>
            <th scope="col">Service</th>
            <th scope="col">Event Date</th>
            <th scope="col">Status</th>
        </tr>
        </thead>
        <tbody>
        <tr>
            <td>Arkan Photography</td>
            <td>Photography</td>
            <td>2026-12-20</td>
            <td><span class="booking-status status-pending">Pending</span></td>        </tr>
        <tr>
            <td>Dina Events</td>
            <td>Decoration</td>
            <td>2026-12-25</td>
            <td><span class="booking-status status-accepted">Accepted</span></td>        </tr>
        </tbody>
    </table>
</section>

<section class="client-reviews">
    <h2>My Reviews</h2>
    <p>This review is an example for the frontend.</p>

    <article>
        <h3>Arkan Photography</h3>
        <p>Rating: 5 / 5</p>
        <p>Great photos and friendly service.</p>
    </article>
</section>
</body>
</html>

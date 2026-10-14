<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Client Dashboard - The Event House</title>
    <link rel="stylesheet" href="style.css?v=10">

</head>
<body class="provider-page client-page">
<div class="provider-layout">
    <!-- Client navigation uses regular links and section anchors -->
    <aside class="provider-sidebar">
        <a class="provider-brand" href="index.php">The Event<br>House<span>CLIENT WORKSPACE</span></a>
        <nav class="provider-nav" aria-label="Client dashboard">
            <a href="#bookings">My Bookings <span aria-hidden="true">01</span></a>
            <a href="#reviews">My Reviews <span aria-hidden="true">02</span></a>
            <a href="services.php">Browse Services <span aria-hidden="true">03</span></a>
            <a href="professionals.php">Browse Professionals <span aria-hidden="true">04</span></a>
        </nav>
        <a class="provider-home" href="index.php">&larr; Back to Home</a>
    </aside>
    <main class="provider-main">
        <header class="provider-heading">
            <div>
                <p class="provider-kicker">YOUR NEXT CELEBRATION STARTS HERE</p>
                <h1>Client Dashboard</h1>
                <p>View your bookings, explore services and read your reviews.</p>
            </div>
            <a class="provider-primary" href="booking.php">Request a Booking &rarr;</a>
        </header>
        <p class="provider-preview">Preview workspace · The bookings and reviews below are sample data.</p>


<section class="provider-panel" id="bookings" aria-labelledby="bookings-title">
    <h2 id="bookings-title">My Bookings</h2>
    <p>These bookings are examples for the frontend.</p>
    <div class="provider-table-scroll">
    <table>
        <thead>
        <tr>
            <th scope="col">Professional</th>
            <th scope="col">Service</th>
            <th scope="col">Event Date</th>
            <th scope="col">Status</th>
            <th scope="col">Actions</th>
        </tr>
        </thead>
        <tbody>
        <tr>
            <td>Arkan Photography</td>
            <td>Photography</td>
            <td>2026-12-20</td>
            <td><span class="booking-status status-pending">Pending</span></td>
            <td><a class="provider-text-link" href="bookingdetails.php">View Details &rarr;</a></td>
        </tr>
        <tr>
            <td>Dina Events</td>
            <td>Decoration</td>
            <td>2026-12-25</td>
            <td><span class="booking-status status-accepted">Accepted</span></td>
            <td><a class="provider-text-link" href="bookingdetails.php">View Details &rarr;</a></td>
        </tr>
        </tbody>
    </table>
    </div>
</section>

<section class="provider-panel" id="reviews" aria-labelledby="reviews-title">
    <h2 id="reviews-title">My Reviews</h2>
    <p>This review is an example for the frontend.</p>

    <article>
        <h3>Arkan Photography</h3>
        <p class="provider-rating">Rating: 5 / 5</p>
        <p>Great photos and friendly service.</p>
    </article>
</section>
    </main>
</div>
</body>
</html>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Provider Dashboard - The Event House</title>
    <link rel="stylesheet" href="style.css?v=9">
</head>
<body class="provider-page">

<div class="provider-layout">

    <aside class="provider-sidebar">
        <a class="provider-brand" href="index.php">The Event<br>House<span>PROVIDER WORKSPACE</span></a>
        <nav class="provider-nav" aria-label="Provider dashboard">
            <a href="#profile">My Profile <span aria-hidden="true">01</span></a>
            <a href="#bookings">Booking Requests <span aria-hidden="true">02</span></a>
            <a href="#services">My Services <span aria-hidden="true">03</span></a>
            <a href="#reviews">Customer Reviews <span aria-hidden="true">04</span></a>
        </nav>
        <a class="provider-home" href="index.php">&larr; Back to Home</a>
    </aside>
    <main class="provider-main">
        <header class="provider-heading">
            <div>
                <p class="provider-kicker">YOUR BUSINESS, IN ONE PLACE</p>
                <h1>Provider Dashboard</h1>
                <p>Manage your profile, services and booking requests.</p>
            </div>
            <a class="provider-primary" href="addservice.php">+ Add Service</a>
        </header>
        <p class="provider-preview">Preview workspace · The information below is sample data.</p>


<section class="provider-panel" id="bookings" aria-labelledby="bookings-title">
    <h2 id="bookings-title">Booking Requests</h2>
    <p>This request is an example for the frontend.</p>

    <div class="provider-table-scroll">
    <table>
        <thead>
        <tr>
            <th scope="col">Client</th>
            <th scope="col">Service</th>
            <th scope="col">Event Date</th>
            <th scope="col">Status</th>
            <th scope="col">Actions</th>
        </tr>
        </thead>
        <tbody>
        <tr>
            <td>Sample Client</td>
            <td>Photography</td>
            <td>2026-12-20</td>
            <td><span class="booking-status status-pending">Pending</span></td>
            <td>
                <a class="provider-text-link" href="bookingdetails.php">View Details &rarr;</a>
                <button type="button" disabled>Accept</button>
                <button type="button" disabled>Reject</button>
            </td>
        </tr>
        </tbody>
    </table>
    </div>
</section>

<section class="provider-panel" id="profile" aria-labelledby="profile-title">
    <h2 id="profile-title">My Profile</h2>

    <article class="provider-profile-summary">
        <img src="images/photography.png" alt="Illustrative photography service image" width="120" height="120">
        <div>
        <h3>Arkan Photography</h3>
        <p>Service: Photography</p>
        <p>Photography for weddings and events.</p>

            <a class="provider-text-link" href="editprofile.php">Edit Profile →</a>        </div>
    </article>
</section>

<section class="provider-panel" id="services" aria-labelledby="services-title">
    <h2 id="services-title">My Services</h2>
    <p>This service is an example for the frontend.</p>

    <a class="provider-text-link" href="addservice.php">Add a new service &rarr;</a>

    <div class="provider-table-scroll">
    <table>
        <thead>
        <tr>
            <th scope="col">Service</th>
            <th scope="col">Description</th>
            <th scope="col">Actions</th>
        </tr>
        </thead>
        <tbody>
        <tr>
            <td>Photography</td>
            <td>Photography for weddings and events.</td>
            <td>
                <a class="provider-text-link" href="editservice.php">Edit &rarr;</a>
                <button type="button" disabled>Delete</button>
            </td>
        </tr>
        </tbody>
    </table>
    </div>
</section>

<section class="provider-panel" id="reviews" aria-labelledby="reviews-title">
    <h2 id="reviews-title">Customer Reviews</h2>
    <p>This review is an example for the frontend.</p>

    <article>
        <h3>Sample Client</h3>
        <p>Service: Photography</p>
        <p class="provider-rating">Rating: 5 / 5</p>
        <p>Great photos and friendly service.</p>
    </article>
</section>

    </main>
</div>
</body>
</html>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Provider Dashboard - The Event House</title>
    <link rel="stylesheet" href="style.css?v=2">
</head>
<body>

<header class="client-header">
    <h1>Provider Dashboard</h1>
    <a href="index.php">Back to Home</a>
</header>

<!-- Booking requests: sample data -->
<section class="client-bookings">
    <h2>Booking Requests</h2>
    <p>This request is an example for the frontend.</p>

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
                <button type="button" disabled>Accept</button>
                <button type="button" disabled>Reject</button>
            </td>
        </tr>
        </tbody>
    </table>
</section>

<!-- Provider profile: sample data -->
<section class="client-reviews">
    <h2>My Profile</h2>

    <article>
        <h3>Arkan Photography</h3>
        <p>Service: Photography</p>
        <p>Photography for weddings and events.</p>

        <button type="button" disabled>Edit Profile</button>
    </article>
</section>

<section class="client-bookings">
    <h2>My Services</h2>
    <p>This service is an example for the frontend.</p>

    <button type="button" disabled>Add Service</button>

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
                <button type="button" disabled>Edit</button>
                <button type="button" disabled>Delete</button>
            </td>
        </tr>
        </tbody>
    </table>
</section>

<section class="client-reviews">
    <h2>Customer Reviews</h2>
    <p>This review is an example for the frontend.</p>

    <article>
        <h3>Sample Client</h3>
        <p>Service: Photography</p>
        <p>Rating: 5 / 5</p>
        <p>Great photos and friendly service.</p>
    </article>
</section>

</body>
</html>

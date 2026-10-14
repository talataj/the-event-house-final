
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Admin Dashboard - The Event House</title>
    <link rel="stylesheet" href="style.css?v=2">
</head>
<body>

<header class="client-header">
    <h1>Admin Dashboard</h1>
    <a href="index.php">Back to Home</a>
</header>

<!-- Jump to an admin dashboard section -->
<nav class="admin-nav" aria-label="Admin dashboard sections">
    <a href="#users">Users</a>
    <a href="#providers">Providers</a>
    <a href="#services">Services</a>
    <a href="#bookings">Bookings</a>
    <a href="#reviews">Reviews</a>
    <a href="#content">Content</a>
</nav>

<!-- Manage users: sample data -->
<section class="client-bookings" id="users">
    <h2>Manage Users</h2>
    <p>This user is an example for the frontend.</p>

    <table>
        <thead>
            <tr>
                <th scope="col">Name</th>
                <th scope="col">Email</th>
                <th scope="col">Role</th>
                <th scope="col">Actions</th>
            </tr>
        </thead>
        <tbody>
            <tr>
                <td>Sample Client</td>
                <td>client@example.com</td>
                <td>Client</td>
                <td>
                    <button type="button" disabled>Edit</button>
                    <button type="button" disabled>Delete</button>
                </td>
            </tr>
        </tbody>
    </table>
</section>
<section class="client-bookings" id="providers">
    <h2>Manage Providers</h2>
    <p>This provider is an example for the frontend.</p>

    <table>
        <thead>
        <tr>
            <th scope="col">Provider</th>
            <th scope="col">Service</th>
            <th scope="col">Actions</th>
        </tr>
        </thead>
        <tbody>
        <tr>
            <td>Arkan Photography</td>
            <td>Photography</td>
            <td>
                <button type="button" disabled>View Profile</button>
                <button type="button" disabled>Edit</button>
                <button type="button" disabled>Delete</button>
            </td>
        </tr>
        </tbody>
    </table>
</section>

<section class="client-bookings" id="services">
    <h2>Manage Services</h2>
    <p>This service is an example for the frontend.</p>

    <button type="button" disabled>Add Service</button>

    <table>
        <thead>
        <tr>
            <th scope="col">Service</th>
            <th scope="col">Provider</th>
            <th scope="col">Description</th>
            <th scope="col">Actions</th>
        </tr>
        </thead>
        <tbody>
        <tr>
            <td>Photography</td>
            <td>Arkan Photography</td>
            <td>Photography for weddings and events.</td>
            <td>
                <button type="button" disabled>Edit</button>
                <button type="button" disabled>Delete</button>
            </td>
        </tr>
        </tbody>
    </table>
</section>
<section class="client-bookings" id="bookings">
    <h2>Manage Bookings</h2>
    <p>This booking is an example for the frontend.</p>

    <table>
        <thead>
        <tr>
            <th scope="col">Client</th>
            <th scope="col">Provider</th>
            <th scope="col">Service</th>
            <th scope="col">Event Date</th>
            <th scope="col">Status</th>
            <th scope="col">Actions</th>
        </tr>
        </thead>
        <tbody>
        <tr>
            <td>Sample Client</td>
            <td>Arkan Photography</td>
            <td>Photography</td>
            <td>2026-12-20</td>
            <td>
                    <span class="booking-status status-pending">
                        Pending
                    </span>
            </td>
            <td>
                <button type="button" disabled>View Details</button>
                <button type="button" disabled>Cancel Booking</button>
            </td>
        </tr>
        </tbody>
    </table>
</section>

<section class="client-bookings" id="reviews">
    <h2>Manage Reviews</h2>
    <p>This review is an example for the frontend.</p>

    <table>
        <thead>
        <tr>
            <th scope="col">Client</th>
            <th scope="col">Provider</th>
            <th scope="col">Rating</th>
            <th scope="col">Comment</th>
            <th scope="col">Actions</th>
        </tr>
        </thead>
        <tbody>
        <tr>
            <td>Sample Client</td>
            <td>Arkan Photography</td>
            <td>5 / 5</td>
            <td>Great photos and friendly service.</td>
            <td>
                <button type="button" disabled>Delete Review</button>
            </td>
        </tr>
        </tbody>
    </table>
</section>

<section class="client-bookings" id="content">
    <h2>Manage Content</h2>
    <p>This content is an example for the frontend.</p>

    <table>
        <thead>
        <tr>
            <th scope="col">Page</th>
            <th scope="col">Content</th>
            <th scope="col">Actions</th>
        </tr>
        </thead>
        <tbody>
        <tr>
            <td>Home</td>
            <td>Planning Your Perfect Event</td>
            <td>
                <button type="button" disabled>Edit Content</button>
            </td>
        </tr>
        </tbody>
    </table>
</section>

</body>
</html>

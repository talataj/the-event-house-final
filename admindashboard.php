<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Admin Dashboard - The Event House</title>
    <link rel="stylesheet" href="style.css?v=12">
</head>
<body class="admin-page">

<header class="admin-header">
    <a class="admin-brand" href="index.php">The Event House</a>
    <div>
        <h1>Admin Dashboard</h1>
        <a href="index.php">Back to Website &rarr;</a>
    </div>
</header>

<main class="admin-main">
    <!-- Overview counts are illustrative frontend data -->
    <div class="admin-welcome">
        <header class="admin-welcome-copy">
            <p class="admin-eyebrow">THE EVENT HOUSE / ADMIN WORKSPACE</p>
            <h2>A little order.<br><em>A lot of possibility.</em></h2>
            <p>Manage the people, services and celebrations behind The Event House.</p>
            <a href="#bookings">View booking requests <span aria-hidden="true">&rarr;</span></a>
        </header>
        <div class="admin-welcome-stats">
            <p>AT A GLANCE <span>Sample counts</span></p>
            <dl>
                <div><dt>Users</dt><dd>24</dd></div>
                <div><dt>Providers</dt><dd>12</dd></div>
                <div><dt>Services</dt><dd>18</dd></div>
                <div><dt>Bookings</dt><dd>36</dd></div>
            </dl>
        </div>
    </div>
    <div class="admin-navigation-heading">
        <h2>Your workspace</h2>
        <p>Choose an area to manage.</p>
    </div>
    <nav class="admin-shortcuts" aria-label="Admin dashboard sections">
        <a href="#users">
            <svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.5" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true"><circle cx="12" cy="8" r="3"/><path d="M6 21v-3a6 6 0 0 1 12 0v3M19 5a3 3 0 0 1 0 6M22 21v-3a6 6 0 0 0-3-5"/></svg>
            <strong>Users</strong>
            <span>Accounts & access</span>
            <span class="shortcut-arrow" aria-hidden="true">&nearr;</span>
        </a>
        <a href="#providers">
            <svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.5" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true"><path d="M4 10h16v11H4ZM3 10l2-7h14l2 7M9 21v-7h6v7M3 10a3 3 0 0 0 6 0 3 3 0 0 0 6 0 3 3 0 0 0 6 0"/></svg>
            <strong>Providers</strong>
            <span>Local professionals</span>
            <span class="shortcut-arrow" aria-hidden="true">&nearr;</span>
        </a>
        <a href="#services">
            <svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.5" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true"><rect x="3" y="7" width="18" height="14" rx="2"/><path d="M8 7V3h8v4M3 13h18"/></svg>
            <strong>Services</strong>
            <span>The service collection</span>
            <span class="shortcut-arrow" aria-hidden="true">&nearr;</span>
        </a>
        <a href="#bookings">
            <svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.5" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true"><rect x="3" y="5" width="18" height="16" rx="2"/><path d="M7 2v6M17 2v6M3 11h18"/></svg>
            <strong>Bookings</strong>
            <span>Requests & status</span>
            <span class="shortcut-arrow" aria-hidden="true">&nearr;</span>
        </a>
        <a href="#reviews">
            <svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.5" aria-hidden="true"><path d="m12 3 3 6 6 1-4.5 4.5 1 6.5-5.5-3-5.5 3 1-6.5L3 10l6-1Z"/></svg>
            <strong>Reviews</strong>
            <span>Customer feedback</span>
            <span class="shortcut-arrow" aria-hidden="true">&nearr;</span>
        </a>
        <a href="#content">
            <svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.5" aria-hidden="true"><rect x="4" y="3" width="16" height="18" rx="2"/><path d="M8 8h8M8 12h8M8 16h5"/></svg>
            <strong>Content</strong>
            <span>Your website stories</span>
            <span class="shortcut-arrow" aria-hidden="true">&nearr;</span>
        </a>
    </nav>

<section class="admin-panel" id="bookings">
    <h2>Manage Bookings</h2>
    <p>This booking is an example for the frontend.</p>

    <div class="admin-table-scroll">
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
                <a href="bookingdetails.php">View Details →</a>
                <button type="button" disabled>Cancel Booking</button>
            </td>
        </tr>
        </tbody>
    </table>
    </div>
</section>

<section class="admin-panel" id="users">
    <h2>Manage Users</h2>
    <p>This user is an example for the frontend.</p>

    <div class="admin-table-scroll">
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
    </div>
</section>

<section class="admin-panel" id="providers">
    <h2>Manage Providers</h2>
    <p>This provider is an example for the frontend.</p>

    <div class="admin-table-scroll">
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
    </div>
</section>

<section class="admin-panel" id="services">
    <h2>Manage Services</h2>
    <p>This service is an example for the frontend.</p>

    <button type="button" disabled>Add Service</button>

    <div class="admin-table-scroll">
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
    </div>
</section>

<section class="admin-panel" id="reviews">
    <h2>Manage Reviews</h2>
    <p>This review is an example for the frontend.</p>

    <div class="admin-table-scroll">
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
    </div>
</section>

<section class="admin-panel" id="content">
    <h2>Manage Content</h2>
    <p>This content is an example for the frontend.</p>

    <div class="admin-table-scroll">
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
    </div>
</section>

</main>
</body>
</html>

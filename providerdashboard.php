<?php
require_once __DIR__ . '/config.php';

require_role(['provider']);

date_default_timezone_set('Asia/Hebron');

header('Cache-Control: no-store');

// CSRF protection
if (empty($_SESSION['service_csrf'])) {
    $_SESSION['service_csrf'] = bin2hex(random_bytes(32));
}

if (empty($_SESSION['booking_csrf'])) {
    $_SESSION['booking_csrf'] = bin2hex(random_bytes(32));
}

$provider_id = (int) $_SESSION['user_id'];

// Get provider information
$stmt = db()->prepare(
        "SELECT id, name, email, role
     FROM users
     WHERE id = ? AND role = 'provider'"
);

$stmt->execute([$provider_id]);

$provider = $stmt->fetch();

if (!$provider) {
    header('Location: logout.php');
    exit;
}

// Get provider services
$stmt = db()->prepare(
        "SELECT id, service_name, service_type,
            description, price, service_image
     FROM services
     WHERE provider_id = ?
     ORDER BY created_at DESC, id DESC"
);

$stmt->execute([$provider_id]);

$services = $stmt->fetchAll();

// Get provider bookings
$stmt = db()->prepare(
        "SELECT
        b.id,
        b.client_id,
        b.service_id,
        b.phone,
        b.event_date,
        b.location,
        b.details,
        b.price,
        b.status,
        b.created_at,
        s.service_name,
        u.name AS client_name,
        u.email AS client_email

     FROM bookings b

     INNER JOIN services s
        ON b.service_id = s.id

     INNER JOIN users u
        ON b.client_id = u.id

     WHERE s.provider_id = ?

     ORDER BY b.created_at DESC, b.id DESC"
);

$stmt->execute([$provider_id]);

$bookings = $stmt->fetchAll();

// Get provider reviews
$stmt = db()->prepare(
        "SELECT
        r.id,
        r.rating,
        r.comment,
        r.created_at,
        b.event_date,
        s.service_name,
        u.name AS client_name

     FROM reviews r

     INNER JOIN bookings b
        ON r.booking_id = b.id

     INNER JOIN services s
        ON b.service_id = s.id

     INNER JOIN users u
        ON b.client_id = u.id

     WHERE s.provider_id = ?
     AND b.status = 'completed'

     ORDER BY r.created_at DESC, r.id DESC"
);

$stmt->execute([$provider_id]);

$reviews = $stmt->fetchAll();

$review_count = count($reviews);

$average_rating = $review_count > 0
        ? array_sum(array_column($reviews, 'rating')) / $review_count
        : null;

// Count pending bookings
$pending_count = 0;

foreach ($bookings as $booking) {
    if ($booking['status'] === 'pending') {
        $pending_count++;
    }
}

// Service categories
$service_types = [
        'photography' => 'Photography',
        'music' => 'DJ & Music',
        'decoration' => 'Decoration',
        'catering' => 'Catering',
        'planning' => 'Event Planning'
];

// Booking statuses
$booking_statuses = [
        'pending' => 'Pending',
        'accepted' => 'Accepted',
        'rejected' => 'Rejected',
        'completed' => 'Completed',
        'cancelled' => 'Cancelled'
];

// Service messages
$service_messages = [
        'added' => 'Service added successfully!',
        'updated' => 'Service updated successfully!',
        'deleted' => 'Service deleted successfully!'
];

// Booking messages
$booking_messages = [
        'accepted' => 'Booking accepted successfully!',
        'rejected' => 'Booking rejected successfully!',
        'completed' => 'Booking completed successfully!',
        'conflict' => 'You already have an accepted or completed booking on this date. This request is still pending.',
        'error' => 'Unable to update this booking.'
];

$service_status = $_GET['service'] ?? '';
$booking_status = $_GET['booking'] ?? '';

?>

<!DOCTYPE html>
<html lang="en">

<head>

    <meta charset="utf-8">

    <meta name="viewport"
          content="width=device-width, initial-scale=1.0">

    <title>Provider Dashboard - The Event House</title>

    <link rel="stylesheet" href="style.css?v=10">

    <style>

        .dashboard-stats {
            display: grid;
            grid-template-columns: repeat(3, 1fr);
            gap: 18px;
            margin: 25px 0;
        }

        .dashboard-stat {
            background: #fffdf8;
            border: 1px solid #ded6c8;
            border-radius: 12px;
            padding: 22px;
        }

        .dashboard-stat span {
            color: #897567;
            font-size: 14px;
        }

        .dashboard-stat strong {
            display: block;
            color: #493427;
            font-size: 30px;
            margin-top: 8px;
        }

        .dashboard-message {
            background: #e4efe4;
            color: #28563b;
            padding: 14px;
            border-radius: 8px;
            margin: 15px 0;
        }

        .dashboard-error {
            background: #fce8e8;
            color: #a83232;
            padding: 14px;
            border-radius: 8px;
            margin: 15px 0;
        }

        .provider-page .booking-status {
            display: inline-block;
            padding: 7px 12px;
            border-radius: 20px;
            font-size: 12px;
            white-space: nowrap;
        }

        .provider-page .booking-status.status-pending {
            background: #f3e5c6;
            color: #987332;
        }

        .provider-page .booking-status.status-accepted {
            background: #e1eee3;
            color: #28563b;
        }

        .provider-page .booking-status.status-rejected {
            background: #f8e7e5;
            color: #a83232;
        }

        .provider-page .booking-status.status-completed {
            background: #e3ebf5;
            color: #345879;
        }

        .provider-page .booking-status.status-cancelled {
            background: #ece9e5;
            color: #746d66;
        }

        .booking-action {
            display: inline-block;
            margin: 4px 0;
        }

        .booking-action button {
            padding: 8px 12px;
            border-radius: 6px;
            cursor: pointer;
            border: 1px solid transparent;
        }

        .booking-action .accept-button {
            background: #e1eee3;
            color: #28563b;
            border-color: #b9d3bd;
        }

        .booking-action .reject-button {
            background: #f8e7e5;
            color: #a83232;
            border-color: #dfb8b3;
        }

        .booking-action .complete-button {
            background: #e3ebf5;
            color: #345879;
            border-color: #becfe2;
        }

        .delete-button {
            background: #f8e7e5;
            color: #9a3535;
            border: 1px solid #dfb8b3;
            padding: 8px 12px;
            border-radius: 6px;
            cursor: pointer;
        }

        .review-stats {
            grid-template-columns: repeat(2, minmax(0, 1fr));
        }

        .provider-review-card {
            border: 1px solid #ded6c8;
            border-radius: 14px;
            background: #fffdf8;
            padding: 24px;
            margin-top: 20px;
        }

        .provider-review-header {
            display: flex;
            justify-content: space-between;
            flex-wrap: wrap;
            gap: 12px;
        }

        .provider-review-header h3 {
            margin: 0 0 8px;
            color: #493427;
        }

        .provider-review-stars {
            color: #c7a35b;
            font-size: 24px;
            letter-spacing: 3px;
            white-space: nowrap;
        }

        .provider-review-stars .empty-star {
            color: #d9d2c7;
        }

        .provider-review-comment {
            white-space: pre-wrap;
            overflow-wrap: anywhere;
            line-height: 1.8;
        }

        .provider-review-date {
            font-size: 12px;
            color: #897567;
        }

        @media (max-width: 700px) {

            .dashboard-stats {
                grid-template-columns: 1fr;
            }

        }

    </style>

</head>

<body class="provider-page">

<div class="provider-layout">

    <!-- Sidebar -->

    <aside class="provider-sidebar">

        <a class="provider-brand" href="index.php">
            The Event<br>House
            <span>PROVIDER WORKSPACE</span>
        </a>

        <nav class="provider-nav"
             aria-label="Provider dashboard">

            <a href="#profile">
                My Profile
                <span aria-hidden="true">01</span>
            </a>

            <a href="#bookings">
                Booking Requests
                <span aria-hidden="true">02</span>
            </a>

            <a href="#services">
                My Services
                <span aria-hidden="true">03</span>
            </a>

            <a href="#reviews">
                Customer Reviews
                <span aria-hidden="true">04</span>
            </a>

        </nav>

        <a class="provider-home" href="index.php">
            &larr; Back to Home
        </a>

    </aside>

    <main class="provider-main">

        <!-- Dashboard Header -->

        <header class="provider-heading">

            <div>

                <p class="provider-kicker">
                    YOUR BUSINESS, IN ONE PLACE
                </p>

                <h1>Provider Dashboard</h1>

                <p>
                    Welcome, <?= e($provider['name']) ?>!
                </p>

                <p>
                    Manage your profile, services
                    and booking requests.
                </p>

            </div>

            <a class="provider-primary"
               href="addservice.php">

                + Add Service

            </a>

        </header>


        <!-- Dashboard Statistics -->

        <div class="dashboard-stats">

            <div class="dashboard-stat">
                <span>My Services</span>
                <strong><?= count($services) ?></strong>
            </div>

            <div class="dashboard-stat">
                <span>Total Bookings</span>
                <strong><?= count($bookings) ?></strong>
            </div>

            <div class="dashboard-stat">
                <span>Pending Requests</span>
                <strong><?= $pending_count ?></strong>
            </div>

        </div>


        <!-- Booking Requests -->

        <section class="provider-panel"
                 id="bookings"
                 aria-labelledby="bookings-title">

            <h2 id="bookings-title">
                Booking Requests
            </h2>

            <p>
                Manage booking requests from your clients.
            </p>

            <?php if (
                    is_string($booking_status) &&
                    isset($booking_messages[$booking_status])
            ): ?>

                <p role="status"
                   class="<?= in_array($booking_status, ['error', 'conflict'], true)
                           ? 'dashboard-error'
                           : 'dashboard-message' ?>">

                    <?= e($booking_messages[$booking_status]) ?>

                </p>

            <?php endif; ?>

            <div class="provider-table-scroll">

                <table>

                    <thead>

                    <tr>
                        <th>Client</th>
                        <th>Service</th>
                        <th>Event Date</th>
                        <th>Location</th>
                        <th>Price (ILS)</th>
                        <th>Status</th>
                        <th>Actions</th>
                    </tr>

                    </thead>

                    <tbody>

                    <?php if (empty($bookings)): ?>

                        <tr>
                            <td colspan="7">
                                You have no booking requests yet.
                            </td>
                        </tr>

                    <?php else: ?>

                        <?php foreach ($bookings as $booking): ?>

                            <tr>

                                <td>
                                    <?= e($booking['client_name']) ?>
                                </td>

                                <td>
                                    <?= e($booking['service_name']) ?>
                                </td>

                                <td>
                                    <?= e($booking['event_date']) ?>
                                </td>

                                <td>
                                    <?= e($booking['location']) ?>
                                </td>

                                <td>
                                    <?= number_format(
                                            (float) $booking['price'], 2
                                    ) ?>
                                </td>

                                <td>

                                    <span class="booking-status status-<?= e($booking['status']) ?>">

                                        <?= e(
                                                $booking_statuses[$booking['status']]
                                                ?? $booking['status']
                                        ) ?>

                                    </span>

                                </td>

                                <td>

                                    <a class="provider-text-link"
                                       href="bookingdetails.php?id=<?= (int) $booking['id'] ?>">
                                        View Details &rarr;
                                    </a>

                                    <?php if (
                                            $booking['status'] === 'pending'
                                    ): ?>

                                        <!-- Accept Booking -->

                                        <form
                                                class="booking-action"
                                                action="updatebooking.php"
                                                method="post"
                                                onsubmit="return confirm('Accept this booking?');">

                                            <input type="hidden"
                                                   name="booking_id"
                                                   value="<?= (int) $booking['id'] ?>">

                                            <input type="hidden"
                                                   name="csrf_token"
                                                   value="<?= e($_SESSION['booking_csrf']) ?>">

                                            <input type="hidden"
                                                   name="action"
                                                   value="accept">

                                            <button type="submit"
                                                    class="accept-button">
                                                Accept
                                            </button>

                                        </form>

                                        <!-- Reject Booking -->

                                        <form
                                                class="booking-action"
                                                action="updatebooking.php"
                                                method="post"
                                                onsubmit="return confirm('Reject this booking?');">

                                            <input type="hidden"
                                                   name="booking_id"
                                                   value="<?= (int) $booking['id'] ?>">

                                            <input type="hidden"
                                                   name="csrf_token"
                                                   value="<?= e($_SESSION['booking_csrf']) ?>">

                                            <input type="hidden"
                                                   name="action"
                                                   value="reject">

                                            <button type="submit"
                                                    class="reject-button">
                                                Reject
                                            </button>

                                        </form>

                                    <?php elseif (
                                            $booking['status'] === 'accepted'
                                            && $booking['event_date'] <= date('Y-m-d')
                                    ): ?>

                                        <!-- Complete Booking -->

                                        <form
                                                class="booking-action"
                                                action="updatebooking.php"
                                                method="post"
                                                onsubmit="return confirm('Mark this booking as completed?');">

                                            <input type="hidden"
                                                   name="booking_id"
                                                   value="<?= (int) $booking['id'] ?>">

                                            <input type="hidden"
                                                   name="csrf_token"
                                                   value="<?= e($_SESSION['booking_csrf']) ?>">

                                            <input type="hidden"
                                                   name="action"
                                                   value="complete">

                                            <button type="submit"
                                                    class="complete-button">
                                                Complete
                                            </button>

                                        </form>

                                    <?php endif; ?>

                                </td>

                            </tr>

                        <?php endforeach; ?>

                    <?php endif; ?>

                    </tbody>

                </table>

            </div>

        </section>


        <!-- My Profile -->

        <section class="provider-panel"
                 id="profile"
                 aria-labelledby="profile-title">

            <h2 id="profile-title">
                My Profile
            </h2>

            <article class="provider-profile-summary">

                <img src="images/photography.png"
                     alt="Provider profile illustration"
                     width="120"
                     height="120">

                <div>

                    <h3><?= e($provider['name']) ?></h3>

                    <p>
                        Email: <?= e($provider['email']) ?>
                    </p>

                    <p>Account Type: Provider</p>

                    <a class="provider-text-link"
                       href="editprofile.php">

                        Edit Profile &rarr;

                    </a>

                </div>

            </article>

        </section>


        <!-- My Services -->

        <section class="provider-panel"
                 id="services"
                 aria-labelledby="services-title">

            <h2 id="services-title">
                My Services
            </h2>

            <p>
                You have <?= count($services) ?> service(s).
            </p>

            <?php if (
                    is_string($service_status) &&
                    isset($service_messages[$service_status])
            ): ?>

                <p class="dashboard-message" role="status">

                    <?= e($service_messages[$service_status]) ?>

                </p>

            <?php endif; ?>

            <a class="provider-text-link"
               href="addservice.php">

                Add a new service &rarr;

            </a>

            <div class="provider-table-scroll">

                <table>

                    <thead>

                    <tr>
                        <th>Image</th>
                        <th>Service</th>
                        <th>Type</th>
                        <th>Description</th>
                        <th>Price (ILS)</th>
                        <th>Actions</th>
                    </tr>

                    </thead>

                    <tbody>

                    <?php if (empty($services)): ?>

                        <tr>
                            <td colspan="6">
                                You have not added any services yet.
                            </td>
                        </tr>

                    <?php else: ?>

                        <?php foreach ($services as $service): ?>

                            <tr>

                                <td>

                                    <?php if (
                                            !empty($service['service_image'])
                                    ): ?>

                                        <img
                                                src="<?= e($service['service_image']) ?>"
                                                alt="<?= e($service['service_name']) ?>"
                                                width="80"
                                                height="80"
                                                style="object-fit:cover;
                                                   border-radius:8px;">

                                    <?php else: ?>

                                        No image

                                    <?php endif; ?>

                                </td>

                                <td>
                                    <?= e($service['service_name']) ?>
                                </td>

                                <td>
                                    <?= e(
                                            $service_types[$service['service_type']]
                                            ?? $service['service_type']
                                    ) ?>
                                </td>

                                <td>
                                    <?= e($service['description']) ?>
                                </td>

                                <td>
                                    <?= number_format(
                                            (float) $service['price'], 2
                                    ) ?>
                                </td>

                                <td>

                                    <a class="provider-text-link"
                                       href="editservice.php?id=<?= (int) $service['id'] ?>">

                                        Edit &rarr;

                                    </a>

                                    <?php

                                    $has_bookings = false;

                                    foreach ($bookings as $booking) {

                                        if (
                                                (int) $booking['service_id']
                                                === (int) $service['id']
                                        ) {
                                            $has_bookings = true;
                                            break;
                                        }

                                    }

                                    ?>

                                    <?php if (!$has_bookings): ?>

                                        <form
                                                action="deleteservice.php"
                                                method="post"
                                                style="display:inline;"
                                                onsubmit="return confirm('Are you sure you want to delete this service?');">

                                            <input type="hidden"
                                                   name="id"
                                                   value="<?= (int) $service['id'] ?>">

                                            <input type="hidden"
                                                   name="csrf_token"
                                                   value="<?= e($_SESSION['service_csrf']) ?>">

                                            <button type="submit"
                                                    class="delete-button">

                                                Delete

                                            </button>

                                        </form>

                                    <?php else: ?>

                                        <button type="button"
                                                disabled
                                                title="This service has bookings">

                                            Delete

                                        </button>

                                    <?php endif; ?>

                                </td>

                            </tr>

                        <?php endforeach; ?>

                    <?php endif; ?>

                    </tbody>

                </table>

            </div>

        </section>


        <!-- Customer Reviews -->

        <section class="provider-panel"
                 id="reviews"
                 aria-labelledby="reviews-title">

            <h2 id="reviews-title">
                Customer Reviews
            </h2>

            <p>
                See feedback from clients who completed your services.
            </p>


            <!-- Review Statistics -->

            <div class="dashboard-stats review-stats">

                <div class="dashboard-stat">

                    <span>Average Rating</span>

                    <strong>

                        <?= $average_rating === null
                                ? 'Not rated yet'
                                : number_format($average_rating, 1) . ' / 5' ?>

                    </strong>

                </div>

                <div class="dashboard-stat">

                    <span>Total Reviews</span>

                    <strong><?= $review_count ?></strong>

                </div>

            </div>


            <!-- Display Customer Reviews -->

            <?php if (empty($reviews)): ?>

                <p>
                    You have not received any reviews yet.
                </p>

            <?php else: ?>

                <?php foreach ($reviews as $review): ?>

                    <article class="provider-review-card">

                        <div class="provider-review-header">

                            <div>

                                <h3>
                                    <?= e($review['client_name']) ?>
                                </h3>

                                <p>
                                    Service:
                                    <?= e($review['service_name']) ?>
                                </p>

                            </div>

                            <div>

                                <div class="provider-review-stars"
                                     aria-hidden="true">

                                    <?php for ($i = 1; $i <= 5; $i++): ?>

                                        <span class="<?= $i > (int) $review['rating']
                                                ? 'empty-star'
                                                : '' ?>">

                                            &#9733;

                                        </span>

                                    <?php endfor; ?>

                                </div>

                                <p>
                                    Rating:
                                    <?= (int) $review['rating'] ?> / 5
                                </p>

                            </div>

                        </div>


                        <!-- Review Comment -->

                        <p class="provider-review-comment"><?= e($review['comment']) ?></p>


                        <!-- Event Date -->

                        <p class="provider-review-date">

                            Event date:
                            <?= e($review['event_date']) ?>

                        </p>


                        <!-- Review Date -->

                        <p class="provider-review-date">

                            Reviewed on:

                            <?= e(
                                    date(
                                            'd M Y',
                                            strtotime($review['created_at'])
                                    )
                            ) ?>

                        </p>

                    </article>

                <?php endforeach; ?>

            <?php endif; ?>

        </section>

    </main>

</div>

</body>
</html>

<?php
require_once __DIR__ . '/config.php';

require_role(['client']);

date_default_timezone_set('Asia/Hebron');

header('Cache-Control: no-store');

// CSRF protection (same key used by cancelbooking.php)
if (empty($_SESSION['booking_csrf'])) {
    $_SESSION['booking_csrf'] =
            bin2hex(random_bytes(32));
}

$client_id = (int) $_SESSION['user_id'];


// Get client information
$stmt = db()->prepare(
        "SELECT id, name, email, role
     FROM users
     WHERE id = ?
     AND role = 'client'"
);

$stmt->execute([$client_id]);

$client = $stmt->fetch();

if (!$client) {

    header('Location: logout.php');
    exit;

}


// Get client bookings and review status
$stmt = db()->prepare(
        "SELECT
        b.id,
        b.service_id,
        b.phone,
        b.event_date,
        b.location,
        b.details,
        b.price,
        b.status,
        b.created_at,

        s.service_name,
        s.service_type,
        s.service_image,
        s.provider_id,

        u.name AS provider_name,

        r.id AS review_id,
        r.rating AS review_rating

     FROM bookings b

     INNER JOIN services s
        ON b.service_id = s.id

     INNER JOIN users u
        ON s.provider_id = u.id

     LEFT JOIN reviews r
        ON b.id = r.booking_id

     WHERE b.client_id = ?

     ORDER BY b.created_at DESC, b.id DESC"
);

$stmt->execute([$client_id]);

$bookings = $stmt->fetchAll();


// Get client reviews
$stmt = db()->prepare(
        "SELECT
        r.id,
        r.booking_id,
        r.rating,
        r.comment,
        r.created_at,

        b.event_date,

        s.service_name,
        s.provider_id,
        s.service_image,

        u.name AS provider_name

     FROM reviews r

     INNER JOIN bookings b
        ON r.booking_id = b.id

     INNER JOIN services s
        ON b.service_id = s.id

     INNER JOIN users u
        ON s.provider_id = u.id

     WHERE b.client_id = ?

     ORDER BY r.created_at DESC, r.id DESC"
);

$stmt->execute([$client_id]);

$reviews = $stmt->fetchAll();


// Contact messages and admin replies (matched by account email)
$messages_count = 0;
$replies_count = 0;

try {

    $stmt = db()->prepare(
            "SELECT COUNT(*)
         FROM contact_messages
         WHERE LOWER(email) = LOWER(?)"
    );

    $stmt->execute([$client['email']]);

    $messages_count = (int) $stmt->fetchColumn();

    $stmt = db()->prepare(
            "SELECT COUNT(*)
         FROM contact_replies r
         INNER JOIN contact_messages m
            ON m.id = r.message_id
         WHERE LOWER(m.email) = LOWER(?)"
    );

    $stmt->execute([$client['email']]);

    $replies_count = (int) $stmt->fetchColumn();

} catch (PDOException $ex) {

    error_log($ex->getMessage());

}


// Dashboard statistics
$pending_count = 0;
$accepted_count = 0;
$completed_count = 0;
$reviewable_count = 0;

foreach ($bookings as $booking) {

    if ($booking['status'] === 'pending') {
        $pending_count++;
    }

    if ($booking['status'] === 'accepted') {
        $accepted_count++;
    }

    if ($booking['status'] === 'completed') {

        $completed_count++;

        if (empty($booking['review_id'])) {
            $reviewable_count++;
        }
    }
}


// Booking status labels
$booking_statuses = [
        'pending' => 'Pending',
        'accepted' => 'Accepted',
        'rejected' => 'Rejected',
        'completed' => 'Completed',
        'cancelled' => 'Cancelled'
];


// Booking messages (shown after cancel / edit)
$booking_messages = [
        'cancelled' => 'Booking cancelled successfully!',
        'updated' => 'Booking updated successfully!',
        'error' => 'Unable to cancel this booking.'
];

$booking_status = $_GET['booking'] ?? '';

?>

<!DOCTYPE html>

<html lang="en">

<head>

    <meta charset="utf-8">

    <meta name="viewport"
          content="width=device-width, initial-scale=1.0">

    <title>Client Dashboard - The Event House</title>

    <link rel="stylesheet" href="style.css?v=12">

    <style>

        .dashboard-stats {
            display: grid;
            grid-template-columns: repeat(5, 1fr);
            gap: 15px;
            margin: 25px 0;
        }

        .dashboard-stat {
            background: #fffdf8;
            border: 1px solid #ded6c8;
            border-radius: 12px;
            padding: 20px;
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

        .client-page .booking-status {
            display: inline-block;
            padding: 7px 12px;
            border-radius: 20px;
            font-size: 12px;
            white-space: nowrap;
        }

        .client-page .booking-status.status-pending {
            background: #f3e5c6;
            color: #987332;
        }

        .client-page .booking-status.status-accepted {
            background: #e1eee3;
            color: #28563b;
        }

        .client-page .booking-status.status-rejected {
            background: #f8e7e5;
            color: #a83232;
        }

        .client-page .booking-status.status-completed {
            background: #e3ebf5;
            color: #345879;
        }

        .client-page .booking-status.status-cancelled {
            background: #ece9e5;
            color: #746d66;
        }

        /* Table: always scrollable so the Actions column is reachable */

        .client-page .provider-table-scroll {
            overflow-x: auto;
            -webkit-overflow-scrolling: touch;
        }

        .client-page .provider-table-scroll table {
            min-width: 920px;
        }

        .client-page .provider-table-scroll td {
            vertical-align: top;
        }

        /* Action buttons: stacked, one under the other */

        .booking-actions {
            display: flex;
            flex-direction: column;
            align-items: flex-start;
            gap: 8px;
            min-width: 150px;
        }

        .booking-actions form {
            margin: 0;
        }

        .booking-actions p {
            margin: 0;
        }

        .edit-booking-button {
            display: inline-block;
            background: #c7a35b;
            color: #203728;
            padding: 8px 14px;
            border-radius: 6px;
            text-decoration: none;
            font-size: 13px;
            font-weight: 600;
            white-space: nowrap;
        }

        .edit-booking-button:hover {
            background: #b6944e;
            color: #203728;
        }

        .cancel-booking-button {
            background: #f8e7e5;
            color: #a83232;
            border: 1px solid #dfb8b3;
            padding: 8px 14px;
            border-radius: 6px;
            cursor: pointer;
            font: inherit;
            font-size: 13px;
            white-space: nowrap;
        }

        .cancel-booking-button:hover {
            background: #a83232;
            color: #ffffff;
        }

        .client-info {
            background: #f5efe5;
            padding: 20px;
            border-radius: 10px;
            margin: 20px 0;
        }

        .client-info p {
            margin: 8px 0;
        }

        .booking-details {
            margin: 8px 0;
        }

        .booking-details summary {
            cursor: pointer;
        }

        .booking-details p {
            margin: 8px 0;
            overflow-wrap: anywhere;
        }

        .write-review-button {
            display: inline-block;
            background: #294333;
            color: #ffffff;
            padding: 9px 14px;
            border-radius: 7px;
            text-decoration: none;
            font-size: 12px;
            white-space: nowrap;
        }

        .write-review-button:hover {
            background: #3d6650;
            color: #ffffff;
        }

        .reviewed-label {
            display: inline-block;
            background: #e1eee3;
            color: #28563b;
            padding: 7px 12px;
            border-radius: 20px;
            font-size: 12px;
        }

        .client-review-card {
            background: #fffdf8;
            border: 1px solid #ded6c8;
            border-radius: 14px;
            padding: 25px;
            margin-top: 20px;
        }

        .client-review-header {
            display: flex;
            justify-content: space-between;
            align-items: flex-start;
            flex-wrap: wrap;
            gap: 20px;
        }

        .client-review-card h3 {
            color: #493427;
            margin: 0 0 8px;
        }

        .client-review-provider {
            color: #897567;
            font-size: 14px;
        }

        .client-review-stars {
            color: #c7a35b;
            font-size: 24px;
            letter-spacing: 3px;
            white-space: nowrap;
        }

        .client-review-stars .empty-star {
            color: #d9d2c7;
        }

        .client-review-rating {
            color: #967135;
            font-size: 14px;
            font-weight: bold;
        }

        .client-review-comment {
            color: #626862;
            line-height: 1.8;
            margin: 18px 0;
            white-space: pre-wrap;
            overflow-wrap: anywhere;
        }

        .client-review-date {
            font-size: 12px;
            color: #897567;
        }

        .review-reminder {
            background: #f5efe5;
            border: 1px solid #ded6c8;
            border-radius: 10px;
            padding: 18px;
            margin: 20px 0;
        }

        .client-messages-box {
            background: #f5efe5;
            border: 1px solid #ded6c8;
            border-radius: 10px;
            padding: 20px;
            margin: 20px 0;
        }

        .client-messages-box p {
            margin: 8px 0;
        }

        .client-messages-box .write-review-button {
            margin-top: 10px;
            font-size: 14px;
            padding: 11px 18px;
        }

        @media (max-width: 1100px) {
            .dashboard-stats {
                grid-template-columns: repeat(3, 1fr);
            }
        }

        @media (max-width: 800px) {
            .dashboard-stats {
                grid-template-columns: repeat(2, 1fr);
            }
        }

        @media (max-width: 500px) {
            .dashboard-stats {
                grid-template-columns: 1fr;
            }
        }

    </style>

</head>

<body class="provider-page client-page">

<div class="provider-layout">


    <!-- Client Sidebar -->

    <aside class="provider-sidebar">

        <a class="provider-brand" href="index.php">

            The Event<br>House

            <span>CLIENT WORKSPACE</span>

        </a>

        <nav class="provider-nav"
             aria-label="Client dashboard">

            <a href="#bookings">
                My Bookings
                <span aria-hidden="true">01</span>
            </a>

            <a href="#reviews">
                My Reviews
                <span aria-hidden="true">02</span>
            </a>

            <a href="services.php">
                Browse Services
                <span aria-hidden="true">03</span>
            </a>

            <a href="professionals.php">
                Browse Professionals
                <span aria-hidden="true">04</span>
            </a>

            <a href="my_messages.php">
                My Messages
                <span aria-hidden="true">05</span>
            </a>

            <a href="#profile">
                My Profile
                <span aria-hidden="true">06</span>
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
                    YOUR NEXT CELEBRATION STARTS HERE
                </p>

                <h1>Client Dashboard</h1>

                <p>
                    Welcome, <?= e($client['name']) ?>!
                </p>

                <p>
                    View your bookings, explore services
                    and read your reviews.
                </p>

            </div>

            <a class="provider-primary"
               href="professionals.php">

                Request a Booking &rarr;

            </a>

        </header>


        <!-- Dashboard Statistics -->

        <div class="dashboard-stats">

            <div class="dashboard-stat">
                <span>Total Bookings</span>
                <strong><?= count($bookings) ?></strong>
            </div>

            <div class="dashboard-stat">
                <span>Pending</span>
                <strong><?= $pending_count ?></strong>
            </div>

            <div class="dashboard-stat">
                <span>Accepted</span>
                <strong><?= $accepted_count ?></strong>
            </div>

            <div class="dashboard-stat">
                <span>Completed</span>
                <strong><?= $completed_count ?></strong>
            </div>

            <div class="dashboard-stat">
                <span>My Reviews</span>
                <strong><?= count($reviews) ?></strong>
            </div>

        </div>


        <!-- Review Reminder -->

        <?php if ($reviewable_count > 0): ?>

            <div class="review-reminder">

                <strong>
                    Share your experience!
                </strong>

                <p>
                    You have <?= $reviewable_count ?>
                    completed booking(s) waiting for a review.
                </p>

                <a class="write-review-button"
                   href="addreview.php">

                    Write a Review &rarr;

                </a>

            </div>

        <?php endif; ?>


        <!-- My Bookings -->

        <section class="provider-panel"
                 id="bookings"
                 aria-labelledby="bookings-title">

            <h2 id="bookings-title">
                My Bookings
            </h2>

            <p>
                Track and manage your booking requests.
            </p>


            <!-- Booking Messages -->

            <?php if (
                    is_string($booking_status) &&
                    isset($booking_messages[$booking_status])
            ): ?>

                <p role="status"
                   class="<?= $booking_status === 'error'
                           ? 'dashboard-error'
                           : 'dashboard-message' ?>">

                    <?= e($booking_messages[$booking_status]) ?>

                </p>

            <?php endif; ?>


            <div class="provider-table-scroll">

                <table>

                    <thead>

                    <tr>
                        <th>Professional</th>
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

                                You have not made any bookings yet.

                                <a class="provider-text-link"
                                   href="professionals.php">

                                    Browse Professionals &rarr;

                                </a>

                            </td>

                        </tr>

                    <?php else: ?>

                        <?php foreach ($bookings as $booking): ?>

                            <tr>

                                <!-- Professional -->

                                <td>

                                    <a class="provider-text-link"
                                       href="professional-profile.php?id=<?= (int) $booking['provider_id'] ?>">

                                        <?= e($booking['provider_name']) ?>

                                    </a>

                                </td>


                                <!-- Service -->

                                <td>
                                    <?= e($booking['service_name']) ?>
                                </td>


                                <!-- Event Date -->

                                <td>
                                    <?= e($booking['event_date']) ?>
                                </td>


                                <!-- Location -->

                                <td>
                                    <?= e($booking['location']) ?>
                                </td>


                                <!-- Price -->

                                <td>
                                    <?= number_format(
                                            (float) $booking['price'], 2
                                    ) ?>
                                </td>


                                <!-- Status -->

                                <td>

                                    <span class="booking-status status-<?= e($booking['status']) ?>">

                                        <?= e(
                                                $booking_statuses[$booking['status']]
                                                ?? $booking['status']
                                        ) ?>

                                    </span>

                                </td>


                                <!-- Actions -->

                                <td>

                                    <div class="booking-actions">

                                        <a class="provider-text-link"
                                           href="bookingdetails.php?id=<?= (int) $booking['id'] ?>">
                                            View Details &rarr;
                                        </a>


                                        <?php if ($booking['status'] === 'pending'): ?>

                                            <!-- Edit Booking (date, location, details) -->

                                            <a class="edit-booking-button"
                                               href="editbooking.php?id=<?= (int) $booking['id'] ?>">

                                                Edit Booking

                                            </a>


                                            <!-- Cancel Booking -->

                                            <form action="cancelbooking.php"
                                                  method="post"
                                                  onsubmit="return confirm('Are you sure you want to cancel this booking?');">

                                                <input type="hidden"
                                                       name="booking_id"
                                                       value="<?= (int) $booking['id'] ?>">

                                                <input type="hidden"
                                                       name="csrf_token"
                                                       value="<?= e($_SESSION['booking_csrf']) ?>">

                                                <button type="submit"
                                                        class="cancel-booking-button">

                                                    Cancel Booking

                                                </button>

                                            </form>


                                        <?php elseif ($booking['status'] === 'completed'): ?>

                                            <!-- Completed Booking -->

                                            <?php if (empty($booking['review_id'])): ?>

                                                <a class="write-review-button"
                                                   href="addreview.php?booking_id=<?= (int) $booking['id'] ?>">

                                                    Write a Review

                                                </a>

                                            <?php else: ?>

                                                <span class="reviewed-label">
                                                    &#10003; Reviewed
                                                </span>

                                                <p class="client-review-rating">
                                                    <?= (int) $booking['review_rating'] ?>/5
                                                </p>

                                            <?php endif; ?>

                                        <?php endif; ?>

                                    </div>

                                </td>

                            </tr>

                        <?php endforeach; ?>

                    <?php endif; ?>

                    </tbody>

                </table>

            </div>

        </section>


        <!-- My Reviews -->

        <section class="provider-panel"
                 id="reviews"
                 aria-labelledby="reviews-title">

            <h2 id="reviews-title">
                My Reviews
            </h2>

            <p>
                You have written <?= count($reviews) ?> review(s).
            </p>


            <?php if (empty($reviews)): ?>

                <p>
                    You have not written any reviews yet.
                </p>

                <?php if ($reviewable_count > 0): ?>

                    <a class="write-review-button"
                       href="addreview.php">

                        Write Your First Review &rarr;

                    </a>

                <?php endif; ?>


            <?php else: ?>


                <?php foreach ($reviews as $review): ?>

                    <article class="client-review-card">

                        <div class="client-review-header">

                            <div>

                                <h3>
                                    <?= e($review['service_name']) ?>
                                </h3>

                                <p class="client-review-provider">

                                    Provided by:

                                    <a href="professional-profile.php?id=<?= (int) $review['provider_id'] ?>">
                                        <?= e($review['provider_name']) ?>
                                    </a>

                                </p>

                            </div>


                            <!-- Display Rating Stars -->

                            <div>

                                <div class="client-review-stars"
                                     aria-label="<?= (int) $review['rating'] ?> out of 5 stars">

                                    <?php for ($i = 1; $i <= 5; $i++): ?>

                                        <?php if ($i <= (int) $review['rating']): ?>

                                            <span aria-hidden="true">&#9733;</span>

                                        <?php else: ?>

                                            <span class="empty-star" aria-hidden="true">&#9733;</span>

                                        <?php endif; ?>

                                    <?php endfor; ?>

                                </div>

                                <p class="client-review-rating">
                                    <?= (int) $review['rating'] ?> / 5
                                </p>

                            </div>

                        </div>


                        <!-- Review Comment -->

                        <p class="client-review-comment"><?= e($review['comment']) ?></p>


                        <!-- Review Date -->

                        <p class="client-review-date">

                            Event date:

                            <?= e($review['event_date']) ?>

                        </p>

                        <p class="client-review-date">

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


        <!-- My Messages -->

        <section class="provider-panel"
                 id="messages"
                 aria-labelledby="messages-title">

            <h2 id="messages-title">
                My Messages
            </h2>

            <p>
                Messages you sent to The Event House team
                and their replies.
            </p>

            <div class="client-messages-box">

                <p>
                    <strong>Messages sent:</strong>
                    <?= $messages_count ?>
                </p>

                <p>
                    <strong>Replies received:</strong>
                    <?= $replies_count ?>
                </p>

                <a class="write-review-button"
                   href="my_messages.php">

                    Open My Messages &rarr;

                </a>

                <a class="write-review-button"
                   href="contact.php">

                    Send a New Message

                </a>

            </div>

        </section>


        <!-- My Profile -->

        <section class="provider-panel"
                 id="profile"
                 aria-labelledby="profile-title">

            <h2 id="profile-title">
                My Profile
            </h2>

            <div class="client-info">

                <p>
                    <strong>Name:</strong>
                    <?= e($client['name']) ?>
                </p>

                <p>
                    <strong>Email:</strong>
                    <?= e($client['email']) ?>
                </p>

                <p>
                    <strong>Account Type:</strong>
                    Client
                </p>
                <p style="margin-top: 20px;">
                    <a href="editprofile.php"
                       style="display: inline-block;
              background: #264636;
              color: white;
              padding: 12px 24px;
              border-radius: 8px;
              text-decoration: none;
              font-weight: 600;">
                        Edit Profile &rarr;
                    </a>
                </p>

            </div>

        </section>

    </main>

</div>

</body>

</html>
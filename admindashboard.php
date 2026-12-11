<?php
require_once __DIR__ . '/config.php';

require_role(['admin']);

header('Cache-Control: no-store');

$pdo = db();

$admin_id = (int) $_SESSION['user_id'];

// Verify administrator account
$stmt = $pdo->prepare(
        "SELECT id, name, email
     FROM users
     WHERE id = ? AND role = 'admin'"
);

$stmt->execute([$admin_id]);

$admin = $stmt->fetch();

if (!$admin) {
    header('Location: logout.php');
    exit;
}

// CSRF protection
if (empty($_SESSION['admin_csrf'])) {
    $_SESSION['admin_csrf'] =
            bin2hex(random_bytes(32));
}

// Handle admin actions
if ($_SERVER['REQUEST_METHOD'] === 'POST') {

    $token = $_POST['csrf_token'] ?? '';

    if (
            !is_string($token) ||
            !hash_equals($_SESSION['admin_csrf'], $token)
    ) {
        http_response_code(403);
        exit('Invalid security token.');
    }

    $action = $_POST['action'] ?? '';

    $id = filter_input(
            INPUT_POST,
            'id',
            FILTER_VALIDATE_INT
    );

    if (!$id || $id < 1) {
        http_response_code(400);
        exit('Invalid ID.');
    }

    $message = 'error';
    $section = 'overview';

    try {

        // Approve service
        if ($action === 'approve_service') {

            $section = 'services';

            $stmt = $pdo->prepare(
                    "UPDATE services
                 SET status = 'approved'
                 WHERE id = ? AND status = 'pending'"
            );

            $stmt->execute([$id]);

            if ($stmt->rowCount() > 0) {
                $message = 'service_approved';
            }

        }

        // Reject service
        elseif ($action === 'reject_service') {

            $section = 'services';

            $stmt = $pdo->prepare(
                    "UPDATE services
                 SET status = 'rejected'
                 WHERE id = ? AND status = 'pending'"
            );

            $stmt->execute([$id]);

            if ($stmt->rowCount() > 0) {
                $message = 'service_rejected';
            }

        }

        // Cancel booking
        elseif ($action === 'cancel_booking') {

            $section = 'bookings';

            $stmt = $pdo->prepare(
                    "UPDATE bookings
                 SET status = 'cancelled'
                 WHERE id = ?
                 AND status IN ('pending', 'accepted')"
            );

            $stmt->execute([$id]);

            if ($stmt->rowCount() > 0) {
                $message = 'booking_cancelled';
            }

        }

        // Delete review
        elseif ($action === 'delete_review') {

            $section = 'reviews';

            $stmt = $pdo->prepare(
                    "DELETE FROM reviews
                 WHERE id = ?"
            );

            $stmt->execute([$id]);

            if ($stmt->rowCount() > 0) {
                $message = 'review_deleted';
            }

        }

        else {
            http_response_code(400);
            exit('Invalid action.');
        }

    } catch (PDOException $ex) {

        error_log($ex->getMessage());

        $message = 'error';
    }

    header(
            'Location: admindashboard.php?message='
            . urlencode($message)
            . '#'
            . $section
    );

    exit;
}


// Get all registered users
$users = $pdo->query(
        "SELECT id, name, email, role, created_at
     FROM users
     ORDER BY id DESC"
)->fetchAll();


// Get all providers
$providers = $pdo->query(
        "SELECT
        u.id,
        u.name,
        u.email,
        u.created_at,

        COUNT(s.id) AS service_count

     FROM users u

     LEFT JOIN services s
        ON u.id = s.provider_id

     WHERE u.role = 'provider'

     GROUP BY
        u.id,
        u.name,
        u.email,
        u.created_at

     ORDER BY u.id DESC"
)->fetchAll();


// Get all services
$services = $pdo->query(
        "SELECT
        s.id,
        s.service_name,
        s.service_type,
        s.description,
        s.price,
        s.service_image,
        s.provider_id,
        s.status,

        u.name AS provider_name

     FROM services s

     INNER JOIN users u
        ON s.provider_id = u.id

     ORDER BY s.id DESC"
)->fetchAll();


// Get all bookings
$bookings = $pdo->query(
        "SELECT
        b.id,
        b.phone,
        b.event_date,
        b.location,
        b.details,
        b.price,
        b.status,
        b.created_at,

        s.service_name,

        c.name AS client_name,
        c.email AS client_email,

        p.name AS provider_name

     FROM bookings b

     INNER JOIN services s
        ON b.service_id = s.id

     INNER JOIN users c
        ON b.client_id = c.id

     INNER JOIN users p
        ON s.provider_id = p.id

     ORDER BY b.id DESC"
)->fetchAll();


// Get all reviews
$reviews = $pdo->query(
        "SELECT
        r.id,
        r.booking_id,
        r.rating,
        r.comment,
        r.created_at,

        s.service_name,

        c.name AS client_name,

        p.name AS provider_name

     FROM reviews r

     INNER JOIN bookings b
        ON r.booking_id = b.id

     INNER JOIN services s
        ON b.service_id = s.id

     INNER JOIN users c
        ON b.client_id = c.id

     INNER JOIN users p
        ON s.provider_id = p.id

     ORDER BY r.id DESC"
)->fetchAll();


// Dashboard statistics
$total_users = count($users);
$total_providers = count($providers);
$total_services = count($services);
$total_bookings = count($bookings);
$total_reviews = count($reviews);

$total_clients = 0;
$total_admins = 0;

foreach ($users as $user) {

    if ($user['role'] === 'client') {
        $total_clients++;
    }

    if ($user['role'] === 'admin') {
        $total_admins++;
    }

}


// Average rating
$average_rating = $total_reviews > 0
        ? array_sum(array_column($reviews, 'rating'))
        / $total_reviews
        : null;


// Booking statistics
$booking_counts = [

        'pending' => 0,

        'accepted' => 0,

        'rejected' => 0,

        'completed' => 0,

        'cancelled' => 0

];

foreach ($bookings as $booking) {

    if (isset($booking_counts[$booking['status']])) {

        $booking_counts[$booking['status']]++;

    }

}


// Unread client messages
$unread_messages = 0;

try {
    $unread_messages = (int) $pdo->query(
            "SELECT COUNT(*) FROM contact_messages WHERE status = 'unread'"
    )->fetchColumn();
} catch (PDOException $ex) {
    error_log($ex->getMessage());
}


// Service categories
$categories = [

        'photography' => 'Photography',

        'music' => 'DJ & Music',

        'decoration' => 'Decoration',

        'catering' => 'Catering',

        'planning' => 'Event Planning'

];


// Success and error messages
$messages = [

        'booking_cancelled' =>
                'Booking cancelled successfully!',

        'review_deleted' =>
                'Review deleted successfully!',

        'service_approved' =>
                'Service approved successfully!',

        'service_rejected' =>
                'Service rejected successfully!',

        'error' =>
                'Unable to complete this action.'

];

$message = $_GET['message'] ?? '';


// User management messages
$user_success = $_SESSION['admin_user_message'] ?? '';

$user_error = $_SESSION['admin_user_error'] ?? '';

unset(
        $_SESSION['admin_user_message'],
        $_SESSION['admin_user_error']
);

?>

<!DOCTYPE html>
<html lang="en">

<head>

    <meta charset="utf-8">

    <meta name="viewport"
          content="width=device-width, initial-scale=1.0">

    <title>Admin Dashboard - The Event House</title>

    <link rel="stylesheet" href="style.css?v=19">

    <style>

        .admin-extra-stats {
            display: grid;
            grid-template-columns:
                repeat(4, minmax(0, 1fr));
            gap: 18px;
            margin: 30px 0;
        }

        .admin-stat-card {
            padding: 22px;
            border: 1px solid #ded6c8;
            border-radius: 12px;
            background: #fffdf8;
        }

        .admin-stat-card span {
            display: block;
            color: #897567;
            font-size: 13px;
        }

        .admin-stat-card strong {
            display: block;
            color: #493427;
            font-size: 30px;
            margin-top: 10px;
        }

        .admin-success {
            padding: 15px 20px;
            background: #e1eee3;
            color: #28563b;
            border-radius: 10px;
            margin: 20px 0;
        }

        .admin-error {
            padding: 15px 20px;
            background: #f8e7e5;
            color: #a83232;
            border-radius: 10px;
            margin: 20px 0;
        }

        .admin-page .booking-status {
            display: inline-block;
            padding: 7px 12px;
            border-radius: 20px;
            font-size: 12px;
            white-space: nowrap;
        }

        .admin-page .status-pending {
            background: #f3e5c6;
            color: #987332;
        }

        .admin-page .status-accepted {
            background: #e1eee3;
            color: #28563b;
        }

        .admin-page .status-rejected {
            background: #f8e7e5;
            color: #a83232;
        }

        .admin-page .status-completed {
            background: #e3ebf5;
            color: #345879;
        }

        .admin-page .status-cancelled {
            background: #ece9e5;
            color: #746d66;
        }

        .admin-role {
            display: inline-block;
            padding: 6px 12px;
            border-radius: 20px;
            font-size: 12px;
            text-transform: capitalize;
        }

        .admin-role-client {
            background: #e3ebf5;
            color: #345879;
        }

        .admin-role-provider {
            background: #e1eee3;
            color: #28563b;
        }

        .admin-role-admin {
            background: #f3e5c6;
            color: #987332;
        }

        .admin-page .admin-danger-button {
            padding: 8px 12px;
            background: #f8e7e5;
            border: 1px solid #dfb8b3;
            border-radius: 6px;
            color: #a83232;
            cursor: pointer;
            white-space: nowrap;
            font-size: 13px;
        }

        .admin-page .admin-danger-button:hover {
            background: #f1d6d3;
        }

        .admin-page .admin-edit-button {
            display: inline-block;
            padding: 8px 14px;
            border: 1px solid #c4d7c7;
            background: #e1eee3;
            color: #28563b;
            border-radius: 6px;
            text-decoration: none;
            font-size: 13px;
            white-space: nowrap;
        }

        .admin-page .admin-edit-button:hover {
            background: #d0e4d4;
        }

        .admin-user-actions {
            display: flex;
            flex-wrap: wrap;
            align-items: center;
            gap: 7px;
            min-width: 130px;
        }

        .admin-user-actions form {
            margin: 0;
        }

        .admin-protected-account {
            font-size: 12px;
            color: #897567;
            white-space: nowrap;
        }

        .admin-service-image {
            width: 75px;
            height: 75px;
            object-fit: cover;
            border-radius: 8px;
        }

        .admin-review-stars {
            color: #c7a35b;
            font-size: 18px;
            white-space: nowrap;
        }

        .admin-review-stars .empty-star {
            color: #d9d2c7;
        }

        .admin-booking-overview {
            display: grid;
            gap: 18px;
            padding: 24px;
            background: #fffdf8;
            border: 1px solid #ded6c8;
            border-radius: 12px;
            margin: 20px 0;
        }

        .admin-chart-row {
            display: grid;
            grid-template-columns: 95px 1fr 35px;
            gap: 15px;
            align-items: center;
        }

        .admin-chart-track {
            height: 10px;
            border-radius: 20px;
            background: #eee8df;
            overflow: hidden;
        }

        .admin-chart-fill {
            height: 100%;
            border-radius: 20px;
        }

        .admin-chart-fill.status-pending {
            background: #c7a35b;
        }

        .admin-chart-fill.status-accepted {
            background: #7b9e87;
        }

        .admin-chart-fill.status-completed {
            background: #91aac5;
        }

        .admin-chart-fill.status-rejected {
            background: #cd938d;
        }

        .admin-chart-fill.status-cancelled {
            background: #b5aea4;
        }

        .admin-page .admin-table-scroll {
            overflow-x: auto;
        }

        .admin-page table td {
            vertical-align: middle;
            overflow-wrap: anywhere;
        }

        .admin-page .admin-panel {
            scroll-margin-top: 30px;
        }

        .admin-details {
            min-width: 140px;
            font-size: 13px;
        }

        .admin-details summary {
            cursor: pointer;
            color: #294333;
            font-weight: 600;
            margin-bottom: 8px;
        }

        .admin-empty {
            text-align: center;
            color: #897567;
            padding: 25px;
        }

        .admin-logout {
            margin-inline-start: 15px;
        }

        @media (max-width: 900px) {

            .admin-extra-stats {
                grid-template-columns:
                    repeat(2, minmax(0, 1fr));
            }

        }

        @media (max-width: 500px) {

            .admin-extra-stats {
                grid-template-columns: 1fr;
            }

            .admin-chart-row {
                grid-template-columns: 80px 1fr 25px;
                gap: 8px;
            }

        }


        .admin-page .admin-add-service-button {
            display: inline-block;
            padding: 11px 18px;
            background: #493226;
            color: #fff;
            border-radius: 6px;
            text-decoration: none;
            font-weight: 600;
        }
        .admin-page .admin-add-service-button:hover {
            background: #62483a;
        }
        .admin-page .admin-service-actions {
            margin-bottom: 8px;
        }
        .admin-page .admin-service-actions a {
            display: inline-block;
            text-decoration: none;
        }

    </style>

</head>

<body class="admin-page">


<!-- Admin Header -->

<header class="admin-header">

    <a class="admin-brand" href="index.php">

        The Event House

    </a>

    <div>

        <h1>Admin Dashboard</h1>

        <a href="index.php">

            Back to Website &rarr;

        </a>

        <a class="admin-logout"
           href="logout.php">

            Logout

        </a>

    </div>

</header>


<main class="admin-main" id="overview">


    <!-- Welcome Section -->

    <div class="admin-welcome">

        <header class="admin-welcome-copy">

            <p class="admin-eyebrow">

                THE EVENT HOUSE / ADMIN WORKSPACE

            </p>

            <h2>

                A little order.<br>
                <em>A lot of possibility.</em>

            </h2>

            <p>

                Welcome,
                <strong><?= e($admin['name']) ?></strong>!

            </p>

            <p>

                Manage the people, services and
                celebrations behind The Event House.

            </p>

            <a href="#bookings">

                View booking requests &rarr;

            </a>

        </header>


        <!-- Main Statistics -->

        <div class="admin-welcome-stats">

            <p>

                AT A GLANCE

                <span>Live statistics</span>

            </p>

            <dl>

                <div>
                    <dt>Users</dt>
                    <dd><?= $total_users ?></dd>
                </div>

                <div>
                    <dt>Providers</dt>
                    <dd><?= $total_providers ?></dd>
                </div>

                <div>
                    <dt>Services</dt>
                    <dd><?= $total_services ?></dd>
                </div>

                <div>
                    <dt>Bookings</dt>
                    <dd><?= $total_bookings ?></dd>
                </div>

            </dl>

        </div>

    </div>


    <!-- Additional Statistics -->

    <div class="admin-extra-stats">

        <div class="admin-stat-card">

            <span>Registered Clients</span>

            <strong><?= $total_clients ?></strong>

        </div>

        <div class="admin-stat-card">

            <span>Pending Bookings</span>

            <strong>
                <?= $booking_counts['pending'] ?>
            </strong>

        </div>

        <div class="admin-stat-card">

            <span>Total Reviews</span>

            <strong><?= $total_reviews ?></strong>

        </div>

        <div class="admin-stat-card">

            <span>Average Rating</span>

            <strong>

                <?= $average_rating === null
                        ? 'N/A'
                        : number_format(
                                $average_rating,
                                1
                        ) . '/5' ?>

            </strong>

        </div>

    </div>


    <!-- General Admin Messages -->

    <?php if (
            is_string($message) &&
            isset($messages[$message])
    ): ?>

        <p role="status"
           class="<?= $message === 'error'
                   ? 'admin-error'
                   : 'admin-success' ?>">

            <?= e($messages[$message]) ?>

        </p>

    <?php endif; ?>


    <!-- Admin Navigation -->

    <div class="admin-navigation-heading">

        <h2>Your workspace</h2>

        <p>Choose an area to manage.</p>

    </div>

    <nav class="admin-shortcuts"
         aria-label="Admin dashboard sections">


        <!-- Users -->

        <a href="#users">

            <svg viewBox="0 0 24 24"
                 fill="none"
                 stroke="currentColor"
                 stroke-width="1.5"
                 aria-hidden="true">

                <circle cx="12" cy="8" r="3"/>

                <path d="M6 21v-3a6 6 0 0 1 12 0v3"/>

            </svg>

            <strong>Users</strong>

            <span>Accounts &amp; access</span>

            <span class="shortcut-arrow"
                  aria-hidden="true">&nearr;</span>

        </a>


        <!-- Providers -->

        <a href="#providers">

            <svg viewBox="0 0 24 24"
                 fill="none"
                 stroke="currentColor"
                 stroke-width="1.5"
                 aria-hidden="true">

                <path d="M4 10h16v11H4ZM3 10l2-7h14l2 7M9 21v-7h6v7"/>

            </svg>

            <strong>Providers</strong>

            <span>Local professionals</span>

            <span class="shortcut-arrow"
                  aria-hidden="true">&nearr;</span>

        </a>


        <!-- Services -->

        <a href="#services">

            <svg viewBox="0 0 24 24"
                 fill="none"
                 stroke="currentColor"
                 stroke-width="1.5"
                 aria-hidden="true">

                <rect x="3" y="7"
                      width="18" height="14" rx="2"/>

                <path d="M8 7V3h8v4M3 13h18"/>

            </svg>

            <strong>Services</strong>

            <span>The service collection</span>

            <span class="shortcut-arrow"
                  aria-hidden="true">&nearr;</span>

        </a>


        <!-- Bookings -->

        <a href="#bookings">

            <svg viewBox="0 0 24 24"
                 fill="none"
                 stroke="currentColor"
                 stroke-width="1.5"
                 aria-hidden="true">

                <rect x="3" y="5"
                      width="18" height="16" rx="2"/>

                <path d="M7 2v6M17 2v6M3 11h18"/>

            </svg>

            <strong>Bookings</strong>

            <span>Requests &amp; status</span>

            <span class="shortcut-arrow"
                  aria-hidden="true">&nearr;</span>

        </a>


        <!-- Reviews -->

        <a href="#reviews">

            <svg viewBox="0 0 24 24"
                 fill="none"
                 stroke="currentColor"
                 stroke-width="1.5"
                 aria-hidden="true">

                <path d="m12 3 3 6 6 1-4.5 4.5 1 6.5-5.5-3-5.5 3 1-6.5L3 10l6-1Z"/>

            </svg>

            <strong>Reviews</strong>

            <span>Customer feedback</span>

            <span class="shortcut-arrow"
                  aria-hidden="true">&nearr;</span>

        </a>


        <!-- Content -->

        <a href="#content">

            <svg viewBox="0 0 24 24"
                 fill="none"
                 stroke="currentColor"
                 stroke-width="1.5"
                 aria-hidden="true">

                <rect x="4" y="3"
                      width="16" height="18" rx="2"/>

                <path d="M8 8h8M8 12h8M8 16h5"/>

            </svg>

            <strong>Content</strong>

            <span>Your website stories</span>

            <span class="shortcut-arrow"
                  aria-hidden="true">&nearr;</span>

        </a>


        <!-- Messages -->

        <a href="admin_messages.php">

            <svg viewBox="0 0 24 24"
                 fill="none"
                 stroke="currentColor"
                 stroke-width="1.5"
                 aria-hidden="true">

                <rect x="3" y="5"
                      width="18" height="14" rx="2"/>

                <path d="m3 7 9 6 9-6"/>

            </svg>

            <strong>Messages</strong>

            <span>Client inquiries<?= $unread_messages > 0 ? ' (' . $unread_messages . ' new)' : '' ?></span>

            <span class="shortcut-arrow"
                  aria-hidden="true">&nearr;</span>

        </a>

    </nav>


    <!-- Booking Overview -->

    <section class="admin-panel">

        <h2>Booking Overview</h2>

        <p>Current booking status distribution.</p>

        <div class="admin-booking-overview">

            <?php foreach (
                    $booking_counts as $status => $count
            ): ?>

                <?php

                $percentage = $total_bookings > 0
                        ? ($count / $total_bookings) * 100
                        : 0;

                ?>

                <div class="admin-chart-row">

                    <span>

                        <?= e(ucfirst($status)) ?>

                    </span>

                    <div class="admin-chart-track">

                        <div
                                class="admin-chart-fill status-<?= e($status) ?>"
                                style="width: <?= $percentage ?>%">

                        </div>

                    </div>

                    <strong><?= $count ?></strong>

                </div>

            <?php endforeach; ?>

        </div>

    </section>


    <!-- Manage Users -->

    <section class="admin-panel" id="users">

        <h2>Manage Users</h2>

        <p>

            <?= $total_users ?> registered account(s).

            <?= $total_admins ?> administrator(s).

        </p>


        <!-- User Success Message -->

        <?php if ($user_success !== ''): ?>

            <p class="admin-success"
               role="status">

                <?= e($user_success) ?>

            </p>

        <?php endif; ?>


        <!-- User Error Message -->

        <?php if ($user_error !== ''): ?>

            <p class="admin-error"
               role="alert">

                <?= e($user_error) ?>

            </p>

        <?php endif; ?>


        <div class="admin-table-scroll">

            <table>

                <thead>

                <tr>

                    <th>ID</th>

                    <th>Name</th>

                    <th>Email</th>

                    <th>Role</th>

                    <th>Joined</th>

                    <th>Actions</th>

                </tr>

                </thead>

                <tbody>

                <?php if (empty($users)): ?>

                    <tr>

                        <td colspan="6"
                            class="admin-empty">

                            No users found.

                        </td>

                    </tr>

                <?php else: ?>

                    <?php foreach ($users as $user): ?>

                        <tr>

                            <td>

                                <?= (int) $user['id'] ?>

                            </td>

                            <td>

                                <?= e($user['name']) ?>

                            </td>

                            <td>

                                <?= e($user['email']) ?>

                            </td>

                            <td>

                                <span class="admin-role admin-role-<?= e($user['role']) ?>">

                                    <?= e(
                                            ucfirst($user['role'])
                                    ) ?>

                                </span>

                            </td>

                            <td>

                                <?= e(
                                        substr(
                                                $user['created_at'],
                                                0,
                                                10
                                        )
                                ) ?>

                            </td>

                            <td>

                                <?php if (
                                        $user['role'] === 'admin'
                                ): ?>

                                    <span class="admin-protected-account">

                                        <?= (int) $user['id'] === $admin_id
                                                ? 'Current account'
                                                : 'Protected account' ?>

                                    </span>

                                <?php else: ?>

                                    <div class="admin-user-actions">


                                        <!-- Edit User -->

                                        <a class="admin-edit-button"
                                           href="adminedituser.php?id=<?= (int) $user['id'] ?>">

                                            Edit

                                        </a>


                                        <!-- Delete User -->

                                        <form
                                                action="admindeleteuser.php"
                                                method="post"
                                                onsubmit="return confirm('Are you sure you want to delete this user?');">

                                            <input
                                                    type="hidden"
                                                    name="csrf_token"
                                                    value="<?= e($_SESSION['admin_csrf']) ?>">

                                            <input
                                                    type="hidden"
                                                    name="id"
                                                    value="<?= (int) $user['id'] ?>">

                                            <button
                                                    type="submit"
                                                    class="admin-danger-button">

                                                Delete

                                            </button>

                                        </form>


                                        <!-- Provider Profile -->

                                        <?php if (
                                                $user['role'] === 'provider'
                                        ): ?>

                                            <a href="professional-profile.php?id=<?= (int) $user['id'] ?>">

                                                View Profile &rarr;

                                            </a>

                                        <?php endif; ?>

                                    </div>

                                <?php endif; ?>

                            </td>

                        </tr>

                    <?php endforeach; ?>

                <?php endif; ?>

                </tbody>

            </table>

        </div>

    </section>


    <!-- Manage Providers -->

    <section class="admin-panel" id="providers">

        <h2>Manage Providers</h2>

        <p>

            <?= $total_providers ?>
            registered provider(s).

        </p>

        <div class="admin-table-scroll">

            <table>

                <thead>

                <tr>

                    <th>Provider</th>

                    <th>Email</th>

                    <th>Total Services</th>

                    <th>Joined</th>

                    <th>Actions</th>

                </tr>

                </thead>

                <tbody>

                <?php if (empty($providers)): ?>

                    <tr>

                        <td colspan="5"
                            class="admin-empty">

                            No providers found.

                        </td>

                    </tr>

                <?php else: ?>

                    <?php foreach (
                            $providers as $provider
                    ): ?>

                        <tr>

                            <td>

                                <?= e($provider['name']) ?>

                            </td>

                            <td>

                                <?= e($provider['email']) ?>

                            </td>

                            <td>

                                <?= (int) $provider['service_count'] ?>

                            </td>

                            <td>

                                <?= e(
                                        substr(
                                                $provider['created_at'],
                                                0,
                                                10
                                        )
                                ) ?>

                            </td>

                            <td>

                                <div class="admin-user-actions">

                                    <a class="admin-edit-button"
                                       href="adminedituser.php?id=<?= (int) $provider['id'] ?>">

                                        Edit

                                    </a>

                                    <a href="professional-profile.php?id=<?= (int) $provider['id'] ?>">

                                        View Profile &rarr;

                                    </a>

                                </div>

                            </td>

                        </tr>

                    <?php endforeach; ?>

                <?php endif; ?>

                </tbody>

            </table>

        </div>

    </section>


    <!-- Manage Services -->

    <section class="admin-panel" id="services">

        <h2>Manage Services</h2>

        <p>

            <?= $total_services ?> service(s)
            published on the platform.

        </p>

        <?php
        $serviceMessages = [
                'service_added' => 'Service added successfully!',
                'service_updated' => 'Service updated successfully!',
                'service_deleted' => 'Service deleted successfully!'
        ];
        foreach ($serviceMessages as $key => $text):
            if (($_GET[$key] ?? '') === '1'):
                ?>
                <p class="admin-success" role="status"><?= e($text) ?></p>
                <?php
                break;
            endif;
        endforeach;
        ?>

        <p>
            <a class="admin-add-service-button" href="adminaddservice.php">+ Add Service</a>
        </p>

        <div class="admin-table-scroll">

            <table>

                <thead>

                <tr>

                    <th>Image</th>

                    <th>Service</th>

                    <th>Provider</th>

                    <th>Category</th>

                    <th>Price (ILS)</th>

                    <th>Actions</th>

                </tr>

                </thead>

                <tbody>

                <?php if (empty($services)): ?>

                    <tr>

                        <td colspan="6"
                            class="admin-empty">

                            No services found.

                        </td>

                    </tr>

                <?php else: ?>

                    <?php foreach (
                            $services as $service
                    ): ?>

                        <tr>

                            <td>

                                <?php if (
                                        !empty(
                                        $service['service_image']
                                        )
                                ): ?>

                                    <img
                                            class="admin-service-image"
                                            src="<?= e($service['service_image']) ?>"
                                            alt="<?= e($service['service_name']) ?>">

                                <?php else: ?>

                                    No image

                                <?php endif; ?>

                            </td>

                            <td>

                                <?= e($service['service_name']) ?>

                            </td>

                            <td>

                                <?= e($service['provider_name']) ?>

                            </td>

                            <td>

                                <?= e(
                                        $categories[
                                        $service['service_type']
                                        ]
                                        ?? $service['service_type']
                                ) ?>

                            </td>

                            <td>

                                <?= number_format(
                                        (float) $service['price'],
                                        2
                                ) ?>

                            </td>

                            <td>

                                <div class="admin-user-actions admin-service-actions">

                                    <?php if ($service['status'] === 'pending'): ?>

                                        <form action="admindashboard.php#services" method="post">
                                            <input type="hidden" name="csrf_token" value="<?= e($_SESSION['admin_csrf']) ?>">
                                            <input type="hidden" name="id" value="<?= (int) $service['id'] ?>">
                                            <input type="hidden" name="action" value="approve_service">
                                            <button type="submit" class="admin-edit-button">Approve</button>
                                        </form>

                                        <form action="admindashboard.php#services" method="post">
                                            <input type="hidden" name="csrf_token" value="<?= e($_SESSION['admin_csrf']) ?>">
                                            <input type="hidden" name="id" value="<?= (int) $service['id'] ?>">
                                            <input type="hidden" name="action" value="reject_service">
                                            <button type="submit" class="admin-danger-button">Reject</button>
                                        </form>

                                    <?php else: ?>

                                        <span class="booking-status status-<?= e($service['status']) ?>">
                                            <?= e(ucfirst($service['status'])) ?>
                                        </span>

                                    <?php endif; ?>

                                    <a class="admin-edit-button" href="admineditservice.php?id=<?= (int) $service['id'] ?>">Edit</a>
                                    <a class="admin-danger-button" href="admindeleteservice.php?id=<?= (int) $service['id'] ?>">Delete</a>

                                </div>

                                <a href="professional-profile.php?id=<?= (int) $service['provider_id'] ?>">

                                    View Profile &rarr;

                                </a>

                                <details class="admin-details">

                                    <summary>

                                        Description

                                    </summary>

                                    <p>

                                        <?= e(
                                                $service['description']
                                        ) ?>

                                    </p>

                                </details>

                            </td>

                        </tr>

                    <?php endforeach; ?>

                <?php endif; ?>

                </tbody>

            </table>

        </div>

    </section>


    <!-- Manage Bookings -->

    <section class="admin-panel" id="bookings">

        <h2>Manage Bookings</h2>

        <p>

            Monitor and manage all booking requests.

        </p>

        <div class="admin-table-scroll">

            <table>

                <thead>

                <tr>

                    <th>Client</th>

                    <th>Provider</th>

                    <th>Service</th>

                    <th>Event Date</th>

                    <th>Price (ILS)</th>

                    <th>Status</th>

                    <th>Actions</th>

                </tr>

                </thead>

                <tbody>

                <?php if (empty($bookings)): ?>

                    <tr>

                        <td colspan="7"
                            class="admin-empty">

                            No bookings found.

                        </td>

                    </tr>

                <?php else: ?>

                    <?php foreach (
                            $bookings as $booking
                    ): ?>

                        <tr>

                            <td>

                                <?= e($booking['client_name']) ?>

                            </td>

                            <td>

                                <?= e($booking['provider_name']) ?>

                            </td>

                            <td>

                                <?= e($booking['service_name']) ?>

                            </td>

                            <td>

                                <?= e($booking['event_date']) ?>

                            </td>

                            <td>

                                <?= number_format(
                                        (float) $booking['price'],
                                        2
                                ) ?>

                            </td>

                            <td>

                                <span class="booking-status status-<?= e($booking['status']) ?>">

                                    <?= e(
                                            ucfirst($booking['status'])
                                    ) ?>

                                </span>

                            </td>

                            <td>

                                <a href="bookingdetails.php?id=<?= (int) $booking['id'] ?>"
                                   style="display: inline-block; margin-bottom: 8px;">
                                    View Details &rarr;
                                </a>


                                <!-- Cancel Booking -->

                                <?php if (
                                        in_array(
                                                $booking['status'],
                                                ['pending', 'accepted'],
                                                true
                                        )
                                ): ?>

                                    <form
                                            action="admindashboard.php"
                                            method="post"
                                            onsubmit="return confirm('Are you sure you want to cancel this booking?');">

                                        <input
                                                type="hidden"
                                                name="csrf_token"
                                                value="<?= e($_SESSION['admin_csrf']) ?>">

                                        <input
                                                type="hidden"
                                                name="id"
                                                value="<?= (int) $booking['id'] ?>">

                                        <input
                                                type="hidden"
                                                name="action"
                                                value="cancel_booking">

                                        <button
                                                type="submit"
                                                class="admin-danger-button">

                                            Cancel Booking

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


    <!-- Manage Reviews -->

    <section class="admin-panel" id="reviews">

        <h2>Manage Reviews</h2>

        <p>

            <?= $total_reviews ?>
            customer review(s).

        </p>

        <div class="admin-table-scroll">

            <table>

                <thead>

                <tr>

                    <th>Client</th>

                    <th>Provider</th>

                    <th>Service</th>

                    <th>Rating</th>

                    <th>Comment</th>

                    <th>Date</th>

                    <th>Actions</th>

                </tr>

                </thead>

                <tbody>

                <?php if (empty($reviews)): ?>

                    <tr>

                        <td colspan="7"
                            class="admin-empty">

                            No reviews found.

                        </td>

                    </tr>

                <?php else: ?>

                    <?php foreach (
                            $reviews as $review
                    ): ?>

                        <tr>

                            <td>

                                <?= e($review['client_name']) ?>

                            </td>

                            <td>

                                <?= e($review['provider_name']) ?>

                            </td>

                            <td>

                                <?= e($review['service_name']) ?>

                            </td>

                            <td>

                                <div class="admin-review-stars"
                                     aria-hidden="true">

                                    <?php for (
                                            $i = 1;
                                            $i <= 5;
                                            $i++
                                    ): ?>

                                        <span class="<?= $i > (int) $review['rating']
                                                ? 'empty-star'
                                                : '' ?>">

                                            &#9733;

                                        </span>

                                    <?php endfor; ?>

                                </div>

                                <?= (int) $review['rating'] ?> / 5

                            </td>

                            <td>

                                <?= e($review['comment']) ?>

                            </td>

                            <td>

                                <?= e(
                                        substr(
                                                $review['created_at'],
                                                0,
                                                10
                                        )
                                ) ?>

                            </td>

                            <td>

                                <form
                                        action="admindashboard.php"
                                        method="post"
                                        onsubmit="return confirm('Permanently delete this review?');">

                                    <input
                                            type="hidden"
                                            name="csrf_token"
                                            value="<?= e($_SESSION['admin_csrf']) ?>">

                                    <input
                                            type="hidden"
                                            name="id"
                                            value="<?= (int) $review['id'] ?>">

                                    <input
                                            type="hidden"
                                            name="action"
                                            value="delete_review">

                                    <button
                                            type="submit"
                                            class="admin-danger-button">

                                        Delete Review

                                    </button>

                                </form>

                            </td>

                        </tr>

                    <?php endforeach; ?>

                <?php endif; ?>

                </tbody>

            </table>

        </div>

    </section>


    <!-- Website Content -->

    <section class="admin-panel" id="content">

        <h2>Website Content</h2>

        <p>

            Manage your website pages in English and Arabic.

        </p>

        <div class="admin-table-scroll">

            <table>

                <thead>

                <tr>

                    <th>Page</th>

                    <th>Description</th>

                    <th>Actions</th>

                </tr>

                </thead>

                <tbody>

                <tr>

                    <td>Home</td>

                    <td>Main landing page</td>

                    <td>

                        <div class="admin-user-actions">
                            <a class="admin-edit-button" href="admineditcontent.php?page=home">Edit Content</a>
                            <a href="index.php">View Page &rarr;</a>
                        </div>

                    </td>

                </tr>

                <tr>

                    <td>Services</td>

                    <td>Available service categories</td>

                    <td>

                        <div class="admin-user-actions">
                            <a class="admin-edit-button" href="admineditcontent.php?page=services">Edit Content</a>
                            <a href="services.php">View Page &rarr;</a>
                        </div>

                    </td>

                </tr>

                <tr>

                    <td>About</td>

                    <td>Website information</td>

                    <td>

                        <div class="admin-user-actions">
                            <a class="admin-edit-button" href="admineditcontent.php?page=about">Edit Content</a>
                            <a href="about.php">View Page &rarr;</a>
                        </div>

                    </td>

                </tr>

                <tr>

                    <td>Contact</td>

                    <td>Contact information</td>

                    <td>

                        <div class="admin-user-actions">
                            <a class="admin-edit-button" href="admineditcontent.php?page=contact">Edit Content</a>
                            <a href="contact.php">View Page &rarr;</a>
                        </div>

                    </td>

                </tr>

                </tbody>

            </table>

        </div>

        <p>

            Home content is ready to edit. Services, About and Contact content will be available once configured.

        </p>

    </section>

</main>

</body>
</html>
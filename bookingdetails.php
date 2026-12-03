
<?php
require_once __DIR__ . '/config.php';

require_role(['client', 'provider', 'admin']);

$userId = (int) ($_SESSION['user_id'] ?? 0);
$role = $_SESSION['role'] ?? '';

$bookingId = filter_var(
        $_GET['id'] ?? null,
        FILTER_VALIDATE_INT
);

// Validate booking ID
if (!$bookingId || $bookingId <= 0) {
    http_response_code(400);
    exit('Invalid booking ID.');
}

// Get booking information
$sql = "
    SELECT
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
        s.service_type,
        s.service_image,
        s.provider_id,

        c.name AS client_name,
        c.email AS client_email,

        p.name AS provider_name,
        p.email AS provider_email

    FROM bookings b

    INNER JOIN services s
        ON b.service_id = s.id

    INNER JOIN users c
        ON b.client_id = c.id

    INNER JOIN users p
        ON s.provider_id = p.id

    WHERE b.id = ?
";

$params = [$bookingId];

// Check booking ownership
if ($role === 'client') {

    $sql .= " AND b.client_id = ?";
    $params[] = $userId;

} elseif ($role === 'provider') {

    $sql .= " AND s.provider_id = ?";
    $params[] = $userId;

} elseif ($role !== 'admin') {

    http_response_code(403);
    exit('Access denied.');

}

$stmt = db()->prepare($sql);
$stmt->execute($params);

$booking = $stmt->fetch();

// Prevent unauthorized access
if (!$booking) {

    http_response_code(404);
    exit('Booking not found or access denied.');

}

// Select correct dashboard
$dashboard = match ($role) {

    'client' => 'clientdashboard.php#bookings',

    'provider' => 'providerdashboard.php#bookings',

    'admin' => 'admindashboard.php#bookings',

    default => 'index.php'

};

// Booking status
$statuses = [
        'pending' => 'Pending',
        'accepted' => 'Accepted',
        'rejected' => 'Rejected',
        'completed' => 'Completed',
        'cancelled' => 'Cancelled'
];

$status = $booking['status'];

$statusLabel = $statuses[$status] ?? 'Unknown';

$statusClass = isset($statuses[$status])
        ? $status
        : 'unknown';

// Default service images
$defaultImages = [

        'photography' => 'images/photography.png',

        'music' => 'images/music.png',

        'decoration' => 'images/event-hero.png',

        'catering' => 'images/catering.png',

        'planning' => 'images/planning.png'

];

$image = !empty($booking['service_image'])
        ? $booking['service_image']
        : ($defaultImages[$booking['service_type']]
                ?? 'images/event-hero.png');

?>

<!DOCTYPE html>
<html lang="en">

<head>

    <meta charset="utf-8">

    <meta name="viewport"
          content="width=device-width, initial-scale=1.0">

    <title>Booking Details - The Event House</title>

    <link rel="stylesheet" href="style.css?v=30">

    <style>

        .booking-record-page {
            background: #f8f5ef;
            color: #49392e;
        }

        .booking-record-main {
            max-width: 1050px;
            margin: 55px auto;
            padding: 0 25px 60px;
            box-sizing: border-box;
        }

        .booking-back {
            display: inline-block;
            color: #294739;
            text-decoration: none;
            font-size: 14px;
            margin-bottom: 25px;
        }

        .booking-record-kicker {
            color: #967135;
            font-size: 11px;
            letter-spacing: 2px;
            font-weight: 700;
        }

        .booking-record-heading {
            display: flex;
            justify-content: space-between;
            align-items: center;
            flex-wrap: wrap;
            gap: 15px;
            margin-bottom: 30px;
        }

        .booking-record-heading h1 {
            font-family: Georgia, serif;
            font-weight: 400;
            font-size: 43px;
            color: #49392e;
            margin: 10px 0;
        }

        .booking-record-heading h1 em {
            color: #967135;
        }

        .booking-record-heading p {
            font-size: 14px;
            color: #897567;
        }

        .booking-record-status {
            display: inline-block;
            padding: 10px 18px;
            border-radius: 30px;
            font-size: 13px;
            font-weight: 600;
            white-space: nowrap;
        }

        .record-pending {
            background: #f3e5c6;
            color: #967135;
        }

        .record-accepted {
            background: #dcebe0;
            color: #315e45;
        }

        .record-completed {
            background: #dfe9f3;
            color: #426785;
        }

        .record-rejected {
            background: #f8e5e3;
            color: #ad403b;
        }

        .record-cancelled,
        .record-unknown {
            background: #eae7e2;
            color: #77716a;
        }

        .booking-service-summary {
            display: flex;
            align-items: center;
            gap: 25px;
            background: #fffdf8;
            border: 1px solid #ded6c8;
            border-radius: 15px;
            padding: 25px;
            margin-bottom: 25px;
        }

        .booking-service-summary img {
            width: 165px;
            height: 150px;
            object-fit: cover;
            border-radius: 12px;
        }

        .booking-service-summary h2 {
            font-size: 27px;
            color: #294739;
            margin: 8px 0;
        }

        .booking-service-summary p {
            color: #897567;
            font-size: 14px;
            margin: 8px 0;
        }

        .booking-record-price {
            color: #967135 !important;
            font-size: 25px !important;
            font-weight: 700;
        }

        .booking-record-grid {
            display: grid;
            grid-template-columns: repeat(2, minmax(0, 1fr));
            gap: 22px;
        }

        .booking-record-panel {
            background: #fffdf8;
            border: 1px solid #ded6c8;
            border-radius: 13px;
            padding: 27px;
            box-sizing: border-box;
            min-width: 0;
        }

        .booking-record-panel h2 {
            font-family: Georgia, serif;
            font-weight: 400;
            color: #49392e;
            font-size: 25px;
            margin: 0 0 22px;
        }

        .booking-record-panel dl {
            margin: 0;
        }

        .booking-record-panel dt {
            color: #897567;
            font-size: 12px;
            margin-bottom: 7px;
        }

        .booking-record-panel dd {
            margin: 0 0 19px;
            color: #49392e;
            font-size: 15px;
            font-weight: 500;
            overflow-wrap: anywhere;
        }

        .booking-record-panel dd:last-child {
            margin-bottom: 0;
        }

        .booking-record-full {
            grid-column: 1 / -1;
        }

        .booking-record-notes {
            color: #665d53;
            font-size: 15px;
            line-height: 1.8;
            white-space: pre-wrap;
            overflow-wrap: anywhere;
        }

        .booking-record-footer {
            margin-top: 28px;
        }
        .booking-record-page .booking-service-summary > div {
            flex: 1;
            min-width: 0;
            width: auto;
            background: transparent;
            border: none;
            box-shadow: none;
            padding: 0;
            margin: 0;
        }

        .booking-record-page .booking-record-panel dl {
            display: block;
            width: 100%;
            margin: 0;
            padding: 0;
        }

        .booking-record-page .booking-record-panel dt,
        .booking-record-page .booking-record-panel dd {
            display: block;
            width: 100%;
            max-width: none;
            text-align: start;
            box-sizing: border-box;
        }

        .booking-record-page .booking-record-panel h2 {
            text-align: start;
            margin: 0 0 24px;
        }

        .booking-record-page .booking-record-panel dd {
            margin: 0 0 18px;
            word-break: normal;
            overflow-wrap: anywhere;
        }

        .booking-record-page .booking-record-grid {
            align-items: start;
            gap: 20px;
        }

        .booking-record-page .booking-service-summary {
            margin-bottom: 24px;
        }

        .booking-record-page .booking-record-panel {
            margin: 0;
        }
        .booking-record-page .booking-record-panel dl {
            display: block !important;
            width: 100% !important;
            max-width: none !important;
        }

        .booking-record-page .booking-record-panel dt,
        .booking-record-page .booking-record-panel dd {
            display: block !important;
            width: 100% !important;
            max-width: none !important;
            min-width: 0 !important;
            float: none !important;
            margin-left: 0 !important;
            margin-right: 0 !important;
            word-break: normal !important;
            overflow-wrap: anywhere;
        }

        .booking-record-page .booking-record-grid {
            align-items: stretch !important;
            gap: 20px;
        }

        .booking-record-page .booking-record-panel h2 {
            margin: 0 0 20px !important;
            padding: 0 !important;
        }

        .booking-record-page .booking-record-panel {
            padding: 24px;
        }

        .booking-record-page .booking-record-notes {
            margin: 0;
        }
        .booking-record-page .booking-record-panel {
            display: block !important;
            padding: 24px !important;
        }

        .booking-record-page .booking-record-panel dl {
            display: block !important;
            margin: 0 !important;
            padding: 0 !important;
            columns: auto !important;
        }

        .booking-record-page .booking-record-panel dl > dt,
        .booking-record-page .booking-record-panel dl > dd {
            display: block !important;
            width: 100% !important;
            max-width: 100% !important;
            inline-size: 100% !important;
            max-inline-size: 100% !important;
            position: static !important;
            padding: 0 !important;
        }

        .booking-record-page .booking-record-panel dt {
            margin: 0 0 6px !important;
        }

        .booking-record-page .booking-record-panel dd {
            margin: 0 0 16px !important;
        }

        .booking-record-page .booking-record-panel dd:last-child {
            margin-bottom: 0 !important;
        }

        .booking-record-page .booking-record-panel h2 {
            margin: 0 0 22px !important;
            padding: 0 !important;
            min-height: 0 !important;
        }

        .booking-record-page .booking-record-notes {
            margin: 0 !important;
            padding: 0 !important;
        }

        .booking-record-footer a {
            display: inline-block;
            padding: 13px 25px;
            background: #294739;
            color: white;
            border-radius: 6px;
            text-decoration: none;
            font-size: 14px;
        }

        @media (max-width: 700px) {

            .booking-record-grid {
                grid-template-columns: 1fr;
            }

            .booking-service-summary {
                flex-direction: column;
                align-items: flex-start;
            }

            .booking-service-summary img {
                width: 100%;
                height: 220px;
            }

            .booking-record-heading h1 {
                font-size: 34px;
            }

        }

    </style>

</head>

<body class="booking-record-page">

<?php include 'header.php'; ?>

<main class="booking-record-main">

    <a class="booking-back"
       href="<?= e($dashboard) ?>">

        &larr; Back to Dashboard

    </a>

    <p class="booking-record-kicker">

        THE EVENT HOUSE / YOUR CELEBRATION

    </p>

    <header class="booking-record-heading">

        <div>

            <h1>Booking <em>Details</em></h1>

            <p>

                Booking reference:
                #<?= str_pad(
                        (string) $booking['id'],
                        4,
                        '0',
                        STR_PAD_LEFT
                ) ?>

            </p>

        </div>

        <span class="booking-record-status record-<?= e($statusClass) ?>">

            <?= e($statusLabel) ?>

        </span>

    </header>

    <!-- Service Summary -->

    <section class="booking-service-summary">

        <img src="<?= e($image) ?>"
             alt="<?= e($booking['service_name']) ?>">

        <div>

            <p>

                <?= e(ucfirst($booking['service_type'])) ?>

            </p>

            <h2>

                <?= e($booking['service_name']) ?>

            </h2>

            <p>

                Provided by:
                <?= e($booking['provider_name']) ?>

            </p>

            <p class="booking-record-price">

                <?= number_format(
                        (float) $booking['price'],
                        2
                ) ?>

                ILS

            </p>

        </div>

    </section>

    <div class="booking-record-grid">

        <!-- Client Information -->

        <section class="booking-record-panel">

            <h2>Client Information</h2>

            <dl>

                <dt>Full Name</dt>

                <dd>

                    <?= e($booking['client_name']) ?>

                </dd>

                <dt>Email Address</dt>

                <dd>

                    <?= e($booking['client_email']) ?>

                </dd>

                <dt>Phone Number</dt>

                <dd>

                    <?= e($booking['phone']) ?>

                </dd>

            </dl>

        </section>

        <!-- Provider Information -->

        <section class="booking-record-panel">

            <h2>Provider Information</h2>

            <dl>

                <dt>Professional Name</dt>

                <dd>

                    <?= e($booking['provider_name']) ?>

                </dd>

                <dt>Email Address</dt>

                <dd>

                    <?= e($booking['provider_email']) ?>

                </dd>

                <dt>Service</dt>

                <dd>

                    <?= e($booking['service_name']) ?>

                </dd>

            </dl>

        </section>

        <!-- Event Information -->

        <section class="booking-record-panel">

            <h2>Event Information</h2>

            <dl>

                <dt>Event Date</dt>

                <dd>

                    <?= e(date(
                            'd M Y',
                            strtotime($booking['event_date'])
                    )) ?>

                </dd>

                <dt>Event Location</dt>

                <dd>

                    <?= e($booking['location']) ?>

                </dd>

            </dl>

        </section>

        <!-- Booking Information -->

        <section class="booking-record-panel">

            <h2>Booking Information</h2>

            <dl>

                <dt>Booking Status</dt>

                <dd>

                    <span class="booking-record-status record-<?= e($statusClass) ?>">

                        <?= e($statusLabel) ?>

                    </span>

                </dd>

                <dt>Booking Price</dt>

                <dd>

                    <?= number_format(
                            (float) $booking['price'],
                            2
                    ) ?>

                    ILS

                </dd>

                <dt>Requested On</dt>

                <dd>

                    <?= e(date(
                            'd M Y - h:i A',
                            strtotime($booking['created_at'])
                    )) ?>

                </dd>

            </dl>

        </section>

        <!-- Event Notes -->

        <section class="booking-record-panel booking-record-full">

            <h2>Event Details</h2>

            <p class="booking-record-notes"><?= e(
                        trim($booking['details'] ?? '') !== ''
                                ? $booking['details']
                                : 'No additional event details were provided.'
                ) ?></p>

        </section>

    </div>

    <div class="booking-record-footer">

        <a href="<?= e($dashboard) ?>">

            &larr; Back to Dashboard

        </a>

    </div>

</main>

</body>

</html>

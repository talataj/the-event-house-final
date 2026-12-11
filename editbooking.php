<?php
require_once __DIR__ . '/config.php';

// The booking owner (client) or an admin can edit a booking
require_role(['client', 'admin']);

date_default_timezone_set('Asia/Hebron');

$user_id  = (int) $_SESSION['user_id'];
$is_admin = ($_SESSION['role'] ?? '') === 'admin';
$back_url = $is_admin ? 'admindashboard.php' : 'clientdashboard.php';

$booking_id = filter_input(INPUT_GET, 'id', FILTER_VALIDATE_INT);

if (!$booking_id || $booking_id < 1) {
    header('Location: ' . $back_url);
    exit;
}

// Get the booking with its service, provider and client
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
        s.service_name,
        s.service_image,
        s.provider_id,
        p.name AS provider_name,
        c.name AS client_name,
        c.email AS client_email
     FROM bookings b
     INNER JOIN services s ON s.id = b.service_id
     INNER JOIN users p ON p.id = s.provider_id
     INNER JOIN users c ON c.id = b.client_id
     WHERE b.id = ?"
);

$stmt->execute([$booking_id]);

$booking = $stmt->fetch();

// Only the owner (or an admin) can see this booking
if (
    !$booking ||
    (!$is_admin && (int) $booking['client_id'] !== $user_id)
) {
    http_response_code(403);
    exit('Booking not found or access denied.');
}

// A client can only edit while the booking is still pending
$can_edit = $is_admin || $booking['status'] === 'pending';

// CSRF protection
if (empty($_SESSION['editbooking_csrf'])) {
    $_SESSION['editbooking_csrf'] = bin2hex(random_bytes(32));
}

$error = '';

$original_date = (string) $booking['event_date'];

$phone      = (string) $booking['phone'];
$event_date = $original_date;
$location   = (string) $booking['location'];
$details    = (string) $booking['details'];

// Process the form
if ($_SERVER['REQUEST_METHOD'] === 'POST') {

    $phone = trim(is_string($_POST['phone'] ?? null) ? $_POST['phone'] : '');

    $event_date = trim(is_string($_POST['date'] ?? null) ? $_POST['date'] : '');

    $location = trim(is_string($_POST['location'] ?? null) ? $_POST['location'] : '');

    $details = trim(is_string($_POST['details'] ?? null) ? $_POST['details'] : '');

    $token = $_POST['csrf_token'] ?? '';

    $date_object = DateTime::createFromFormat('!Y-m-d', $event_date);

    $date_changed = $event_date !== $original_date;

    if (
        !is_string($token) ||
        !hash_equals($_SESSION['editbooking_csrf'], $token)
    ) {

        $error = 'Invalid request. Please refresh the page and try again.';

    } elseif (!$can_edit) {

        $error = 'This booking can no longer be edited.';

    } elseif (
        $phone === '' ||
        $event_date === '' ||
        $location === ''
    ) {

        $error = 'Please complete all required fields.';

    } elseif (
        !preg_match('/^[0-9+\s()\-]{7,30}$/D', $phone) ||
        strlen(preg_replace('/\D/', '', $phone)) < 7
    ) {

        $error = 'Please enter a valid phone number.';

    } elseif (
        !$date_object ||
        $date_object->format('Y-m-d') !== $event_date
    ) {

        $error = 'Please choose a valid date.';

    } elseif ($date_changed && $event_date < date('Y-m-d')) {

        // A new date must be today or in the future
        $error = 'Please choose today or a future date.';

    } elseif (mb_strlen($location) > 255) {

        $error = 'Event location is too long.';

    } elseif (mb_strlen($details) > 5000) {

        $error = 'Event details are too long.';

    }

    // Check availability and save the changes
    if ($error === '') {

        $pdo = db();

        try {

            $pdo->beginTransaction();

            // Serialize booking operations for the same provider
            $stmt = $pdo->prepare(
                "SELECT id FROM users
                 WHERE id = ? AND role = 'provider' FOR UPDATE"
            );
            $stmt->execute([(int) $booking['provider_id']]);

            // Read the current status inside the transaction
            $stmt = $pdo->prepare(
                "SELECT status FROM bookings
                 WHERE id = ? FOR UPDATE"
            );
            $stmt->execute([$booking_id]);
            $current = $stmt->fetch();

            if (!$current) {

                $error = 'Booking not found.';

            } elseif (!$is_admin && $current['status'] !== 'pending') {

                $error = 'This booking can no longer be edited.';

            } else {

                // If the date changed, the provider must be free that day
                if ($date_changed) {

                    $stmt = $pdo->prepare(
                        "SELECT b2.id FROM bookings b2
                         INNER JOIN services s2 ON s2.id = b2.service_id
                         WHERE s2.provider_id = ?
                         AND b2.event_date = ?
                         AND b2.status IN ('accepted', 'completed')
                         AND b2.id <> ?
                         LIMIT 1 FOR UPDATE"
                    );
                    $stmt->execute([
                        (int) $booking['provider_id'],
                        $event_date,
                        $booking_id
                    ]);

                    if ($stmt->fetch()) {
                        $error = 'This provider is already booked on the selected date. Please choose another date.';
                    }
                }

                if ($error === '') {

                    $stmt = $pdo->prepare(
                        "UPDATE bookings
                         SET phone = ?,
                             event_date = ?,
                             location = ?,
                             details = ?
                         WHERE id = ?"
                    );

                    $stmt->execute([
                        $phone,
                        $event_date,
                        $location,
                        $details,
                        $booking_id
                    ]);
                }
            }

            if ($error !== '') {

                $pdo->rollBack();

            } else {

                $pdo->commit();

                $_SESSION['editbooking_csrf'] = bin2hex(random_bytes(32));

                header('Location: ' . $back_url . '?booking=updated');
                exit;
            }

        } catch (PDOException $ex) {

            if ($pdo->inTransaction()) {
                $pdo->rollBack();
            }

            error_log($ex->getMessage());

            $error = 'Unable to update the booking. Please try again.';
        }
    }
}

// The date picker cannot block a date that is already saved in the past
$min_date = min($original_date, date('Y-m-d'));

$reference = '#' . str_pad((string) $booking['id'], 4, '0', STR_PAD_LEFT);
?>
<!DOCTYPE html>
<html lang="en">

<head>

    <meta charset="utf-8">

    <meta name="viewport"
          content="width=device-width, initial-scale=1.0">

    <title data-ar="تعديل الحجز - بيت المناسبات">
        Edit Booking - The Event House
    </title>

    <link rel="stylesheet" href="style.css">

    <style>

        .booking-service-summary {
            display: flex;
            align-items: center;
            gap: 24px;
            padding: 24px;
            margin-bottom: 30px;
            background: #fffdf8;
            border: 1px solid #ded6c8;
            border-radius: 14px;
        }

        .booking-service-summary img {
            width: 110px;
            height: 110px;
            object-fit: cover;
            border-radius: 10px;
        }

        .booking-service-summary h2 {
            color: #294333;
            margin: 0 0 8px;
        }

        .booking-service-summary p {
            margin: 5px 0;
        }

        .booking-service-price {
            color: #967135;
            font-size: 20px;
            font-weight: bold;
        }

        .booking-status {
            display: inline-block;
            padding: 4px 12px;
            border-radius: 999px;
            background: #f3ece2;
            color: #76602c;
            font-size: 12px;
            font-weight: 600;
            text-transform: capitalize;
        }

        .booking-error {
            padding: 16px;
            background: #fce8e8;
            color: #a83232;
            border-radius: 8px;
            margin-bottom: 25px;
        }

        .booking-locked {
            padding: 18px;
            background: #f3ece2;
            color: #76602c;
            border-radius: 8px;
            margin-bottom: 25px;
        }

        .booking-form input[readonly] {
            background: #eee9df;
            cursor: default;
        }

        .booking-form button[type="submit"] {
            background: #294333;
            color: #ffffff;
            border: none;
            padding: 15px 25px;
            border-radius: 6px;
            cursor: pointer;
        }

        .booking-form-actions {
            display: flex;
            align-items: center;
            gap: 18px;
            flex-wrap: wrap;
        }

        .booking-form-actions a {
            color: #294333;
            font-weight: 600;
        }

        @media (max-width: 600px) {

            .booking-service-summary {
                flex-direction: column;
                align-items: flex-start;
            }

        }

    </style>

</head>

<body>

<?php include 'header.php'; ?>

<main class="booking-page">

    <header class="services-heading">

        <p class="services-kicker"
           data-ar="حجزك">

            YOUR BOOKING <?= e($reference) ?>

        </p>

        <h1 data-ar="تعديل <em>الحجز</em>">

            Edit <em>Booking</em>

        </h1>

        <p data-ar="حدّث تفاصيل مناسبتك.">

            Update your event details.

        </p>

    </header>


    <!-- Booked service -->

    <div class="booking-service-summary">

        <?php if (!empty($booking['service_image'])): ?>

            <img src="<?= e($booking['service_image']) ?>"
                 alt="<?= e($booking['service_name']) ?>">

        <?php endif; ?>

        <div>

            <h2><?= e($booking['service_name']) ?></h2>

            <p>
                <span data-ar="مقدم الخدمة:">Provided by:</span>
                <?= e($booking['provider_name']) ?>
            </p>

            <p>
                <span data-ar="الحالة:">Status:</span>
                <span class="booking-status">
                    <?= e($booking['status']) ?>
                </span>
            </p>

            <p class="booking-service-price">
                <?= number_format((float) $booking['price'], 2) ?> ILS
            </p>

        </div>

    </div>


    <?php if ($error !== ''): ?>

        <p class="booking-error" role="alert"
            <?php if ($error === 'This provider is already booked on the selected date. Please choose another date.'): ?>
                data-ar="مقدم الخدمة محجوز في هذا التاريخ. يرجى اختيار تاريخ آخر."
            <?php endif; ?>>

            <?= e($error) ?>

        </p>

    <?php endif; ?>


    <?php if (!$can_edit): ?>

        <!-- Locked: the provider already handled the booking -->

        <div class="booking-locked" role="status">

            <p data-ar="لا يمكن تعديل هذا الحجز لأن مقدم الخدمة قد تعامل معه. يمكنك التواصل مع مقدم الخدمة أو إلغاء الحجز وإنشاء حجز جديد.">

                This booking can no longer be edited because the provider
                has already responded to it. You can contact the provider,
                or cancel it and make a new booking.

            </p>

            <a href="<?= e($back_url) ?>"
               data-ar="العودة إلى لوحة التحكم">

                &larr; Back to Dashboard

            </a>

        </div>

    <?php else: ?>

        <form class="booking-form"
              action="editbooking.php?id=<?= (int) $booking_id ?>"
              method="post">

            <input type="hidden"
                   name="csrf_token"
                   value="<?= e($_SESSION['editbooking_csrf']) ?>">


            <!-- Client (read only) -->

            <label>

                <span data-ar="الاسم الكامل">Full name</span>

                <input type="text"
                       value="<?= e($booking['client_name']) ?>"
                       readonly>

            </label>

            <label>

                <span data-ar="البريد الإلكتروني">Email</span>

                <input type="email"
                       value="<?= e($booking['client_email']) ?>"
                       readonly>

            </label>


            <!-- Phone -->

            <label>

                <span data-ar="رقم الهاتف">Phone</span>

                <input type="tel"
                       name="phone"
                       autocomplete="tel"
                       maxlength="30"
                       value="<?= e($phone) ?>"
                       required>

            </label>


            <!-- Event date -->

            <label>

                <span data-ar="تاريخ المناسبة">Event date</span>

                <input type="date"
                       name="date"
                       min="<?= e($min_date) ?>"
                       value="<?= e($event_date) ?>"
                       aria-describedby="event-date-help"
                       required>

                <small id="event-date-help"
                       data-ar="اختر تاريخ اليوم أو تاريخاً لاحقاً. يتم التحقق من توفر الموعد عند الحفظ.">

                    Choose today's date or a later date. Availability is checked when you save.

                </small>

            </label>


            <!-- Event location -->

            <label>

                <span data-ar="موقع المناسبة">Event location</span>

                <input type="text"
                       name="location"
                       maxlength="255"
                       value="<?= e($location) ?>"
                       placeholder="City and venue"
                       data-ph-en="City and venue"
                       data-ph-ar="المدينة والقاعة"
                       required>

            </label>


            <!-- Event details -->

            <label class="booking-notes">

                <span data-ar="تفاصيل المناسبة">Event details</span>

                <textarea name="details"
                          rows="5"
                          maxlength="5000"
                          placeholder="Occasion, number of guests and any requests"
                          data-ph-en="Occasion, number of guests and any requests"
                          data-ph-ar="المناسبة وعدد الضيوف وأي طلبات خاصة"><?= e($details) ?></textarea>

            </label>


            <div class="booking-form-actions">

                <button type="submit"
                        data-ar="حفظ التعديلات">

                    Save Changes

                </button>

                <a href="<?= e($back_url) ?>"
                   data-ar="إلغاء">

                    Cancel

                </a>

            </div>

        </form>

    <?php endif; ?>

</main>


<!-- Footer -->

<footer>

    <video class="footer-video"
           autoplay
           muted
           loop
           playsinline
           preload="metadata"
           aria-hidden="true">

        <source src="videos/wedding-floral-lights.mp4"
                type="video/mp4">

    </video>

    <div class="footer-content">

        <div class="footer-brand">

            <h2 data-ar="بيت المناسبات">The Event House</h2>

            <p data-ar="اعثر على محترفين محليين يجعلون مناسبتك مميزة.">
                Find local professionals to help make your event special.
            </p>

        </div>

        <div class="footer-links" aria-label="Footer links">

            <a href="index.php" data-ar="الرئيسية">Home</a>
            <a href="services.php" data-ar="الخدمات">Services</a>
            <a href="about.php" data-ar="من نحن">About</a>
            <a href="contact.php" data-ar="اتصل بنا">Contact</a>

        </div>

    </div>

    <p class="footer-copyright"
       data-ar="&copy; 2026 بيت المناسبات. جميع الحقوق محفوظة.">

        &copy; 2026 The Event House. All rights reserved.

    </p>

</footer>

</body>
</html>



<?php
require_once __DIR__ . '/config.php';

require_role(['client']);

date_default_timezone_set('Asia/Hebron');

$client_id = (int) $_SESSION['user_id'];

$service_id = filter_input(
        INPUT_GET,
        'service_id',
        FILTER_VALIDATE_INT
);

$error = '';

$phone = '';
$event_date = '';
$location = '';
$details = '';

// Validate service ID

if (!$service_id || $service_id < 1) {
    header('Location: professionals.php');
    exit;
}

// Get client information

$stmt = db()->prepare(
        "SELECT id, name, email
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

// Get approved service and provider

$stmt = db()->prepare(
        "SELECT
        services.id,
        services.service_name,
        services.service_type,
        services.description,
        services.price,
        services.service_image,
        services.provider_id,
        users.name AS provider_name
     FROM services
     INNER JOIN users
        ON services.provider_id = users.id
     WHERE services.id = ?
     AND services.status = 'approved'
     AND users.role = 'provider'"
);

$stmt->execute([$service_id]);

$service = $stmt->fetch();

if (!$service) {
    http_response_code(404);
    exit('Service not found.');
}

// CSRF protection

if (empty($_SESSION['booking_csrf'])) {
    $_SESSION['booking_csrf'] =
            bin2hex(random_bytes(32));
}

// Process booking form

if ($_SERVER['REQUEST_METHOD'] === 'POST') {

    $phone = trim(is_string($_POST['phone'] ?? null) ? $_POST['phone'] : '');

    $event_date = trim(is_string($_POST['date'] ?? null) ? $_POST['date'] : '');

    $location = trim(is_string($_POST['location'] ?? null) ? $_POST['location'] : '');

    $details = trim(is_string($_POST['details'] ?? null) ? $_POST['details'] : '');

    $token = $_POST['csrf_token'] ?? '';

    $date_object = DateTime::createFromFormat(
            '!Y-m-d',
            $event_date
    );

    // Validate booking information

    if (
            !is_string($token) ||
            !hash_equals(
                    $_SESSION['booking_csrf'],
                    $token
            )
    ) {

        $error = 'Invalid request. Please try again.';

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
            $date_object->format('Y-m-d') !== $event_date ||
            $event_date < date('Y-m-d')
    ) {

        $error = 'Please choose today or a future date.';

    } elseif (mb_strlen($location) > 255) {

        $error = 'Event location is too long.';

    } elseif (mb_strlen($details) > 5000) {

        $error = 'Event details are too long.';

    }

    // Check availability and save booking

    if ($error === '') {

        $pdo = db();

        try {

            $pdo->beginTransaction();

            // Serialize booking operations for the same provider.

            $stmt = $pdo->prepare(
                    "SELECT id FROM users
                 WHERE id = ?
                 AND role = 'provider'
                 FOR UPDATE"
            );

            $stmt->execute([
                    (int) $service['provider_id']
            ]);

            if (!$stmt->fetch()) {

                $error = 'This service is no longer available.';

            } else {

                // Verify that the service is still approved.

                $stmt = $pdo->prepare(
                        "SELECT id, price FROM services
                     WHERE id = ?
                     AND provider_id = ?
                     AND status = 'approved'
                     FOR UPDATE"
                );

                $stmt->execute([
                        $service_id,
                        $service['provider_id']
                ]);

                $currentService = $stmt->fetch();

                if (!$currentService) {

                    $error = 'This service is no longer available.';

                } else {

                    // Check all services belonging to this provider.

                    $stmt = $pdo->prepare(
                            "SELECT b.id FROM bookings b
                         INNER JOIN services s ON s.id = b.service_id
                         WHERE s.provider_id = ?
                         AND b.event_date = ?
                         AND b.status IN ('accepted', 'completed')
                         LIMIT 1 FOR UPDATE"
                    );

                    $stmt->execute([
                            $service['provider_id'],
                            $event_date
                    ]);

                    if ($stmt->fetch()) {

                        $error = 'This provider is already booked on the selected date. Please choose another date.';

                    } else {

                        $stmt = $pdo->prepare(
                                "INSERT INTO bookings
                             (client_id, service_id, phone, event_date,
                              location, details, price, status)
                             VALUES (?, ?, ?, ?, ?, ?, ?, 'pending')"
                        );

                        $stmt->execute([
                                $client_id,
                                $service_id,
                                $phone,
                                $event_date,
                                $location,
                                $details,
                                $currentService['price']
                        ]);

                        if ($stmt->rowCount() !== 1) {

                            $error = 'Unable to save booking. Please try again.';

                        }

                    }

                }

            }

            if ($error !== '') {

                $pdo->rollBack();

            } else {

                $pdo->commit();

                $_SESSION['booking_success'] = true;

                $_SESSION['booking_csrf'] =
                        bin2hex(random_bytes(32));

                header(
                        'Location: booking.php?service_id=' . $service_id
                );

                exit;

            }

        } catch (PDOException $ex) {

            if ($pdo->inTransaction()) {
                $pdo->rollBack();
            }

            error_log($ex->getMessage());

            $error = 'Unable to save booking. Please try again.';

        }

    }

}

// Success message

$success = !empty($_SESSION['booking_success']);

unset($_SESSION['booking_success']);
?>

<!DOCTYPE html>
<html lang="en">

<head>

    <meta charset="utf-8">

    <meta name="viewport"
          content="width=device-width, initial-scale=1.0">

    <title data-ar="اطلب حجزاً - بيت المناسبات">
        Request a Booking - The Event House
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
            width: 130px;
            height: 130px;
            object-fit: cover;
            border-radius: 10px;
        }

        .booking-service-summary h2 {
            color: #294333;
            margin: 0 0 10px;
        }

        .booking-service-summary p {
            margin: 6px 0;
        }

        .booking-service-price {
            color: #967135;
            font-size: 20px;
            font-weight: bold;
        }

        .booking-success {
            padding: 18px;
            background: #e4efe4;
            color: #28563b;
            border-radius: 8px;
            margin-bottom: 25px;
        }

        .booking-error {
            padding: 16px;
            background: #fce8e8;
            color: #a83232;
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
           data-ar="احتفالك القادم">

            YOUR NEXT CELEBRATION

        </p>

        <h1 data-ar="اطلب <em>حجزاً</em>">

            Request a <em>Booking</em>

        </h1>

        <p data-ar="أخبرنا قليلاً عن مناسبتك.">

            Tell us a little about your event.

        </p>

    </header>


    <!-- Selected service -->

    <div class="booking-service-summary">

        <?php if (!empty($service['service_image'])): ?>

            <img
                    src="<?= e($service['service_image']) ?>"
                    alt="<?= e($service['service_name']) ?>">

        <?php endif; ?>

        <div>

            <h2>

                <?= e($service['service_name']) ?>

            </h2>

            <p>

                <span data-ar="مقدم الخدمة:">
                    Provided by:
                </span>

                <?= e($service['provider_name']) ?>

            </p>

            <p>

                <?= e($service['description']) ?>

            </p>

            <p class="booking-service-price">

                <?= number_format(
                        (float) $service['price'], 2
                ) ?>

                ILS

            </p>

        </div>

    </div>


    <!-- Booking success -->

    <?php if ($success): ?>

        <div class="booking-success" role="status">

            <h3 data-ar="تم إرسال طلب الحجز بنجاح!">

                Booking request sent successfully!

            </h3>

            <p data-ar="طلبك بانتظار موافقة مقدم الخدمة.">

                Your request is pending provider approval.

            </p>

            <a href="professionals.php"
               data-ar="متابعة تصفح الخدمات">

                Continue browsing services &rarr;

            </a>

        </div>

    <?php endif; ?>


    <!-- Error message -->

    <?php if ($error !== ''): ?>

        <p class="booking-error" role="alert"
                <?php if ($error === 'This provider is already booked on the selected date. Please choose another date.'): ?>
                    data-ar="مقدم الخدمة محجوز في هذا التاريخ. يرجى اختيار تاريخ آخر."
                <?php endif; ?>>

            <?= e($error) ?>

        </p>

    <?php endif; ?>


    <!-- Booking form -->

    <?php if (!$success): ?>

        <p class="booking-preview"
           data-ar="أكمل تفاصيل مناسبتك لإرسال طلب الحجز إلى مقدم الخدمة.">

            Complete your event information to send
            a booking request to the provider.

        </p>

        <form class="booking-form"
              action="booking.php?service_id=<?= (int) $service_id ?>"
              method="post">

            <input type="hidden"
                   name="csrf_token"
                   value="<?= e($_SESSION['booking_csrf']) ?>">


            <!-- Full Name -->

            <label>

                <span data-ar="الاسم الكامل">
                    Full name
                </span>

                <input type="text"
                       name="name"
                       value="<?= e($client['name']) ?>"
                       readonly>

            </label>


            <!-- Email -->

            <label>

                <span data-ar="البريد الإلكتروني">
                    Email
                </span>

                <input type="email"
                       name="email"
                       value="<?= e($client['email']) ?>"
                       readonly>

            </label>


            <!-- Phone -->

            <label>

                <span data-ar="رقم الهاتف">
                    Phone
                </span>

                <input type="tel"
                       name="phone"
                       autocomplete="tel"
                       maxlength="30"
                       value="<?= e($phone) ?>"
                       required>

            </label>


            <!-- Event Date -->

            <label>

                <span data-ar="تاريخ المناسبة">
                    Event date
                </span>

                <input type="date"
                       name="date"
                       id="event-date"
                       min="<?= date('Y-m-d') ?>"
                       value="<?= e($event_date) ?>"
                       aria-describedby="event-date-help"
                       required>

                <small id="event-date-help"
                       data-ar="اختر تاريخ اليوم أو تاريخاً لاحقاً. يتم التحقق من توفر الموعد عند الإرسال.">

                    Choose today's date or a later date.
                    Availability is checked when you submit.

                </small>

            </label>


            <!-- Professional -->

            <label>

                <span data-ar="مقدم الخدمة">
                    Professional
                </span>

                <input type="text"
                       value="<?= e($service['provider_name']) ?>"
                       readonly>

            </label>


            <!-- Selected Service -->

            <label>

                <span data-ar="الخدمة المختارة">
                    Selected service
                </span>

                <input type="text"
                       value="<?= e($service['service_name']) ?>"
                       readonly>

            </label>


            <!-- Price -->

            <label>

                <span data-ar="السعر بالشيكل">
                    Price (ILS)
                </span>

                <input type="text"
                       value="<?= number_format(
                               (float) $service['price'], 2
                       ) ?>"
                       readonly>

            </label>


            <!-- Event Location -->

            <label>

                <span data-ar="موقع المناسبة">
                    Event location
                </span>

                <input type="text"
                       name="location"
                       maxlength="255"
                       value="<?= e($location) ?>"
                       placeholder="City and venue"
                       data-ph-en="City and venue"
                       data-ph-ar="المدينة والقاعة"
                       required>

            </label>


            <!-- Event Details -->

            <label class="booking-notes">

                <span data-ar="تفاصيل المناسبة">
                    Event details
                </span>

                <textarea
                        name="details"
                        rows="5"
                        maxlength="5000"
                        placeholder="Occasion, number of guests and any requests"
                        data-ph-en="Occasion, number of guests and any requests"
                        data-ph-ar="المناسبة وعدد الضيوف وأي طلبات خاصة"><?= e($details) ?></textarea>

            </label>


            <!-- Submit -->

            <button type="submit"
                    data-ar="إرسال طلب الحجز">

                Send Booking Request

            </button>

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

        <source
                src="videos/wedding-floral-lights.mp4"
                type="video/mp4">

    </video>

    <div class="footer-content">

        <div class="footer-brand">

            <h2 data-ar="بيت المناسبات">

                The Event House

            </h2>

            <p data-ar="اعثر على محترفين محليين يجعلون مناسبتك مميزة.">

                Find local professionals to help
                make your event special.

            </p>

        </div>

        <div class="footer-links"
             aria-label="Footer links">

            <a href="index.php"
               data-ar="الرئيسية">

                Home

            </a>

            <a href="services.php"
               data-ar="الخدمات">

                Services

            </a>

            <a href="about.php"
               data-ar="من نحن">

                About

            </a>

            <a href="contact.php"
               data-ar="اتصل بنا">

                Contact

            </a>

        </div>

    </div>

    <p class="footer-copyright"
       data-ar="&copy; 2026 بيت المناسبات. جميع الحقوق محفوظة.">

        &copy; 2026 The Event House.
        All rights reserved.

    </p>

</footer>

</body>
</html>

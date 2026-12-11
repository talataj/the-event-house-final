<?php
require_once __DIR__ . '/config.php';

require_role(['client']);

date_default_timezone_set('Asia/Hebron');

header('Cache-Control: no-store');

$client_id = (int) $_SESSION['user_id'];

// CSRF protection
if (empty($_SESSION['review_csrf'])) {
    $_SESSION['review_csrf'] = bin2hex(random_bytes(32));
}

$error = '';
$rating = 0;
$comment = '';

// Booking id: from the link (GET) or from the form (POST)
$booking_id = filter_var(
        $_SERVER['REQUEST_METHOD'] === 'POST'
                ? ($_POST['booking_id'] ?? null)
                : ($_GET['booking_id'] ?? null),
        FILTER_VALIDATE_INT
);

$booking = null;

// Load the booking only if it can be reviewed:
// it belongs to this client, it is completed, and has no review yet.
if ($booking_id && $booking_id > 0) {

    $stmt = db()->prepare(
            "SELECT
            b.id,
            b.event_date,
            s.service_name,
            s.service_image,
            s.service_type,
            u.name AS provider_name,
            r.id AS review_id
         FROM bookings b
         INNER JOIN services s ON s.id = b.service_id
         INNER JOIN users u ON u.id = s.provider_id
         LEFT JOIN reviews r ON r.booking_id = b.id
         WHERE b.id = ?
         AND b.client_id = ?
         AND b.status = 'completed'"
    );

    $stmt->execute([$booking_id, $client_id]);

    $booking = $stmt->fetch();
}

$already_reviewed = $booking && !empty($booking['review_id']);

// Process the review
if (
        $_SERVER['REQUEST_METHOD'] === 'POST' &&
        $booking &&
        !$already_reviewed
) {

    $token = $_POST['csrf_token'] ?? '';

    $rating = filter_var(
            $_POST['rating'] ?? null,
            FILTER_VALIDATE_INT
    );

    $comment = trim(
            is_string($_POST['comment'] ?? null) ? $_POST['comment'] : ''
    );

    if (
            !is_string($token) ||
            !hash_equals($_SESSION['review_csrf'], $token)
    ) {

        $error = 'Invalid request. Please refresh the page and try again.';

    } elseif (!$rating || $rating < 1 || $rating > 5) {

        $error = 'Please choose a rating from 1 to 5 stars.';

    } elseif (mb_strlen($comment) < 5) {

        $error = 'Please write a short comment (at least 5 characters).';

    } elseif (mb_strlen($comment) > 2000) {

        $error = 'Your comment is too long (maximum 2000 characters).';

    } else {

        try {

            $stmt = db()->prepare(
                    "INSERT INTO reviews (booking_id, rating, comment)
                 VALUES (?, ?, ?)"
            );

            $stmt->execute([
                    (int) $booking['id'],
                    $rating,
                    $comment
            ]);

            $_SESSION['review_csrf'] = bin2hex(random_bytes(32));

            header('Location: clientdashboard.php?booking=reviewed#reviews');
            exit;

        } catch (PDOException $ex) {

            // 23000 = duplicate: this booking already has a review
            if ($ex->getCode() === '23000') {

                $already_reviewed = true;

            } else {

                error_log($ex->getMessage());

                $error = 'Unable to save your review. Please try again.';
            }
        }
    }
}

// No booking selected: list the bookings waiting for a review
$waiting = [];

if (!$booking_id) {

    $stmt = db()->prepare(
            "SELECT
            b.id,
            b.event_date,
            s.service_name,
            u.name AS provider_name
         FROM bookings b
         INNER JOIN services s ON s.id = b.service_id
         INNER JOIN users u ON u.id = s.provider_id
         LEFT JOIN reviews r ON r.booking_id = b.id
         WHERE b.client_id = ?
         AND b.status = 'completed'
         AND r.id IS NULL
         ORDER BY b.event_date DESC, b.id DESC"
    );

    $stmt->execute([$client_id]);

    $waiting = $stmt->fetchAll();
}
?>
<!DOCTYPE html>
<html lang="en">

<head>

    <meta charset="utf-8">

    <meta name="viewport"
          content="width=device-width, initial-scale=1.0">

    <title data-ar="كتابة تقييم - بيت المناسبات">
        Write a Review - The Event House
    </title>

    <link rel="stylesheet" href="style.css">

    <style>

        .review-page {
            max-width: 760px;
            margin: 55px auto;
            padding: 0 25px 60px;
            box-sizing: border-box;
        }

        .review-card {
            background: #fffdf8;
            border: 1px solid #ded6c8;
            border-radius: 16px;
            padding: 30px;
            margin-top: 25px;
        }

        .review-summary {
            display: flex;
            align-items: center;
            gap: 20px;
            padding-bottom: 22px;
            margin-bottom: 25px;
            border-bottom: 1px solid #ded6c8;
        }

        .review-summary img {
            width: 90px;
            height: 90px;
            object-fit: cover;
            border-radius: 10px;
        }

        .review-summary h2 {
            color: #294333;
            margin: 0 0 6px;
            font-size: 24px;
        }

        .review-summary p {
            color: #897567;
            margin: 4px 0;
            font-size: 14px;
        }

        .review-field {
            margin-bottom: 22px;
        }

        .review-field > label,
        .review-field > span.review-label {
            display: block;
            font-weight: 600;
            color: #294333;
            font-size: 14px;
            margin-bottom: 10px;
        }

        /* Star rating: pure CSS, works with the keyboard */

        .star-rating {
            display: inline-flex;
            flex-direction: row-reverse;
            direction: ltr;
            gap: 4px;
        }

        .star-rating input {
            position: absolute;
            opacity: 0;
            width: 1px;
            height: 1px;
        }

        .star-rating label {
            font-size: 38px;
            line-height: 1;
            color: #d9d2c7;
            cursor: pointer;
            transition: color 0.15s ease;
        }

        .star-rating label:hover,
        .star-rating label:hover ~ label,
        .star-rating input:checked ~ label {
            color: #c7a35b;
        }

        .star-rating input:focus-visible + label {
            outline: 2px solid #294333;
            outline-offset: 2px;
            border-radius: 4px;
        }

        .review-field textarea {
            display: block;
            width: 100%;
            min-height: 140px;
            padding: 13px 14px;
            font: inherit;
            font-size: 15px;
            color: #294333;
            background: #ffffff;
            border: 1px solid #d8d0c2;
            border-radius: 8px;
            box-sizing: border-box;
            resize: vertical;
        }

        .review-field textarea:focus {
            outline: none;
            border-color: #c7a35b;
            box-shadow: 0 0 0 3px rgba(199, 163, 91, 0.15);
        }

        .review-actions {
            display: flex;
            align-items: center;
            gap: 18px;
            flex-wrap: wrap;
        }

        .review-actions button {
            background: #294333;
            color: #ffffff;
            border: none;
            padding: 14px 28px;
            border-radius: 6px;
            font: inherit;
            font-weight: 600;
            cursor: pointer;
        }

        .review-actions button:hover {
            background: #3d6650;
        }

        .review-actions a {
            color: #294333;
            font-weight: 600;
        }

        .review-error {
            padding: 14px;
            background: #fce8e8;
            color: #a83232;
            border-radius: 8px;
            margin-bottom: 22px;
        }

        .review-notice {
            padding: 18px;
            background: #f3ece2;
            color: #76602c;
            border-radius: 8px;
            line-height: 1.7;
        }

        .review-list {
            list-style: none;
            margin: 20px 0 0;
            padding: 0;
            display: grid;
            gap: 14px;
        }

        .review-list li {
            display: flex;
            justify-content: space-between;
            align-items: center;
            flex-wrap: wrap;
            gap: 12px;
            padding: 16px 18px;
            background: #ffffff;
            border: 1px solid #ded6c8;
            border-radius: 10px;
        }

        .review-list strong {
            color: #294333;
        }

        .review-list small {
            display: block;
            color: #897567;
            margin-top: 4px;
        }

        .review-list a {
            background: #c7a35b;
            color: #203728;
            padding: 9px 16px;
            border-radius: 6px;
            text-decoration: none;
            font-weight: 600;
            font-size: 13px;
            white-space: nowrap;
        }

        @media (max-width: 600px) {

            .review-summary {
                flex-direction: column;
                align-items: flex-start;
            }

            .star-rating label {
                font-size: 34px;
            }
        }

    </style>

</head>

<body>

<?php include 'header.php'; ?>

<main class="review-page">

    <a class="profile-link"
       href="clientdashboard.php#bookings"
       data-ar="العودة إلى حجوزاتي &larr;">

        &larr; Back to my bookings

    </a>

    <header class="services-heading">

        <p class="services-kicker"
           data-ar="رأيك يهمنا">

            YOUR OPINION MATTERS

        </p>

        <h1 data-ar="اكتب <em>تقييماً</em>">

            Write a <em>Review</em>

        </h1>

        <p data-ar="شارك تجربتك لمساعدة الآخرين على اختيار المحترف المناسب.">

            Share your experience to help others choose the right professional.

        </p>

    </header>


    <?php if (!$booking_id): ?>

        <!-- No booking selected: list bookings waiting for a review -->

        <div class="review-card">

            <?php if (empty($waiting)): ?>

                <p class="review-notice"
                   data-ar="ليس لديك حجوزات مكتملة بانتظار التقييم. يمكنك التقييم بعد أن يُكمل مقدم الخدمة حجزك.">

                    You have no completed bookings waiting for a review.
                    You can review a booking after the provider marks it as completed.

                </p>

            <?php else: ?>

                <p data-ar="اختر الحجز الذي تريد تقييمه:">

                    Choose the booking you want to review:

                </p>

                <ul class="review-list">

                    <?php foreach ($waiting as $item): ?>

                        <li>

                            <div>

                                <strong><?= e($item['service_name']) ?></strong>

                                <small>
                                    <?= e($item['provider_name']) ?>
                                    &middot;
                                    <?= e(date('d M Y', strtotime($item['event_date']))) ?>
                                </small>

                            </div>

                            <a href="addreview.php?booking_id=<?= (int) $item['id'] ?>"
                               data-ar="اكتب تقييماً">

                                Write a Review

                            </a>

                        </li>

                    <?php endforeach; ?>

                </ul>

            <?php endif; ?>

        </div>

    <?php elseif (!$booking): ?>

        <!-- The booking cannot be reviewed -->

        <div class="review-card">

            <p class="review-notice"
               data-ar="لا يمكن تقييم هذا الحجز. يمكنك تقييم حجوزاتك المكتملة فقط.">

                This booking cannot be reviewed. You can only review your own completed bookings.

            </p>

        </div>

    <?php elseif ($already_reviewed): ?>

        <!-- Already reviewed -->

        <div class="review-card">

            <p class="review-notice"
               data-ar="لقد قمت بتقييم هذا الحجز من قبل. شكراً لك!">

                You have already reviewed this booking. Thank you!

            </p>

        </div>

    <?php else: ?>

        <!-- Review form -->

        <div class="review-card">

            <div class="review-summary">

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
                        <span data-ar="تاريخ المناسبة:">Event date:</span>
                        <?= e(date('d M Y', strtotime($booking['event_date']))) ?>
                    </p>

                </div>

            </div>


            <?php if ($error !== ''): ?>

                <p class="review-error" role="alert">
                    <?= e($error) ?>
                </p>

            <?php endif; ?>


            <form action="addreview.php?booking_id=<?= (int) $booking['id'] ?>"
                  method="post">

                <input type="hidden"
                       name="csrf_token"
                       value="<?= e($_SESSION['review_csrf']) ?>">

                <input type="hidden"
                       name="booking_id"
                       value="<?= (int) $booking['id'] ?>">


                <!-- Rating -->

                <div class="review-field">

                    <span class="review-label"
                          id="rating-label"
                          data-ar="تقييمك">

                        Your rating

                    </span>

                    <div class="star-rating"
                         role="radiogroup"
                         aria-labelledby="rating-label">

                        <?php for ($i = 5; $i >= 1; $i--): ?>

                            <input type="radio"
                                   id="star-<?= $i ?>"
                                   name="rating"
                                   value="<?= $i ?>"
                                    <?= (int) $rating === $i ? 'checked' : '' ?>
                                   required>

                            <label for="star-<?= $i ?>"
                                   title="<?= $i ?> / 5">&#9733;</label>

                        <?php endfor; ?>

                    </div>

                </div>


                <!-- Comment -->

                <div class="review-field">

                    <label for="review-comment"
                           data-ar="تعليقك">

                        Your comment

                    </label>

                    <textarea id="review-comment"
                              name="comment"
                              maxlength="2000"
                              placeholder="How was your experience?"
                              data-ph-en="How was your experience?"
                              data-ph-ar="كيف كانت تجربتك؟"
                              required><?= e($comment) ?></textarea>

                </div>


                <div class="review-actions">

                    <button type="submit"
                            data-ar="إرسال التقييم">

                        Submit Review

                    </button>

                    <a href="clientdashboard.php#bookings"
                       data-ar="إلغاء">

                        Cancel

                    </a>

                </div>

            </form>

        </div>

    <?php endif; ?>

</main>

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
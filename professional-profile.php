<?php
require_once __DIR__ . '/config.php';

// Get provider ID
$id = filter_input(INPUT_GET, 'id', FILTER_VALIDATE_INT);

// Get selected service ID (optional)
$selected_service_id = filter_input(INPUT_GET, 'service', FILTER_VALIDATE_INT);

$provider = null;
$services = [];
$display_services = [];
$is_filtered = false;
$reviews = [];
$notFound = true;
$review_count = 0;
$average_rating = null;

// Service categories
$categories = [
        'photography' => [
                'en' => 'Photography',
                'ar' => 'التصوير',
                'image' => 'images/photography.png'
        ],
        'music' => [
                'en' => 'DJ & Music',
                'ar' => 'دي جي وموسيقى',
                'image' => 'images/music.png'
        ],
        'decoration' => [
                'en' => 'Decoration',
                'ar' => 'الديكور',
                'image' => 'images/event-hero.png'
        ],
        'catering' => [
                'en' => 'Catering',
                'ar' => 'الضيافة',
                'image' => 'images/catering.png'
        ],
        'planning' => [
                'en' => 'Event Planning',
                'ar' => 'تنظيم الفعاليات',
                'image' => 'images/planning.png'
        ]
];

// Get provider information
if ($id && $id > 0) {

    $stmt = db()->prepare(
            "SELECT id, name
         FROM users
         WHERE id = ?
         AND role = 'provider'"
    );

    $stmt->execute([$id]);

    $provider = $stmt->fetch();

    if ($provider) {

        $notFound = false;

        // Get provider services
        $stmt = db()->prepare(
                "SELECT id, service_name, service_type,
                    description, price, service_image
             FROM services
             WHERE provider_id = ? AND status = 'approved'
             ORDER BY created_at DESC, id DESC"
        );

        $stmt->execute([$id]);

        $services = $stmt->fetchAll();

        // Decide which services to display:
        // if a valid service of this provider was selected, show only it
        $display_services = $services;

        if ($selected_service_id && $selected_service_id > 0) {

            foreach ($services as $candidate) {

                if ((int) $candidate['id'] === $selected_service_id) {

                    $display_services = [$candidate];
                    $is_filtered = true;
                    break;

                }

            }

        }


        // Get verified customer reviews
        $stmt = db()->prepare(
                "SELECT
                r.id,
                r.rating,
                r.comment,
                r.created_at,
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

        $stmt->execute([$id]);

        $reviews = $stmt->fetchAll();

        $review_count = count($reviews);

        if ($review_count > 0) {

            $average_rating =
                    array_sum(array_column($reviews, 'rating'))
                    / $review_count;

        }

    }

}

if ($notFound) {
    http_response_code(404);
}

?>

<!DOCTYPE html>
<html lang="en">

<head>

    <meta charset="utf-8">

    <meta name="viewport"
          content="width=device-width, initial-scale=1.0">

    <?php if ($notFound): ?>

        <title data-ar="غير موجود - بيت المناسبات">
            Not Found - The Event House
        </title>

    <?php else: ?>

        <title>
            <?= e($provider['name']) ?> - The Event House
        </title>

    <?php endif; ?>

    <link rel="stylesheet" href="style.css?v=16">

    <style>

        .profile-page .profile-layout {
            gap: 56px;
            padding: 32px;
            background: #ffffff;
            border: 1px solid #eadfce;
            border-radius: 28px;
            box-shadow: 0 24px 60px
            rgba(73, 57, 46, 0.08);
            margin-bottom: 35px;
        }

        .profile-page .profile-layout img {
            width: 100%;
            height: 520px;
            object-fit: cover;
            border-radius: 20px;
            box-shadow: 0 18px 40px
            rgba(41, 67, 51, 0.18);
        }

        .profile-layout figcaption {
            text-align: center;
            margin-top: 12px;
            color: #626862;
        }

        .profile-copy .professional-service {
            display: inline-block;
            margin: 0;
            padding: 6px 16px;
            border-radius: 999px;
            background: #f3ece2;
            color: #76602c;
            font-size: 12px;
            font-weight: 600;
            letter-spacing: 0.5px;
            text-transform: none;
        }

        .profile-copy h2 {
            margin: 18px 0 12px;
            color: #294333;
            font-size: clamp(28px, 4vw, 44px);
        }

        .profile-copy .professional-location {
            display: flex;
            align-items: center;
            gap: 8px;
            margin: 0 0 20px;
        }

        .profile-copy .professional-location::before {
            content: "";
            width: 8px;
            height: 8px;
            border-radius: 50%;
            background: #c7a35b;
        }

        .profile-copy > p:not([class]) {
            max-width: 460px;
            color: #626862;
            font-size: 16px;
            line-height: 1.8;
        }

        .profile-price {
            margin: 22px 0;
            font-size: 25px;
            font-weight: 600;
            color: #967135;
        }

        .profile-actions {
            display: flex;
            flex-wrap: wrap;
            align-items: center;
            gap: 14px;
            margin-top: 32px;
            padding-top: 28px;
            border-top: 1px solid #eadfce;
        }

        .profile-copy .booking-link {
            display: inline-flex;
            align-items: center;
            gap: 14px;
            margin: 0;
            padding: 15px 30px;
            border-radius: 999px;
            background: linear-gradient(
                    135deg, #294333, #3d6650
            );
            color: #fff8ed;
            font-size: 15px;
            font-weight: 600;
            box-shadow: 0 10px 24px
            rgba(41, 67, 51, 0.28);
            transition: transform 0.25s ease,
            box-shadow 0.25s ease;
        }

        .profile-copy .booking-link:hover {
            transform: translateY(-3px);
            box-shadow: 0 16px 30px
            rgba(41, 67, 51, 0.36);
            text-decoration: none;
        }

        .profile-copy .booking-link::after {
            content: "\2192";
            display: grid;
            place-items: center;
            width: 28px;
            height: 28px;
            border-radius: 50%;
            background: #d5b36b;
            color: #203728;
            font-size: 15px;
        }

        :dir(rtl) .profile-copy .booking-link::after {
            content: "\2190";
        }

        .empty-profile-services {
            padding: 50px 25px;
            background: #fffdf8;
            border: 1px solid #eadfce;
            border-radius: 20px;
            text-align: center;
        }


        /* Link to show all services of the provider */

        .show-all-services {
            display: inline-block;
            margin: 0 0 25px;
            color: #294333;
            font-size: 14px;
            font-weight: 600;
            text-decoration: underline;
        }


        /* Provider rating summary */

        .public-rating-summary {
            display: flex;
            flex-wrap: wrap;
            align-items: center;
            gap: 15px;
            padding: 18px 24px;
            margin: 0 0 35px;
            background: #fffdf8;
            border: 1px solid #eadfce;
            border-radius: 14px;
        }

        .public-rating-stars {
            color: #c7a35b;
            font-size: 26px;
            letter-spacing: 3px;
            white-space: nowrap;
        }

        .public-rating-stars .empty-star {
            color: #d9d2c7;
        }

        .public-rating-value {
            font-size: 20px;
            font-weight: 600;
            color: #967135;
        }

        .public-rating-count {
            font-size: 14px;
            color: #897567;
        }

        .public-review-link {
            color: #294333;
            font-size: 14px;
            font-weight: 600;
            margin-inline-start: auto;
            text-decoration: underline;
        }

        .public-no-rating {
            color: #897567;
            font-size: 14px;
        }


        /* Available services heading */

        .public-services-title {
            font-size: 32px;
            color: #493427;
            margin: 30px 0 22px;
        }


        /* Public customer reviews */

        .public-reviews {
            margin-top: 55px;
            padding-top: 35px;
            border-top: 1px solid #eadfce;
            scroll-margin-top: 30px;
        }

        .public-reviews h2 {
            font-size: clamp(28px, 4vw, 40px);
            color: #493427;
            margin-bottom: 12px;
        }

        .public-reviews-intro {
            color: #897567;
            margin-bottom: 28px;
            line-height: 1.7;
        }

        .public-review-list {
            display: grid;
            gap: 20px;
        }

        .public-review-card {
            padding: 28px;
            background: #fffdf8;
            border: 1px solid #eadfce;
            border-radius: 18px;
        }

        .public-review-header {
            display: flex;
            align-items: flex-start;
            justify-content: space-between;
            flex-wrap: wrap;
            gap: 15px;
        }

        .public-review-author {
            display: flex;
            align-items: center;
            gap: 14px;
        }

        .public-review-avatar {
            display: grid;
            place-items: center;
            flex-shrink: 0;
            width: 48px;
            height: 48px;
            background: #e9e5d9;
            color: #294333;
            border-radius: 50%;
            font-size: 20px;
            font-weight: 600;
        }

        .public-review-author h3 {
            color: #493427;
            font-size: 21px;
            margin: 0 0 5px;
        }
        .profile-page .public-reviews {
            display: block;
            width: 100%;
            box-sizing: border-box;
            text-align: left;
        }

        .profile-page .public-reviews h2 {
            width: 100%;
            text-align: left;
            margin-bottom: 12px;
        }

        .profile-page .public-reviews-intro {
            display: block;
            width: 100%;
            max-width: none;
            margin-bottom: 25px;
        }

        .profile-page .public-review-list {
            display: grid;
            grid-template-columns: minmax(0, 1fr);
            width: 100%;
            max-width: none;
            padding: 0;
            margin: 0;
            background: transparent;
            border: none;
            box-shadow: none;
        }

        .profile-page .public-review-card {
            width: 100%;
            max-width: none;
            box-sizing: border-box;
            margin: 0;
        }

        .profile-page .public-review-comment {
            width: 100%;
            max-width: none;
        }

        .profile-page .public-review-header {
            display: flex;
            justify-content: space-between;
            flex-wrap: wrap;
        }

        .profile-page .public-services-title {
            font-family: Georgia, serif;
            font-weight: 400;
        }

        :dir(rtl) .profile-page .public-reviews,
        :dir(rtl) .profile-page .public-reviews h2 {
            text-align: right;
        }

        .public-verified {
            display: inline-block;
            color: #3d6650;
            font-size: 12px;
            font-weight: 600;
            background: #e4efe4;
            padding: 5px 10px;
            border-radius: 20px;
        }

        .public-review-rating {
            color: #967135;
            font-size: 14px;
            font-weight: 600;
        }

        .public-review-service {
            color: #897567;
            font-size: 14px;
            margin-top: 20px;
        }

        .public-review-comment {
            color: #626862;
            font-size: 16px;
            line-height: 1.8;
            margin: 18px 0;
            overflow-wrap: anywhere;
            white-space: pre-wrap;
        }

        .public-review-date {
            color: #897567;
            font-size: 12px;
        }

        .public-empty-reviews {
            padding: 35px 25px;
            border: 1px solid #eadfce;
            border-radius: 16px;
            background: #fffdf8;
            text-align: center;
        }

        .public-empty-reviews h3 {
            color: #294333;
            margin-bottom: 10px;
        }


        /* Responsive design */

        @media (max-width: 700px) {

            .profile-page .profile-layout {
                padding: 20px;
                gap: 24px;
            }

            .profile-page .profile-layout img {
                height: 340px;
            }

            .profile-actions {
                flex-direction: column;
                align-items: stretch;
            }

            .profile-copy .booking-link {
                justify-content: center;
                text-align: center;
            }

            .public-rating-summary {
                padding: 16px;
                gap: 10px;
            }

            .public-review-link {
                margin-inline-start: 0;
                width: 100%;
            }

            .public-review-card {
                padding: 20px;
            }

            .public-rating-stars {
                font-size: 22px;
            }

        }

    </style>

</head>

<body>

<?php include 'header.php'; ?>

<main class="profile-page">

    <!-- Provider Not Found -->

    <?php if ($notFound): ?>

        <header class="services-heading">

            <h1 data-ar="المحترف غير موجود">
                Professional not found
            </h1>

            <p>
                <a class="profile-link"
                   href="professionals.php"
                   data-ar="العودة إلى المحترفين">

                    &larr; Back to professionals

                </a>
            </p>

        </header>

    <?php else: ?>

        <!-- Back Link -->

        <a class="profile-link"
           href="professionals.php"
           data-ar="العودة إلى المحترفين">

            &larr; Back to professionals

        </a>


        <!-- Provider Information -->

        <header class="services-heading">

            <p class="services-kicker"
               data-ar="مقدم الخدمة">

                MEET YOUR PROFESSIONAL

            </p>

            <h1>

                <?= e($provider['name']) ?>

            </h1>

            <p>

                <?= count($services) ?>

                <span data-ar="خدمة متاحة">
                    available service(s)
                </span>

            </p>

        </header>


        <!-- Average Rating -->

        <div class="public-rating-summary">

            <?php if ($review_count > 0): ?>

                <div class="public-rating-stars"
                     aria-hidden="true">

                    <?php for ($i = 1; $i <= 5; $i++): ?>

                        <span class="<?= $i > round($average_rating)
                                ? 'empty-star'
                                : '' ?>">

                            &#9733;

                        </span>

                    <?php endfor; ?>

                </div>

                <strong class="public-rating-value">

                    <?= number_format($average_rating, 1) ?> / 5

                </strong>

                <span class="public-rating-count">

                    (<?= $review_count ?>

                    <span data-ar="تقييم">
                        review(s)
                    </span>)

                </span>

                <a class="public-review-link"
                   href="#customer-reviews"
                   data-ar="عرض تقييمات العملاء">

                    Read customer reviews &rarr;

                </a>

            <?php else: ?>

                <div class="public-rating-stars"
                     aria-hidden="true">

                    <?php for ($i = 1; $i <= 5; $i++): ?>

                        <span class="empty-star">
                            &#9733;
                        </span>

                    <?php endfor; ?>

                </div>

                <span class="public-no-rating"
                      data-ar="لا توجد تقييمات بعد">

                    Not rated yet

                </span>

            <?php endif; ?>

        </div>


        <!-- Provider Services -->

        <h2 class="public-services-title"
            data-ar="<?= $is_filtered ? 'الخدمة المختارة' : 'الخدمات المتاحة' ?>">

            <?= $is_filtered ? 'Selected Service' : 'Available Services' ?>

        </h2>

        <?php if ($is_filtered && count($services) > 1): ?>

            <a class="show-all-services"
               href="professional-profile.php?id=<?= (int) $provider['id'] ?>"
               data-ar="عرض جميع خدمات مقدم الخدمة &larr;">

                View all services from this provider &rarr;

            </a>

        <?php endif; ?>

        <?php if (empty($services)): ?>

            <div class="empty-profile-services">

                <h2 data-ar="لا توجد خدمات متاحة">

                    No services available

                </h2>

                <p data-ar="لم يضف مقدم الخدمة أي خدمات حتى الآن.">

                    This provider has not added any services yet.

                </p>

            </div>

        <?php else: ?>

            <?php foreach ($display_services as $service): ?>

                <?php

                $category = $categories[$service['service_type']] ?? [
                        'en' => 'Event Service',
                        'ar' => 'خدمة مناسبات',
                        'image' => 'images/event-hero.png'
                ];

                $image = !empty($service['service_image'])
                        ? $service['service_image']
                        : $category['image'];

                ?>

                <div class="profile-layout"
                     id="service-<?= (int) $service['id'] ?>">


                    <!-- Service Image -->

                    <figure>

                        <img
                                src="<?= e($image) ?>"
                                alt="<?= e($service['service_name']) ?>"
                                width="600"
                                height="480"
                                loading="lazy">

                        <figcaption>

                            <?= e($service['service_name']) ?>

                        </figcaption>

                    </figure>


                    <!-- Service Details -->

                    <div class="profile-copy">

                        <p class="professional-service"
                           data-ar="<?= e($category['ar']) ?>">

                            <?= e($category['en']) ?>

                        </p>

                        <h2>

                            <?= e($service['service_name']) ?>

                        </h2>


                        <!-- Provider Name -->

                        <p class="professional-location">

                            <span data-ar="مقدم الخدمة:">

                                Provided by:

                            </span>

                            <?= e($provider['name']) ?>

                        </p>


                        <!-- Description -->

                        <p>

                            <?= e($service['description']) ?>

                        </p>


                        <!-- Service Price -->

                        <p class="profile-price">

                            <?= number_format(
                                    (float) $service['price'], 2
                            ) ?>

                            ILS

                        </p>


                        <!-- Booking Button -->

                        <div class="profile-actions">

                            <a class="booking-link"
                               href="booking.php?service_id=<?= (int) $service['id'] ?>"
                               data-ar="احجز الآن">

                                Book Now

                            </a>

                        </div>

                    </div>

                </div>

            <?php endforeach; ?>

        <?php endif; ?>


        <!-- Public Customer Reviews -->

        <section class="public-reviews"
                 id="customer-reviews"
                 aria-labelledby="customer-reviews-title">

            <h2 id="customer-reviews-title"
                data-ar="تقييمات العملاء">

                Customer <em>Reviews</em>

            </h2>

            <p class="public-reviews-intro"
               data-ar="تجارب حقيقية من عملاء أتموا حجوزاتهم مع مقدم الخدمة.">

                Real experiences from clients who
                completed bookings with this provider.

            </p>


            <?php if (empty($reviews)): ?>

                <div class="public-empty-reviews">

                    <h3 data-ar="لا توجد تقييمات بعد">

                        No reviews yet

                    </h3>

                    <p data-ar="لم يحصل مقدم الخدمة على أي تقييمات حتى الآن.">

                        This provider has not received
                        any reviews yet.

                    </p>

                </div>

            <?php else: ?>

                <div class="public-review-list">

                    <?php foreach ($reviews as $review): ?>

                        <article class="public-review-card">

                            <div class="public-review-header">


                                <!-- Client Information -->

                                <div class="public-review-author">

                                    <span class="public-review-avatar"
                                          aria-hidden="true">

                                        <?= e(
                                                mb_strtoupper(
                                                        mb_substr(
                                                                $review['client_name'],
                                                                0,
                                                                1,
                                                                'UTF-8'
                                                        ),
                                                        'UTF-8'
                                                )
                                        ) ?>

                                    </span>

                                    <div>

                                        <h3>

                                            <?= e($review['client_name']) ?>

                                        </h3>

                                        <span class="public-verified"
                                              data-ar="حجز موثّق">

                                            &#10003; Verified Booking

                                        </span>

                                    </div>

                                </div>


                                <!-- Review Stars -->

                                <div>

                                    <div class="public-rating-stars"
                                         aria-hidden="true">

                                        <?php for ($i = 1; $i <= 5; $i++): ?>

                                            <span class="<?= $i > (int) $review['rating']
                                                    ? 'empty-star'
                                                    : '' ?>">

                                                &#9733;

                                            </span>

                                        <?php endfor; ?>

                                    </div>

                                    <span class="public-review-rating">

                                        <?= (int) $review['rating'] ?> / 5

                                    </span>

                                </div>

                            </div>


                            <!-- Reviewed Service -->

                            <p class="public-review-service">

                                <span data-ar="الخدمة:">
                                    Service:
                                </span>

                                <?= e($review['service_name']) ?>

                            </p>


                            <!-- Review Comment -->

                            <p class="public-review-comment"><?= e($review['comment']) ?></p>


                            <!-- Review Date -->

                            <p class="public-review-date">

                                <span data-ar="تاريخ التقييم:">
                                    Reviewed on:
                                </span>

                                <?= e(
                                        date(
                                                'd M Y',
                                                strtotime($review['created_at'])
                                        )
                                ) ?>

                            </p>

                        </article>

                    <?php endforeach; ?>

                </div>

            <?php endif; ?>

        </section>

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

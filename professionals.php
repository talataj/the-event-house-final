<?php
require_once __DIR__ . '/config.php';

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

// Get selected service category
$type = $_GET['type'] ?? 'all';

// Validate category
if (
        !is_string($type) ||
        ($type !== 'all' && !isset($categories[$type]))
) {
    $type = 'all';
}

// Get search term
$q = $_GET['q'] ?? '';

if (!is_string($q)) {
    $q = '';
}

$q = trim(mb_substr($q, 0, 100, 'UTF-8'));

// Get services, providers and ratings
$sql = "
    SELECT
        services.id AS service_id,
        services.provider_id,
        services.service_name,
        services.service_type,
        services.description,
        services.price,
        services.service_image,

        users.name AS provider_name,

        ratings.average_rating,

        COALESCE(ratings.review_count, 0)
            AS review_count

    FROM services

    INNER JOIN users
        ON services.provider_id = users.id

    LEFT JOIN (

        SELECT
            s.provider_id,

            AVG(r.rating) AS average_rating,

            COUNT(r.id) AS review_count

        FROM reviews r

        INNER JOIN bookings b
            ON r.booking_id = b.id

        INNER JOIN services s
            ON b.service_id = s.id

        WHERE b.status = 'completed'

        GROUP BY s.provider_id

    ) AS ratings

        ON services.provider_id = ratings.provider_id

    WHERE users.role = 'provider' AND services.status = 'approved'
";

$params = [];

// Filter by category
if ($type !== 'all') {

    $sql .= " AND services.service_type = ?";

    $params[] = $type;
}

// Search by service name, description or provider name
if ($q !== '') {

    // Escape LIKE wildcards typed by the user
    $like = '%' . str_replace(
                    ['\\', '%', '_'],
                    ['\\\\', '\\%', '\\_'],
                    $q
            ) . '%';

    // Categories whose Arabic or English name matches the search
    // (so searching "ديكور" or "decor" finds Decoration services)
    $matched_types = [];

    foreach ($categories as $key => $category) {

        if (
                mb_stripos($category['ar'], $q, 0, 'UTF-8') !== false ||
                mb_stripos($category['en'], $q, 0, 'UTF-8') !== false
        ) {
            $matched_types[] = $key;
        }
    }

    $type_condition = '';

    if (!empty($matched_types)) {

        $placeholders = implode(
                ',',
                array_fill(0, count($matched_types), '?')
        );

        $type_condition =
                " OR services.service_type IN ($placeholders)";
    }

    $sql .= "
        AND (
            services.service_name LIKE ?
            OR services.description LIKE ?
            OR users.name LIKE ?
            $type_condition
        )
    ";

    $params[] = $like;
    $params[] = $like;
    $params[] = $like;

    foreach ($matched_types as $matched_type) {
        $params[] = $matched_type;
    }
}

// Keep the search term in the category links
$q_param = $q !== '' ? '&q=' . urlencode($q) : '';

$sql .= "
    ORDER BY services.created_at DESC,
             services.id DESC
";

$stmt = db()->prepare($sql);

$stmt->execute($params);

$services = $stmt->fetchAll();

?>

<!DOCTYPE html>
<html lang="en">

<head>

    <meta charset="utf-8">

    <meta name="viewport"
          content="width=device-width, initial-scale=1.0">

    <title data-ar="المحترفون - بيت المناسبات">
        Professionals - The Event House
    </title>

    <link rel="stylesheet" href="style.css?v=17">

    <style>

        /* Search bar */

        .directory-search {
            display: flex;
            gap: 10px;
            max-width: 560px;
            margin: 20px 0 0;
        }

        .directory-search input[type="search"] {
            flex: 1;
            min-width: 0;
            padding: 12px 18px;
            font: inherit;
            font-size: 14px;
            color: #284739;
            background: #ffffff;
            border: 1px solid #d8d0c2;
            border-radius: 999px;
            outline: none;
        }

        .directory-search input[type="search"]:focus {
            border-color: #c7a35b;
            box-shadow: 0 0 0 3px rgba(199, 163, 91, 0.15);
        }

        .directory-search button {
            padding: 12px 24px;
            font: inherit;
            font-size: 14px;
            font-weight: 700;
            color: #203728;
            background: #c7a35b;
            border: none;
            border-radius: 999px;
            cursor: pointer;
            transition: background 0.2s ease;
        }

        .directory-search button:hover {
            background: #b6944e;
        }

        .search-summary {
            margin: 14px 0 0;
            font-size: 14px;
            color: #897567;
        }

        .search-summary a {
            color: #284739;
            font-weight: 600;
            margin-inline-start: 8px;
        }

        .dynamic-filters {
            display: flex;
            flex-wrap: wrap;
            gap: 10px;
            margin: 20px 0 35px;
        }

        .dynamic-filters a {
            display: inline-block;
            padding: 10px 18px;
            border: 1px solid #d8d0c2;
            border-radius: 30px;
            color: #284739;
            text-decoration: none;
            transition: 0.2s ease;
        }

        .dynamic-filters a:hover,
        .dynamic-filters a.active {
            background: #284739;
            border-color: #284739;
            color: white;
        }

        .service-price {
            font-size: 18px;
            font-weight: bold;
            color: #967135;
            margin: 12px 0;
        }

        .empty-services {
            grid-column: 1 / -1;
            text-align: center;
            padding: 50px 20px;
            background: #fffdf8;
            border: 1px solid #ded6c8;
            border-radius: 12px;
        }

        .directory-photo {
            object-fit: cover;
        }


        /* Provider rating */

        .professional-card .directory-rating {
            display: flex;
            align-items: center;
            flex-wrap: wrap;
            gap: 7px;
            margin: 12px 0 16px;
        }

        .directory-rating-stars {
            display: inline-flex;
            align-items: center;
            gap: 2px;
            font-size: 18px;
            color: #c7a35b;
            white-space: nowrap;
            line-height: 1;
        }

        .directory-rating-stars .empty-star {
            color: #d9d2c7;
        }

        .directory-rating-value {
            color: #967135;
            font-size: 14px;
            font-weight: 600;
        }

        .directory-rating-count {
            font-size: 12px;
            color: #897567;
        }

        .directory-no-rating {
            font-size: 12px;
            color: #897567;
        }

        .directory-rating-label {
            display: block;
            width: 100%;
            color: #897567;
            font-size: 10px;
            letter-spacing: 0.4px;
            text-transform: uppercase;
        }

        .directory-review-link {
            text-decoration: none;
        }

        .directory-review-link:hover {
            text-decoration: underline;
        }

    </style>

</head>

<body>

<?php include 'header.php'; ?>

<main class="professionals-directory">

    <header class="services-heading">

        <p class="services-kicker"
           data-ar="اعثر على فريقك">

            FIND YOUR PEOPLE

        </p>

        <h1 data-ar="المحترفون <em>المحليون</em>">

            Local <em>Professionals</em>

        </h1>

        <p data-ar="اكتشف المواهب وراء احتفالك القادم.">

            Discover the talent behind your next celebration.

        </p>

    </header>


    <!-- Service Filters -->

    <fieldset class="directory-filters">

        <legend data-ar="تصفح حسب الخدمة">

            Browse by service

        </legend>

        <!-- Search -->

        <form class="directory-search"
              action="professionals.php"
              method="get"
              role="search">

            <?php if ($type !== 'all'): ?>

                <input type="hidden"
                       name="type"
                       value="<?= e($type) ?>">

            <?php endif; ?>

            <input type="search"
                   name="q"
                   value="<?= e($q) ?>"
                   maxlength="100"
                   placeholder="Search by service or provider name"
                   data-ph-en="Search by service or provider name"
                   data-ph-ar="ابحث باسم الخدمة أو مقدم الخدمة"
                   aria-label="Search">

            <button type="submit"
                    data-ar="بحث">

                Search

            </button>

        </form>

        <?php if ($q !== ''): ?>

            <p class="search-summary">

                <?= count($services) ?>

                <span data-ar="نتيجة لـ">
                    result(s) for
                </span>

                "<?= e($q) ?>"

                <a href="professionals.php<?= $type !== 'all' ? '?type=' . urlencode($type) : '' ?>"
                   data-ar="مسح البحث">

                    Clear search

                </a>

            </p>

        <?php endif; ?>


        <div class="dynamic-filters">

            <a href="professionals.php<?= $q !== '' ? '?q=' . urlencode($q) : '' ?>"
               class="<?= $type === 'all' ? 'active' : '' ?>"
               data-ar="كل المحترفين">

                All Professionals

            </a>

            <?php foreach ($categories as $key => $category): ?>

                <a href="professionals.php?type=<?= urlencode($key) ?><?= $q_param ?>"
                   class="<?= $type === $key ? 'active' : '' ?>"
                   data-ar="<?= e($category['ar']) ?>">

                    <?= e($category['en']) ?>

                </a>

            <?php endforeach; ?>

        </div>


        <!-- Services from Database -->

        <div class="directory-grid professionals-grid">

            <?php if (empty($services)): ?>

                <div class="empty-services">

                    <h2 data-ar="لا توجد خدمات متاحة">

                        No services available

                    </h2>

                    <?php if ($q !== ''): ?>

                        <p data-ar="لم نجد نتائج مطابقة لبحثك. جرّب كلمات مختلفة.">

                            No results match your search. Try different words.

                        </p>

                    <?php else: ?>

                        <p data-ar="لا توجد خدمات ضمن هذا التصنيف حاليًا.">

                            There are no services in this category yet.

                        </p>

                    <?php endif; ?>

                    <a class="profile-link"
                       href="professionals.php"
                       data-ar="عرض جميع الخدمات">

                        View all services &rarr;

                    </a>

                </div>

            <?php else: ?>

                <?php foreach ($services as $service): ?>

                    <?php

                    $category =
                            $categories[$service['service_type']] ?? [
                            'en' => 'Event Service',
                            'ar' => 'خدمة مناسبات',
                            'image' => 'images/event-hero.png'
                    ];

                    $image = !empty($service['service_image'])
                            ? $service['service_image']
                            : $category['image'];

                    $review_count = (int) $service['review_count'];

                    $average_rating =
                            $service['average_rating'] !== null
                                    ? (float) $service['average_rating']
                                    : null;

                    // Profile link: pass BOTH provider id and service id
                    $profile_url =
                            'professional-profile.php?id='
                            . (int) $service['provider_id']
                            . '&service='
                            . (int) $service['service_id']
                            . '#service-'
                            . (int) $service['service_id'];

                    ?>

                    <article class="directory-card professional-card"
                             data-service="<?= e($service['service_type']) ?>"
                             id="service-<?= (int) $service['service_id'] ?>">


                        <!-- Service Image -->

                        <img class="directory-photo"
                             src="<?= e($image) ?>"
                             alt="<?= e($service['service_name']) ?>"
                             loading="lazy"
                             width="600"
                             height="400">


                        <!-- Service Category -->

                        <p class="professional-service"
                           data-ar="<?= e($category['ar']) ?>">

                            <?= e($category['en']) ?>

                        </p>


                        <!-- Service Name -->

                        <h2>

                            <?= e($service['service_name']) ?>

                        </h2>


                        <!-- Provider Name -->

                        <p class="professional-location">

                            <span data-ar="مقدم الخدمة:">

                                Provided by:

                            </span>

                            <?= e($service['provider_name']) ?>

                        </p>


                        <!-- Provider Rating -->

                        <div class="directory-rating">

                            <span class="directory-rating-label"
                                  data-ar="تقييم مقدم الخدمة">

                                Provider Rating

                            </span>

                            <?php if (
                                    $review_count > 0 &&
                                    $average_rating !== null
                            ): ?>

                                <!-- Rating Stars -->

                                <span class="directory-rating-stars"
                                      aria-hidden="true">

                                    <?php for ($i = 1; $i <= 5; $i++): ?>

                                        <span class="<?= $i > round($average_rating)
                                                ? 'empty-star'
                                                : '' ?>">

                                            &#9733;

                                        </span>

                                    <?php endfor; ?>

                                </span>


                                <!-- Average Rating -->

                                <strong class="directory-rating-value">

                                    <?= number_format($average_rating, 1) ?>/5

                                </strong>


                                <!-- Review Count -->

                                <a class="directory-rating-count directory-review-link"
                                   href="professional-profile.php?id=<?= (int) $service['provider_id'] ?>#customer-reviews">

                                    (<?= $review_count ?>

                                    <span data-ar="تقييم">

                                        <?= $review_count === 1
                                                ? 'review'
                                                : 'reviews' ?>

                                    </span>)

                                </a>


                            <?php else: ?>

                                <!-- No Reviews -->

                                <span class="directory-rating-stars"
                                      aria-hidden="true">

                                    <?php for ($i = 1; $i <= 5; $i++): ?>

                                        <span class="empty-star">

                                            &#9733;

                                        </span>

                                    <?php endfor; ?>

                                </span>

                                <span class="directory-no-rating"
                                      data-ar="لا توجد تقييمات بعد">

                                    Not rated yet

                                </span>

                            <?php endif; ?>

                        </div>


                        <!-- Description -->

                        <p class="professional-description">

                            <?= e($service['description']) ?>

                        </p>


                        <!-- Price -->

                        <p class="service-price">

                            <?= number_format(
                                    (float) $service['price'],
                                    2
                            ) ?>

                            ILS

                        </p>


                        <!-- Provider Profile (with selected service) -->

                        <a class="profile-link"
                           href="<?= e($profile_url) ?>"
                           data-ar="عرض الملف &larr;">

                            View Profile &rarr;

                        </a>

                    </article>

                <?php endforeach; ?>

            <?php endif; ?>

        </div>

    </fieldset>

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

<?php
require_once __DIR__ . '/config.php';
require_once __DIR__ . '/content.php';

$homeContent = load_page_content('home');

// Service categories (names + default images)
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

// Featured professionals: the latest service of each provider (max 3)
$featured = [];

try {

    $stmt = db()->query(
            "SELECT
            s.id AS service_id,
            s.provider_id,
            s.service_name,
            s.service_type,
            s.description,
            s.service_image,
            u.name AS provider_name
         FROM services s
         INNER JOIN users u
            ON s.provider_id = u.id
         WHERE u.role = 'provider' AND s.status = 'approved'
           AND s.id = (
                SELECT MAX(s2.id)
                FROM services s2
                WHERE s2.provider_id = s.provider_id AND s2.status = 'approved'
           )
         ORDER BY s.id DESC
         LIMIT 3"
    );

    $featured = $stmt->fetchAll();

} catch (PDOException $ex) {

    error_log($ex->getMessage());
    $featured = [];

}
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width,initial-scale=1.0">
    <title>The Event House</title>
    <link rel="stylesheet" href="style.css">
    <style>
        .featured-empty {
            grid-column: 1 / -1;
            text-align: center;
            padding: 40px 20px;
            background: #fffdf8;
            border: 1px solid #ded6c8;
            border-radius: 12px;
            color: #897567;
        }
    </style>
</head>
<body>
<?php include 'header.php'; ?>

<section class="hero">
    <div class="hero-copy">
        <span class="eyebrow" data-ar="<?= content_ar($homeContent, 'hero_eyebrow') ?>"><?= content_en($homeContent, 'hero_eyebrow') ?></span>
        <h1 data-ar="<?= content_ar($homeContent, 'hero_title') ?>"><?= content_en($homeContent, 'hero_title') ?></h1>
        <p data-ar="<?= content_ar($homeContent, 'hero_description') ?>"><?= content_en($homeContent, 'hero_description') ?></p>
        <a href="services.php" data-ar="<?= content_ar($homeContent, 'hero_button') ?>"><?= content_en($homeContent, 'hero_button') ?></a>
        <div class="service-tags" aria-label="Event services">
            <span data-ar="التصوير">Photography</span>
            <span data-ar="دي جي وموسيقى">DJ &amp; Music</span>
            <span data-ar="الديكور">Decoration</span>
            <span data-ar="الضيافة">Catering</span>
            <span data-ar="تنظيم الفعاليات">Event Planning</span>
        </div>
    </div>
    <div class="hero-visual">
        <p class="visual-caption" data-ar="<?= content_ar($homeContent, 'visual_caption') ?>"><?= content_en($homeContent, 'visual_caption') ?></p>
        <img src="images/event-hero.png" alt="Elegant garden reception with flowers, greenery and golden candle holders" width="2048" height="768">
        <!-- Free wedding decoration footage: https://www.pexels.com/video/elegant-wedding-floral-and-light-decoration-36546020/ -->
        <video class="image-badge" autoplay muted loop playsinline controls preload="metadata" aria-label="Wedding floral arrangements and decorative lighting">
            <source src="videos/wedding-floral-lights.mp4" type="video/mp4">
            Your browser does not support video playback.
        </video>
    </div>
</section>


<!-- Editorial collection of event services -->
<section class="services editorial-services" aria-labelledby="services-title">
    <header class="services-heading">
        <p class="services-kicker" data-ar="<?= content_ar($homeContent, 'services_kicker') ?>"><?= content_en($homeContent, 'services_kicker') ?></p>
        <h2 id="services-title" data-ar="<?= content_ar($homeContent, 'services_title') ?>"><?= content_en($homeContent, 'services_title') ?></h2>
        <p data-ar="<?= content_ar($homeContent, 'services_description') ?>"><?= content_en($homeContent, 'services_description') ?></p>
    </header>
    <div class="editorial-grid">
        <a class="service-tile service-tile-1" href="professionals.php?type=photography" aria-label="Explore Photography">
            <img src="images/photography.png" alt="Professional camera beside wedding flowers" loading="lazy" width="600" height="400">
            <span class="service-number">01</span>
            <div class="service-overlay">
                <h3 data-ar="التصوير">Photography</h3>
                <span class="service-explore" data-ar='استكشف <span aria-hidden="true">&larr;</span>'>Explore <span aria-hidden="true">&rarr;</span></span>
            </div>
        </a>

        <a class="service-tile service-tile-2" href="professionals.php?type=music" aria-label="Explore DJ &amp; Music">
            <img src="images/music.png" alt="DJ console with warm reception lights" loading="lazy" width="600" height="400">
            <span class="service-number">02</span>
            <div class="service-overlay">
                <h3 data-ar="دي جي وموسيقى">DJ &amp; Music</h3>
                <span class="service-explore" data-ar='استكشف <span aria-hidden="true">&larr;</span>'>Explore <span aria-hidden="true">&rarr;</span></span>
            </div>
        </a>

        <a class="service-tile service-tile-3" href="professionals.php?type=decoration" aria-label="Explore Decoration">
            <img src="images/event-hero.png" alt="Elegant garden reception decorations" loading="lazy" width="600" height="400">
            <span class="service-number">03</span>
            <div class="service-overlay">
                <h3 data-ar="الديكور">Decoration</h3>
                <span class="service-explore" data-ar='استكشف <span aria-hidden="true">&larr;</span>'>Explore <span aria-hidden="true">&rarr;</span></span>
            </div>
        </a>

        <a class="service-tile service-tile-4" href="professionals.php?type=catering" aria-label="Explore Catering">
            <img src="images/catering.png" alt="Beautifully arranged event catering" loading="lazy" width="600" height="400">
            <span class="service-number">04</span>
            <div class="service-overlay">
                <h3 data-ar="الضيافة">Catering</h3>
                <span class="service-explore" data-ar='استكشف <span aria-hidden="true">&larr;</span>'>Explore <span aria-hidden="true">&rarr;</span></span>
            </div>
        </a>

        <a class="service-tile service-tile-5" href="professionals.php?type=planning" aria-label="Explore Event Planning">
            <img src="images/planning.png" alt="Event planning notebook and floral samples" loading="lazy" width="600" height="400">
            <span class="service-number">05</span>
            <div class="service-overlay">
                <h3 data-ar="تنظيم الفعاليات">Event Planning</h3>
                <span class="service-explore" data-ar='استكشف <span aria-hidden="true">&larr;</span>'>Explore <span aria-hidden="true">&rarr;</span></span>
            </div>
        </a>
    </div>
</section>

<!-- Featured Professionals: loaded from the database -->
<section class="featured-professionals" aria-labelledby="professionals-title">
    <header class="services-heading">
        <p class="services-kicker" data-ar="<?= content_ar($homeContent, 'professionals_kicker') ?>"><?= content_en($homeContent, 'professionals_kicker') ?></p>
        <h2 id="professionals-title" data-ar="<?= content_ar($homeContent, 'professionals_title') ?>"><?= content_en($homeContent, 'professionals_title') ?></h2>
        <p data-ar="<?= content_ar($homeContent, 'professionals_description') ?>"><?= content_en($homeContent, 'professionals_description') ?></p>
    </header>
    <div class="professionals-grid">

        <?php if (empty($featured)): ?>

            <div class="featured-empty">
                <p data-ar="لا يوجد محترفون حالياً. تابعنا قريباً!">No professionals yet. Check back soon!</p>
            </div>

        <?php else: ?>

            <?php foreach ($featured as $pro): ?>

                <?php
                $cat = $categories[$pro['service_type']] ?? [
                        'en' => 'Event Service',
                        'ar' => 'خدمة مناسبات',
                        'image' => 'images/event-hero.png'
                ];

                $pro_image = !empty($pro['service_image'])
                        ? $pro['service_image']
                        : $cat['image'];

                $pro_url = 'professional-profile.php?id='
                        . (int) $pro['provider_id']
                        . '&service='
                        . (int) $pro['service_id'];
                ?>

                <article class="professional-card">
                    <a class="professional-photo" href="<?= e($pro_url) ?>" aria-label="View profile of <?= e($pro['provider_name']) ?>">
                        <img src="<?= e($pro_image) ?>" alt="<?= e($pro['service_name']) ?>" loading="lazy" width="600" height="400">
                        <span data-ar='عرض الملف <span aria-hidden="true">&larr;</span>'>View Profile <span aria-hidden="true">&rarr;</span></span>
                    </a>
                    <p class="professional-service" data-ar="<?= e($cat['ar']) ?>"><?= e($cat['en']) ?></p>
                    <h3><?= e($pro['provider_name']) ?></h3>
                    <p class="professional-description"><?= e($pro['description']) ?></p>
                </article>

            <?php endforeach; ?>

        <?php endif; ?>

    </div>
</section>


<!-- How It Works: a simple journey from browsing to booking -->
<section class="how-it-works journey" aria-labelledby="how-title">
    <header class="journey-heading">
        <p data-ar="<?= content_ar($homeContent, 'how_kicker') ?>"><?= content_en($homeContent, 'how_kicker') ?></p>
        <h2 id="how-title" data-ar="<?= content_ar($homeContent, 'how_title') ?>"><?= content_en($homeContent, 'how_title') ?></h2>
    </header>
    <svg class="journey-line" viewBox="0 0 1100 600" fill="none" aria-hidden="true">
        <path d="M240 200 C390 350 530 140 680 250 S1050 510 790 490 S480 380 310 470"/>
    </svg>
    <ol class="journey-steps">
        <li class="journey-step journey-step-one">
            <div class="journey-photo">
                <img src="images/booking-browse.png" alt="Laptop displaying event services" loading="lazy" width="600" height="400">
                <span aria-hidden="true">01</span>
            </div>
            <div class="journey-copy">
                <h3 data-ar="اختر خدمة">Choose a Service</h3>
                <p data-ar="ابحث عن الخدمة التي تحتاجها لمناسبتك.">Find the service you need for your event.</p>
            </div>
        </li>
        <li class="journey-step journey-step-two">
            <div class="journey-photo">
                <img src="images/booking-choose.png" alt="Browsing professional profiles on a phone" loading="lazy" width="600" height="400">
                <span aria-hidden="true">02</span>
            </div>
            <div class="journey-copy">
                <h3 data-ar="اختر محترفاً">Choose a Professional</h3>
                <p data-ar="تصفح ملفات المحترفين وتعرّف على خدماتهم.">Browse professional profiles and learn about their services.</p>
            </div>
        </li>
        <li class="journey-step journey-step-three">
            <div class="journey-photo">
                <img src="images/planning.png" alt="Notebook and flowers for planning an event" loading="lazy" width="600" height="400">
                <span aria-hidden="true">03</span>
            </div>
            <div class="journey-copy">
                <h3 data-ar="اطلب حجزاً">Request a Booking</h3>
                <p data-ar="اختر تاريخ مناسبتك وأرسل طلب الحجز.">Choose your event date and send a booking request.</p>
            </div>
        </li>
    </ol>
</section>

<footer>
    <video class="footer-video" autoplay muted loop playsinline preload="metadata" aria-hidden="true">
        <source src="videos/wedding-floral-lights.mp4" type="video/mp4">
    </video>
    <div class="footer-content">
        <div class="footer-brand">
            <h2 data-ar="بيت المناسبات">The Event House</h2>
            <p data-ar="اعثر على محترفين محليين يجعلون مناسبتك مميزة.">Find local professionals to help make your event special.</p>
        </div>

        <div class="footer-links" aria-label="Footer links">
            <a href="index.php" data-ar="الرئيسية">Home</a>
            <a href="services.php" data-ar="الخدمات">Services</a>
            <a href="about.php" data-ar="من نحن">About</a>
            <a href="contact.php" data-ar="اتصل بنا">Contact</a>
        </div>
    </div>

    <p class="footer-copyright" data-ar="&copy; 2026 بيت المناسبات. جميع الحقوق محفوظة.">&copy; 2026 The Event House. All rights reserved.</p>
</footer>

</body>
</html>
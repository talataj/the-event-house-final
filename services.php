<?php
require_once __DIR__ . '/content.php';
$content = load_page_content('services');
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Services - The Event House</title>
    <link rel="stylesheet" href="style.css">
</head>
<body>
<?php include 'header.php'; ?>
<section class="editorial-services" aria-labelledby="services-title">
    <header class="services-heading">
        <p class="services-kicker" data-ar="<?= content_ar($content, 'services_kicker') ?>"><?= content_en($content, 'services_kicker') ?></p>
        <h1 id="services-title" data-ar="<?= content_ar($content, 'services_title') ?>"><?= content_en($content, 'services_title') ?></h1>
        <p data-ar="<?= content_ar($content, 'services_description') ?>"><?= content_en($content, 'services_description') ?></p>
    </header>
    <div class="editorial-grid">
        <a class="service-tile service-tile-1" href="professionals.php?type=photography" aria-label="Explore Photography">
            <img src="images/photography.png" alt="Professional camera beside wedding flowers" loading="lazy" width="600" height="400">
            <span class="service-number">01</span>
            <div class="service-overlay">
                <h3 data-ar="<?= content_ar($content, 'photography_title') ?>"><?= content_en($content, 'photography_title') ?></h3>
                <span class="service-explore" data-ar='<?= content_ar($content, "explore_button") ?> &lt;span aria-hidden="true"&gt;&amp;larr;&lt;/span&gt;'><?= content_en($content, 'explore_button') ?> <span aria-hidden="true">&rarr;</span></span>
            </div>
        </a>
        <a class="service-tile service-tile-2" href="professionals.php?type=music" aria-label="Explore DJ &amp; Music">
            <img src="images/music.png" alt="DJ console with warm reception lights" loading="lazy" width="600" height="400">
            <span class="service-number">02</span>
            <div class="service-overlay">
                <h3 data-ar="<?= content_ar($content, 'music_title') ?>"><?= content_en($content, 'music_title') ?></h3>
                <span class="service-explore" data-ar='<?= content_ar($content, "explore_button") ?> &lt;span aria-hidden="true"&gt;&amp;larr;&lt;/span&gt;'><?= content_en($content, 'explore_button') ?> <span aria-hidden="true">&rarr;</span></span>
            </div>
        </a>
        <a class="service-tile service-tile-3" href="professionals.php?type=decoration" aria-label="Explore Decoration">
            <img src="images/event-hero.png" alt="Elegant garden reception decorations" loading="lazy" width="600" height="400">
            <span class="service-number">03</span>
            <div class="service-overlay">
                <h3 data-ar="<?= content_ar($content, 'decoration_title') ?>"><?= content_en($content, 'decoration_title') ?></h3>
                <span class="service-explore" data-ar='<?= content_ar($content, "explore_button") ?> &lt;span aria-hidden="true"&gt;&amp;larr;&lt;/span&gt;'><?= content_en($content, 'explore_button') ?> <span aria-hidden="true">&rarr;</span></span>
            </div>
        </a>
        <a class="service-tile service-tile-4" href="professionals.php?type=catering" aria-label="Explore Catering">
            <img src="images/catering.png" alt="Beautifully arranged event catering" loading="lazy" width="600" height="400">
            <span class="service-number">04</span>
            <div class="service-overlay">
                <h3 data-ar="<?= content_ar($content, 'catering_title') ?>"><?= content_en($content, 'catering_title') ?></h3>
                <span class="service-explore" data-ar='<?= content_ar($content, "explore_button") ?> &lt;span aria-hidden="true"&gt;&amp;larr;&lt;/span&gt;'><?= content_en($content, 'explore_button') ?> <span aria-hidden="true">&rarr;</span></span>
            </div>
        </a>
        <a class="service-tile service-tile-5" href="professionals.php?type=planning" aria-label="Explore Event Planning">
            <img src="images/planning.png" alt="Event planning notebook and floral samples" loading="lazy" width="600" height="400">
            <span class="service-number">05</span>
            <div class="service-overlay">
                <h3 data-ar="<?= content_ar($content, 'planning_title') ?>"><?= content_en($content, 'planning_title') ?></h3>
                <span class="service-explore" data-ar='<?= content_ar($content, "explore_button") ?> &lt;span aria-hidden="true"&gt;&amp;larr;&lt;/span&gt;'><?= content_en($content, 'explore_button') ?> <span aria-hidden="true">&rarr;</span></span>
            </div>
        </a>
    </div>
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

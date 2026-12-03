<?php
require_once __DIR__ . '/content.php';
$content = load_page_content('about');
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>About - The Event House</title>
    <link rel="stylesheet" href="style.css">
</head>
<body>
<?php include 'header.php'; ?>
<main class="about-page">
    <header class="about-intro">
        <p class="services-kicker" data-ar="<?= content_ar($content, 'intro_kicker') ?>"><?= content_en($content, 'intro_kicker') ?></p>
        <h1 data-ar="<?= content_ar($content, 'intro_title') ?>"><?= content_en($content, 'intro_title') ?></h1>
        <p data-ar="<?= content_ar($content, 'intro_description') ?>"><?= content_en($content, 'intro_description') ?></p>
    </header>
    <div class="about-story">
        <img src="images/event-hero.png" alt="Illustrative garden reception with flowers and warm lighting" width="600" height="400">
        <div>
            <p class="services-kicker" data-ar="<?= content_ar($content, 'story_kicker') ?>"><?= content_en($content, 'story_kicker') ?></p>
            <h2 data-ar="<?= content_ar($content, 'story_title') ?>"><?= content_en($content, 'story_title') ?></h2>
            <p data-ar="<?= content_ar($content, 'story_description') ?>"><?= content_en($content, 'story_description') ?></p>
            <p data-ar="<?= content_ar($content, 'story_details') ?>"><?= content_en($content, 'story_details') ?></p>
            <a class="profile-link" href="professionals.php" data-ar="<?= content_ar($content, 'professionals_button') ?>"><?= content_en($content, 'professionals_button') ?></a>
        </div>
    </div>
    <section class="about-values" aria-labelledby="about-values-title">
        <h2 id="about-values-title" data-ar="<?= content_ar($content, 'values_title') ?>"><?= content_en($content, 'values_title') ?></h2>
        <article><span>01</span>
            <h3 data-ar="<?= content_ar($content, 'local_title') ?>"><?= content_en($content, 'local_title') ?></h3>
            <p data-ar="<?= content_ar($content, 'local_description') ?>"><?= content_en($content, 'local_description') ?></p>
        </article>
        <article><span>02</span>
            <h3 data-ar="<?= content_ar($content, 'events_title') ?>"><?= content_en($content, 'events_title') ?></h3>
            <p data-ar="<?= content_ar($content, 'events_description') ?>"><?= content_en($content, 'events_description') ?></p>
        </article>
        <article><span>03</span>
            <h3 data-ar="<?= content_ar($content, 'profiles_title') ?>"><?= content_en($content, 'profiles_title') ?></h3>
            <p data-ar="<?= content_ar($content, 'profiles_description') ?>"><?= content_en($content, 'profiles_description') ?></p>
        </article>
    </section>
    <div class="about-invitation">
        <h2 data-ar="<?= content_ar($content, 'invitation_title') ?>"><?= content_en($content, 'invitation_title') ?></h2>
        <a class="profile-link" href="services.php" data-ar="<?= content_ar($content, 'services_button') ?>"><?= content_en($content, 'services_button') ?></a>
    </div>
</main>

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

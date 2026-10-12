<?php
require_once 'config.php';
require_once 'professionals-data.php';
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title data-ar="المحترفون - بيت المناسبات">Professionals - The Event House</title>
    <link rel="stylesheet" href="style.css">
</head>
<body>
<?php include 'header.php'; ?>
<main class="professionals-directory">
    <header class="services-heading">
        <p class="services-kicker" data-ar="اعثر على فريقك">FIND YOUR PEOPLE</p>
        <h1 data-ar="المحترفون <em>المحليون</em>">Local <em>Professionals</em></h1>
        <p data-ar="اكتشف المواهب وراء احتفالك القادم.">Discover the talent behind your next celebration.</p>
    </header>
    <!-- Native HTML controls; CSS filters the professionals by service -->
    <fieldset class="directory-filters">
        <legend data-ar="تصفح حسب الخدمة">Browse by service</legend>
        <input type="radio" name="service" id="filter-all" checked>
        <label for="filter-all" data-ar="كل المحترفين">All Professionals</label>
        <input type="radio" name="service" id="filter-photography">
        <label for="filter-photography" data-ar="التصوير">Photography</label>
        <input type="radio" name="service" id="filter-music">
        <label for="filter-music" data-ar="دي جي وموسيقى">DJ &amp; Music</label>
        <input type="radio" name="service" id="filter-decoration">
        <label for="filter-decoration" data-ar="الديكور">Decoration</label>
        <input type="radio" name="service" id="filter-catering">
        <label for="filter-catering" data-ar="الضيافة">Catering</label>
        <input type="radio" name="service" id="filter-planning">
        <label for="filter-planning" data-ar="تنظيم الفعاليات">Event Planning</label>
        <div class="directory-grid professionals-grid">

            <?php foreach ($professionals as $id => $p): ?>
                <article class="directory-card professional-card" data-service="<?= esc($p['service']) ?>" id="<?= esc($id) ?>">
                    <img class="directory-photo" src="<?= esc($p['image']) ?>" alt="<?= esc($p['name_en']) ?>" loading="lazy" width="600" height="400">
                    <p class="professional-service" data-ar="<?= esc($p['service_ar']) ?>"><?= esc($p['service_en']) ?></p>
                    <h2 data-ar="<?= esc($p['name_ar']) ?>"><?= esc($p['name_en']) ?></h2>
                    <?php if (!empty($p['location_en'])): ?>
                        <p class="professional-location" data-ar="<?= esc($p['location_ar']) ?>"><?= esc($p['location_en']) ?></p>
                    <?php endif; ?>
                    <p class="professional-description" data-ar="<?= esc($p['desc_ar']) ?>"><?= esc($p['desc_en']) ?></p>
                    <a class="profile-link" href="professional-profile.php?id=<?= urlencode($id) ?>" data-ar="عرض الملف &larr;">View Profile &rarr;</a>
                    <?php if (!empty($p['website'])): ?>
                        <a class="profile-link" href="<?= esc($p['website']) ?>" target="_blank" rel="noopener noreferrer" data-ar="موقع الشركة &larr;">Business website &rarr;</a>
                    <?php endif; ?>
                </article>
            <?php endforeach; ?>

        </div>
    </fieldset>
</main>
<footer>
    <!-- Moving wedding decoration background -->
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
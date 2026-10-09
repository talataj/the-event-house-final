<!DOCTYPE html>
<html>
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Services - The Event House</title>
    <link rel="stylesheet" href="style.css">
</head>
<body>

<!-- Main navigation -->
<?php include 'header.php'; ?>

<!-- Available event services -->
<section class="editorial-services" aria-labelledby="services-title">
    <header class="services-heading">
        <p class="services-kicker" data-ar="التفاصيل تصنع اليوم">THE DETAILS MAKE THE DAY</p>
        <h1 id="services-title" data-ar="<em>خدماتنا</em>">Our <em>Services</em></h1>
        <p data-ar="من الفكرة الأولى إلى الرقصة الأخيرة. اعثر على الأشخاص الذين يجمعون كل شيء معاً.">From the first idea to the final dance. Find the people who bring it all together.</p>
    </header>
    <div class="editorial-grid">
        <a class="service-tile service-tile-1" href="professionals.php" aria-label="Explore Photography">
            <img src="images/photography.png" alt="Professional camera beside wedding flowers" loading="lazy" width="600" height="400">
            <span class="service-number">01</span>
            <div class="service-overlay">
                <h3 data-ar="التصوير">Photography</h3>
                <span class="service-explore" data-ar='استكشف <span aria-hidden="true">&larr;</span>'>Explore <span aria-hidden="true">&rarr;</span></span>
            </div>
        </a>

        <a class="service-tile service-tile-2" href="professionals.php" aria-label="Explore DJ &amp; Music">
            <img src="images/music.png" alt="DJ console with warm reception lights" loading="lazy" width="600" height="400">
            <span class="service-number">02</span>
            <div class="service-overlay">
                <h3 data-ar="دي جي وموسيقى">DJ &amp; Music</h3>
                <span class="service-explore" data-ar='استكشف <span aria-hidden="true">&larr;</span>'>Explore <span aria-hidden="true">&rarr;</span></span>
            </div>
        </a>

        <a class="service-tile service-tile-3" href="professionals.php" aria-label="Explore Decoration">
            <img src="images/event-hero.png" alt="Elegant garden reception decorations" loading="lazy" width="600" height="400">
            <span class="service-number">03</span>
            <div class="service-overlay">
                <h3 data-ar="الديكور">Decoration</h3>
                <span class="service-explore" data-ar='استكشف <span aria-hidden="true">&larr;</span>'>Explore <span aria-hidden="true">&rarr;</span></span>
            </div>
        </a>

        <a class="service-tile service-tile-4" href="professionals.php" aria-label="Explore Catering">
            <img src="images/catering.png" alt="Beautifully arranged event catering" loading="lazy" width="600" height="400">
            <span class="service-number">04</span>
            <div class="service-overlay">
                <h3 data-ar="الضيافة">Catering</h3>
                <span class="service-explore" data-ar='استكشف <span aria-hidden="true">&larr;</span>'>Explore <span aria-hidden="true">&rarr;</span></span>
            </div>
        </a>

        <a class="service-tile service-tile-5" href="professionals.php" aria-label="Explore Event Planning">
            <img src="images/planning.png" alt="Event planning notebook and floral samples" loading="lazy" width="600" height="400">
            <span class="service-number">05</span>
            <div class="service-overlay">
                <h3 data-ar="تنظيم الفعاليات">Event Planning</h3>
                <span class="service-explore" data-ar='استكشف <span aria-hidden="true">&larr;</span>'>Explore <span aria-hidden="true">&rarr;</span></span>
            </div>
        </a>
    </div>
</section>

<!-- Footer: website information and links -->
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
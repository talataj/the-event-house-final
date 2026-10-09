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
<!-- About The Event House -->
<main class="about-page">
    <header class="about-intro">
        <p class="services-kicker" data-ar="بيت المناسبات · فلسطين">THE EVENT HOUSE · PALESTINE</p>
        <h1 data-ar="عن <em>بيت المناسبات</em>">About <em>The Event House</em></h1>
        <p data-ar="اعثر على محترفين محليين لحفلات الزفاف والمناسبات والفعاليات الأخرى في فلسطين.">Find local professionals for weddings, parties and other events in Palestine.</p>
    </header>
    <div class="about-story">
        <img src="images/event-hero.png" alt="Illustrative garden reception with flowers and warm lighting" width="600" height="400">
        <div>
            <p class="services-kicker" data-ar="ما هو بيت المناسبات؟">WHAT IS THE EVENT HOUSE?</p>
            <h2 data-ar="خدمات المناسبات في مكان واحد">Event services in one place</h2>
            <p data-ar="يساعد بيت المناسبات العملاء في العثور على مقدمي خدمات المناسبات في فلسطين.">The Event House helps customers find event service providers in Palestine.</p>
            <p data-ar="يمكنك تصفح المصورين وأخصائيي الموسيقى (DJ) ومصممي الديكور وخدمات الضيافة ومنظمي الفعاليات. اطّلع على ملفاتهم لتتعرف على خدماتهم واختر ما تحتاجه لمناسبتك.">You can browse photographers, DJs, decorators, catering services and event planners. View their profiles to learn about their services and choose what you need for your event.</p>
            <a class="profile-link" href="professionals.php" data-ar="عرض المحترفين &larr;">View Professionals &rarr;</a>
        </div>
    </div>
    <!-- What visitors can explore -->
    <section class="about-values" aria-labelledby="about-values-title">
        <h2 id="about-values-title" data-ar="ماذا يمكنك أن تجد هنا؟">What can you find here?</h2>
        <article>
            <span>01</span>
            <h3 data-ar="المحترفون المحليون">Local Professionals</h3>
            <p data-ar="اعثر على محترفين وشركات تقدم خدمات المناسبات في فلسطين.">Find professionals and businesses that offer event services in Palestine.</p>
        </article>
        <article>
            <span>02</span>
            <h3 data-ar="خدمات المناسبات">Event Services</h3>
            <p data-ar="استكشف التصوير والموسيقى والديكور والضيافة والتخطيط في مكان واحد.">Explore photography, music, decoration, catering and planning in one place.</p>
        </article>
        <article>
            <span>03</span>
            <h3 data-ar="ملفات المحترفين">Professional Profiles</h3>
            <p data-ar="تعرّف على كل محترف والخدمات التي يقدمها.">Read about each professional and the services they offer.</p>
        </article>
    </section>
    <div class="about-invitation">
        <h2 data-ar="ابحث عن خدمات لمناسبتك">Find services for your event</h2>
        <a class="profile-link" href="services.php" data-ar="استكشف خدماتنا &larr;">Explore Our Services &rarr;</a>
    </div>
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
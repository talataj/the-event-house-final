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
            <article class="directory-card professional-card" data-service="photography" id="arkan">
                <img class="directory-photo" src="images/photography.png" alt="Illustration of Photography &amp; Event Coverage services" loading="lazy" width="600" height="400">
                <p class="professional-service" data-ar="التصوير وتغطية الفعاليات">Photography &amp; Event Coverage</p>
                <h2 data-ar="أركان للتصوير">Arkan Photography</h2>
                <p class="professional-description" data-ar="التقط اللحظات الخاصة في حفلات الزفاف والاحتفالات الأخرى.">Capture special moments at weddings and other celebrations.</p>
                <a class="profile-link" href="profile.php" data-ar="عرض الملف &larr;">View Profile &rarr;</a>
            </article>

            <!-- ===== مصورون جدد ===== -->
            <article class="directory-card professional-card" data-service="photography" id="darwazeh">
                <img class="directory-photo" src="images/darwazeh.jpeg" alt="Studio Darwazeh logo" loading="lazy" width="600" height="400">
                <p class="professional-service" data-ar="تصوير الأعراس والخطوبات وصناعة البرومو">Weddings, Engagements &amp; Promo Videos</p>
                <h2 data-ar="ستوديو دروزة">Studio Darwazeh</h2>
                <p class="professional-location" data-ar="نابلس، فلسطين">Nablus, Palestine</p>
                <p class="professional-description" data-ar="مختص بتصوير الأعراس والخطوبات وصناعة فيديوهات البرومو.">Specialized in wedding and engagement photography and promo video production.</p>
                <a class="profile-link" href="profile.php?id=darwazeh" data-ar="عرض الملف &larr;">View Profile &rarr;</a>
            </article>
            <article class="directory-card professional-card" data-service="photography" id="faten">
                <img class="directory-photo" src="images/faten.jpeg" alt="Faten Video Production logo" loading="lazy" width="600" height="400">
                <p class="professional-service" data-ar="تصوير المناسبات">Event Photography</p>
                <h2 data-ar="استوديو فاتن">Faten Video Production</h2>
                <p class="professional-location" data-ar="نابلس، فلسطين">Nablus, Palestine</p>
                <p class="professional-description" data-ar="مختصة بتصوير المناسبات بمختلف أنواعها.">Specialized in photographing events of all kinds.</p>
                <a class="profile-link" href="profile.php?id=faten" data-ar="عرض الملف &larr;">View Profile &rarr;</a>
            </article>
            <article class="directory-card professional-card" data-service="photography" id="m92">
                <img class="directory-photo" src="images/m92.jpeg" alt="Studio M92 logo" loading="lazy" width="600" height="400">
                <p class="professional-service" data-ar="تصوير الحفلات">Party &amp; Concert Photography</p>
                <h2 data-ar="ستوديو M92">Studio M92</h2>
                <p class="professional-location" data-ar="رام الله، فلسطين">Ramallah, Palestine</p>
                <p class="professional-description" data-ar="مختص بتصوير الحفلات.">Specialized in photographing parties and live events.</p>
                <a class="profile-link" href="profile.php?id=m92" data-ar="عرض الملف &larr;">View Profile &rarr;</a>
            </article>
            <!-- ===== نهاية المصورين الجدد ===== -->

            <article class="directory-card professional-card" data-service="planning" id="lotus">
                <img class="directory-photo" src="images/planning.png" alt="Illustration of Event Planning services" loading="lazy" width="600" height="400">
                <p class="professional-service" data-ar="تنظيم الفعاليات">Event Planning</p>
                <h2 data-ar="لوتس للفعاليات">LOTUS Events</h2>
                <p class="professional-description" data-ar="احصل على مساعدة في تخطيط وتنظيم مناسبتك من البداية للنهاية.">Get help planning and organizing your event from start to finish.</p>
                <a class="profile-link" href="profile.php" data-ar="عرض الملف &larr;">View Profile &rarr;</a>
            </article>
            <article class="directory-card professional-card" data-service="music" id="afandi">
                <img class="directory-photo" src="images/music.png" alt="Illustration of Wedding &amp; Event Entertainment services" loading="lazy" width="600" height="400">
                <p class="professional-service" data-ar="ترفيه الأعراس والفعاليات">Wedding &amp; Event Entertainment</p>
                <h2 data-ar="فرقة أفندي">Afandi Band Group</h2>
                <p class="professional-description" data-ar="استمتع بالموسيقى الحية والترفيه لمناسبتك الخاصة.">Enjoy live music and entertainment for your special occasion.</p>
                <a class="profile-link" href="profile.php" data-ar="عرض الملف &larr;">View Profile &rarr;</a>
            </article>
            <article class="directory-card professional-card" data-service="decoration" id="dina">
                <img class="directory-photo" src="images/event-hero.png" alt="Illustrative decoration scene" loading="lazy" width="600" height="400">
                <p class="professional-service" data-ar="الديكور وتنسيق الزهور">Decoration &amp; Floral Styling</p>
                <h2 data-ar="دينا للفعاليات">Dina Events</h2>
                <p class="professional-location" data-ar="رام الله ونابلس، فلسطين">Ramallah &amp; Nablus, Palestine</p>
                <p class="professional-description" data-ar="تنسيق الزهور وطاولات الضيافة وتصميم المناسبات للأعراس والاحتفالات.">Floral arrangements, tablescapes and event styling for weddings and celebrations.</p>
                <a class="profile-link" href="profile.php" data-ar="عرض الملف &larr;">View Profile &rarr;</a>
                <a class="profile-link" href="https://dinaevents.com/" target="_blank" rel="noopener noreferrer" data-ar="موقع الشركة &larr;">Business website &rarr;</a>
            </article>
            <article class="directory-card professional-card" data-service="catering" id="opal">
                <img class="directory-photo" src="images/catering.png" alt="Illustrative catering scene" loading="lazy" width="600" height="400">
                <p class="professional-service" data-ar="الضيافة">Catering</p>
                <h2 data-ar="أوبال للضيافة والفعاليات">OPAL Catering &amp; Event</h2>
                <p class="professional-location" data-ar="بيت لحم ورام الله، فلسطين">Bethlehem &amp; Ramallah, Palestine</p>
                <p class="professional-description" data-ar="خدمات الضيافة وتنظيم الفعاليات مع مكاتب في بيت لحم ورام الله.">Catering and event planning services with offices in Bethlehem and Ramallah.</p>
                <a class="profile-link" href="profile.php" data-ar="عرض الملف &larr;">View Profile &rarr;</a>
                <!-- OPAL website link removed because it could not be verified as accessible. -->
            </article>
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
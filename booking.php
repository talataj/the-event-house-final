<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title data-ar="اطلب حجزاً - بيت المناسبات">Request a Booking - The Event House</title>
    <link rel="stylesheet" href="style.css">
</head>
<body>
<?php include 'header.php'; ?>
<main class="booking-page">
    <header class="services-heading">
        <p class="services-kicker" data-ar="احتفالك القادم">YOUR NEXT CELEBRATION</p>
        <h1 data-ar="اطلب <em>حجزاً</em>">Request a <em>Booking</em></h1>
        <p data-ar="أخبرنا قليلاً عن مناسبتك.">Tell us a little about your event.</p>
    </header>
    <!-- Frontend preview: requests are not sent or saved yet -->
    <p class="booking-preview" data-ar="معاينة نموذج الحجز. لا يتم إرسال الطلبات أو حفظها حالياً.">Booking form preview. Requests are not sent or saved yet.</p>
    <form class="booking-form">
        <label><span data-ar="الاسم الكامل">Full name</span> <input type="text" name="name" autocomplete="name" required></label>
        <label><span data-ar="البريد الإلكتروني">Email</span> <input type="email" name="email" autocomplete="email" required></label>
        <label><span data-ar="رقم الهاتف">Phone</span> <input type="tel" name="phone" autocomplete="tel" required></label>
        <label><span data-ar="تاريخ المناسبة">Event date</span>
            <!-- min يتحدد تلقائياً بتاريخ اليوم -->
            <input type="date" name="date" id="event-date" min="<?php echo date('Y-m-d'); ?>" aria-describedby="event-date-help" required>
            <small id="event-date-help" data-ar="اختر تاريخ اليوم أو تاريخاً لاحقاً.">Choose today's date or a later date.</small>
        </label>
        <label><span data-ar="المحترف">Professional</span>
            <select name="professional" required>
                <option value="" data-ar="اختر محترفاً">Choose a professional</option>
                <option value="arkan" data-ar="أركان للتصوير">Arkan Photography</option>
                <option value="darwazeh" data-ar="ستوديو دروزة">Studio Darwazeh</option>
                <option value="faten" data-ar="استوديو فاتن">Faten Video Production</option>
                <option value="m92" data-ar="ستوديو M92">Studio M92</option>
                <option value="lotus" data-ar="لوتس للفعاليات">LOTUS Events</option>
                <option value="afandi" data-ar="فرقة أفندي">Afandi Band Group</option>
                <option value="dina" data-ar="دينا للفعاليات">Dina Events</option>
                <option value="opal" data-ar="أوبال للضيافة والفعاليات">OPAL Catering &amp; Event</option>
            </select>
        </label>
        <label><span data-ar="موقع المناسبة">Event location</span> <input type="text" name="location" placeholder="City and venue" data-ph-en="City and venue" data-ph-ar="المدينة والقاعة" required></label>
        <label class="booking-notes"><span data-ar="تفاصيل المناسبة">Event details</span> <textarea name="details" rows="5" placeholder="Occasion, number of guests and any requests" data-ph-en="Occasion, number of guests and any requests" data-ph-ar="المناسبة وعدد الضيوف وأي طلبات خاصة"></textarea></label>
        <button type="button" disabled data-ar="إرسال الطلب — قريباً">Send Request — Coming Soon</button>
    </form>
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
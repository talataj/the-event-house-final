<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Contact - The Event House</title>
    <link rel="stylesheet" href="style.css">
</head>
<body>
<?php include 'header.php'; ?>
<!-- Contact form: frontend preview only -->
<main class="contact-page">
    <header class="services-heading">
        <p class="services-kicker" data-ar="تواصل معنا">GET IN TOUCH</p>
        <h1 data-ar="اتصل <em>بنا</em>">Contact <em>Us</em></h1>
        <p data-ar="عندك سؤال عن بيت المناسبات؟ اكتب رسالتك أدناه.">Have a question about The Event House? Write your message below.</p>
    </header>
    <div class="contact-layout">
        <div class="contact-intro">
            <img src="images/planning.png" alt="Notebook and flowers on an event planning table" width="600" height="400">
            <h2 data-ar="كيف نساعدك؟">How can we help?</h2>
            <p data-ar="اسأل عن الموقع، أو شاركنا اقتراحاً، أو أخبرنا بما تحتاج المساعدة فيه.">Ask about the website, share a suggestion or tell us what you need help with.</p>
            <a class="profile-link" href="professionals.php" data-ar="تبحث عن محترف؟ &larr;">Looking for a professional? &rarr;</a>
        </div>
        <div class="contact-panel">
            <h2 data-ar="أرسل لنا رسالة">Send us a message</h2>
            <p id="contact-preview" class="contact-preview" data-ar="هذا النموذج للمعاينة فقط. لا يتم إرسال الرسائل أو حفظها حالياً.">This form is a preview. Messages are not sent or saved yet.</p>
            <form class="contact-form" aria-describedby="contact-preview">
                <label for="contact-name" data-ar="الاسم الكامل">Full name</label>
                <input type="text" id="contact-name" name="name" autocomplete="name" required>
                <label for="contact-email" data-ar="البريد الإلكتروني">Email</label>
                <input type="email" id="contact-email" name="email" autocomplete="email" required>
                <label for="contact-message" data-ar="الرسالة">Message</label>
                <textarea id="contact-message" name="message" rows="6" placeholder="Write your message here" data-ph-en="Write your message here" data-ph-ar="اكتب رسالتك هنا" required></textarea>
                <button type="button" disabled data-ar="إرسال الرسالة — قريباً">Send Message — Coming Soon</button>
            </form>
        </div>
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
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Contact - The Event House</title>
    <link rel="stylesheet" href="style.css">
</head>
<body>
<nav>
    <h2>The Event House</h2>
    <a href="index.php">Home</a>
    <a href="services.php">Services</a>
    <a href="professionals.php">Professionals</a>
    <a href="about.php">About</a>
    <a href="contact.php" aria-current="page">Contact</a>
    <a href="#">Login</a>
</nav>
<!-- Contact form: frontend preview only -->
<main class="contact-page">
    <header class="services-heading">
        <p class="services-kicker">GET IN TOUCH</p>
        <h1>Contact <em>Us</em></h1>
        <p>Have a question about The Event House? Write your message below.</p>
    </header>
    <div class="contact-layout">
        <div class="contact-intro">
            <img src="images/planning.png" alt="Notebook and flowers on an event planning table" width="600" height="400">
            <h2>How can we help?</h2>
            <p>Ask about the website, share a suggestion or tell us what you need help with.</p>
            <a class="profile-link" href="professionals.php">Looking for a professional? &rarr;</a>
        </div>
        <div class="contact-panel">
            <h2>Send us a message</h2>
            <p id="contact-preview" class="contact-preview">This form is a preview. Messages are not sent or saved yet.</p>
            <form class="contact-form" aria-describedby="contact-preview">
                <label for="contact-name">Full name</label>
                <input type="text" id="contact-name" name="name" autocomplete="name" required>
                <label for="contact-email">Email</label>
                <input type="email" id="contact-email" name="email" autocomplete="email" required>
                <label for="contact-message">Message</label>
                <textarea id="contact-message" name="message" rows="6" placeholder="Write your message here" required></textarea>
                <button type="button" disabled>Send Message — Coming Soon</button>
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
    <h2>The Event House</h2>
    <p>Find local professionals to help make your event special.</p>
    </div>

    <div class="footer-links" aria-label="Footer links">
    <a href="index.php">Home</a>
    <a href="services.php">Services</a>
    <a href="about.php">About</a>
    <a href="contact.php">Contact</a>
    </div>
    </div>

    <p class="footer-copyright">&copy; 2026 The Event House. All rights reserved.</p>
</footer>
</body>
</html>

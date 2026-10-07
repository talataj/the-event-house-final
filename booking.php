<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Request a Booking - The Event House</title>
    <link rel="stylesheet" href="style.css">
</head>
<body>
<nav>
    <h2>The Event House</h2>
    <a href="index.php">Home</a>
    <a href="services.php">Services</a>
    <a href="professionals.php" aria-current="page">Professionals</a>
    <a href="about.php">About</a>
    <a href="#">Login</a>
</nav>
<main class="booking-page">
    <header class="services-heading">
        <p class="services-kicker">YOUR NEXT CELEBRATION</p>
        <h1>Request a <em>Booking</em></h1>
        <p>Tell us a little about your event.</p>
    </header>
    <!-- Frontend preview: requests are not sent or saved yet -->
    <p class="booking-preview">Booking form preview. Requests are not sent or saved yet.</p>
    <form class="booking-form">
        <label>Full name <input type="text" name="name" autocomplete="name" required></label>
        <label>Email <input type="email" name="email" autocomplete="email" required></label>
        <label>Phone <input type="tel" name="phone" autocomplete="tel" required></label>
        <label>Event date
            <!-- Update min manually to today's date (YYYY-MM-DD). -->
            <input type="date" name="date" id="event-date" min="2026-10-07" aria-describedby="event-date-help" required>
            <small id="event-date-help">Choose October 7, 2026 or a later date.</small>
        </label>
        <label>Professional
            <select name="professional" required>
                <option value="">Choose a professional</option>
                    <option value="arkan">Arkan Photography</option>
                    <option value="lotus">LOTUS Events</option>
                    <option value="afandi">Afandi Band Group</option>
                    <option value="dina">Dina Events</option>
                    <option value="opal">OPAL Catering & Event</option>
            </select>
        </label>
        <label>Event location <input type="text" name="location" placeholder="City and venue" required></label>
        <label class="booking-notes">Event details <textarea name="details" rows="5" placeholder="Occasion, number of guests and any requests"></textarea></label>
        <button type="button" disabled>Send Request — Coming Soon</button>
    </form>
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

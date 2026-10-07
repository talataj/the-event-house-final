<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Professionals - The Event House</title>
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
<main class="professionals-directory">
    <header class="services-heading">
        <p class="services-kicker">FIND YOUR PEOPLE</p>
        <h1>Local <em>Professionals</em></h1>
        <p>Discover the talent behind your next celebration.</p>
    </header>
    <!-- Native HTML controls; CSS filters the professionals by service -->
    <fieldset class="directory-filters">
        <legend>Browse by service</legend>
        <input type="radio" name="service" id="filter-all" checked>
        <label for="filter-all">All Professionals</label>
        <input type="radio" name="service" id="filter-photography">
        <label for="filter-photography">Photography</label>
        <input type="radio" name="service" id="filter-music">
        <label for="filter-music">DJ &amp; Music</label>
        <input type="radio" name="service" id="filter-decoration">
        <label for="filter-decoration">Decoration</label>
        <input type="radio" name="service" id="filter-catering">
        <label for="filter-catering">Catering</label>
        <input type="radio" name="service" id="filter-planning">
        <label for="filter-planning">Event Planning</label>
        <div class="directory-grid professionals-grid">
            <article class="directory-card professional-card" data-service="photography" id="arkan">
                <img class="directory-photo" src="images/photography.png" alt="Illustration of Photography &amp; Event Coverage services" loading="lazy" width="600" height="400">
                <p class="professional-service">Photography &amp; Event Coverage</p>
                <h2>Arkan Photography</h2>
                <p class="professional-description">Capture special moments at weddings and other celebrations.</p>
                <a class="profile-link" href="profile.php">View Profile &rarr;</a>
            </article>
            <article class="directory-card professional-card" data-service="planning" id="lotus">
                <img class="directory-photo" src="images/planning.png" alt="Illustration of Event Planning services" loading="lazy" width="600" height="400">
                <p class="professional-service">Event Planning</p>
                <h2>LOTUS Events</h2>
                <p class="professional-description">Get help planning and organizing your event from start to finish.</p>
                <a class="profile-link" href="profile.php">View Profile &rarr;</a>
            </article>
            <article class="directory-card professional-card" data-service="music" id="afandi">
                <img class="directory-photo" src="images/music.png" alt="Illustration of Wedding &amp; Event Entertainment services" loading="lazy" width="600" height="400">
                <p class="professional-service">Wedding &amp; Event Entertainment</p>
                <h2>Afandi Band Group</h2>
                <p class="professional-description">Enjoy live music and entertainment for your special occasion.</p>
                <a class="profile-link" href="profile.php">View Profile &rarr;</a>
            </article>
            <article class="directory-card professional-card" data-service="decoration" id="dina">
                <img class="directory-photo" src="images/event-hero.png" alt="Illustrative decoration scene" loading="lazy" width="600" height="400">
                <p class="professional-service">Decoration & Floral Styling</p>
                <h2>Dina Events</h2>
                <p class="professional-location">Ramallah & Nablus, Palestine</p>
                <p class="professional-description">Floral arrangements, tablescapes and event styling for weddings and celebrations.</p>
                <a class="profile-link" href="profile.php">View Profile &rarr;</a>
                <a class="profile-link" href="https://dinaevents.com/" target="_blank" rel="noopener noreferrer">Business website &rarr;</a>
            </article>
            <article class="directory-card professional-card" data-service="catering" id="opal">
                <img class="directory-photo" src="images/catering.png" alt="Illustrative catering scene" loading="lazy" width="600" height="400">
                <p class="professional-service">Catering</p>
                <h2>OPAL Catering & Event</h2>
                <p class="professional-location">Bethlehem & Ramallah, Palestine</p>
                <p class="professional-description">Catering and event planning services with offices in Bethlehem and Ramallah.</p>
                <a class="profile-link" href="profile.php">View Profile &rarr;</a>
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

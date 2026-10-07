<!DOCTYPE html>
<html>
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width,initial-scale=1.0">
    <title>The Event House</title>
    <link rel="stylesheet" href="style.css">
</head>
<body>
<nav>
    <h2>The Event House </h2>
    <a href="index.php" aria-current="page">Home</a>
    <a href="services.php">Services</a>
    <a href="professionals.php">Professionals</a>
    <a href="about.php">About</a>
    <a href="login.php">Login</a>
</nav>

<section class="hero">
    <div class="hero-copy">
    <span class="eyebrow">LOCAL EXPERTS. UNFORGETTABLE EVENTS.</span>
    <h1>Planning Your<br>Perfect <em>Event</em></h1>
    <P>
        Find trusted professionals to help you plan your perfect event. From weddings to corporate events, we have the right experts for you.</P>
    <a href="services.php">Explore Services</a>
    <div class="service-tags" aria-label="Event services">
        <span>Photography</span>
        <span>DJ &amp; Music</span>
        <span>Decoration</span>
        <span>Catering</span>
        <span>Event Planning</span>
    </div>
    </div>
    <div class="hero-visual">
        <p class="visual-caption">Every detail matters.<br>Make your celebration unforgettable.</p>
        <img src="images/event-hero.png" alt="Elegant garden reception with flowers, greenery and golden candle holders" width="2048" height="768">
        <!-- Free wedding decoration footage: https://www.pexels.com/video/elegant-wedding-floral-and-light-decoration-36546020/ -->
        <video class="image-badge" autoplay muted loop playsinline controls preload="metadata" aria-label="Wedding floral arrangements and decorative lighting">
            <source src="videos/wedding-floral-lights.mp4" type="video/mp4">
            Your browser does not support video playback.
        </video>
    </div>
</section>


<!-- Editorial collection of event services -->
<section class="services editorial-services" aria-labelledby="services-title">
    <header class="services-heading">
        <p class="services-kicker">THE DETAILS MAKE THE DAY</p>
        <h2 id="services-title">Our <em>Services</em></h2>
        <p>From the first idea to the final dance. Find the people who bring it all together.</p>
    </header>
<div class="editorial-grid">
    <a class="service-tile service-tile-1" href="services.php" aria-label="Explore Photography">
        <img src="images/photography.png" alt="Professional camera beside wedding flowers" loading="lazy" width="600" height="400">
        <span class="service-number">01</span>
        <div class="service-overlay">
            <h3>Photography</h3>
            <span class="service-explore">Explore <span aria-hidden="true">&rarr;</span></span>
        </div>
    </a>

    <a class="service-tile service-tile-2" href="services.php" aria-label="Explore DJ &amp; Music">
        <img src="images/music.png" alt="DJ console with warm reception lights" loading="lazy" width="600" height="400">
        <span class="service-number">02</span>
        <div class="service-overlay">
            <h3>DJ &amp; Music</h3>
            <span class="service-explore">Explore <span aria-hidden="true">&rarr;</span></span>
        </div>
    </a>

    <a class="service-tile service-tile-3" href="services.php" aria-label="Explore Decoration">
        <img src="images/event-hero.png" alt="Elegant garden reception decorations" loading="lazy" width="600" height="400">
        <span class="service-number">03</span>
        <div class="service-overlay">
            <h3>Decoration</h3>
            <span class="service-explore">Explore <span aria-hidden="true">&rarr;</span></span>
        </div>
    </a>

    <a class="service-tile service-tile-4" href="services.php" aria-label="Explore Catering">
        <img src="images/catering.png" alt="Beautifully arranged event catering" loading="lazy" width="600" height="400">
        <span class="service-number">04</span>
        <div class="service-overlay">
            <h3>Catering</h3>
            <span class="service-explore">Explore <span aria-hidden="true">&rarr;</span></span>
        </div>
    </a>

    <a class="service-tile service-tile-5" href="services.php" aria-label="Explore Event Planning">
        <img src="images/planning.png" alt="Event planning notebook and floral samples" loading="lazy" width="600" height="400">
        <span class="service-number">05</span>
        <div class="service-overlay">
            <h3>Event Planning</h3>
            <span class="service-explore">Explore <span aria-hidden="true">&rarr;</span></span>
        </div>
    </a>
</div>
</section>

<!-- Featured Professionals: discover local event experts -->
<section class="featured-professionals" aria-labelledby="professionals-title">
    <header class="services-heading">
        <p class="services-kicker">THE PEOPLE BEHIND THE MOMENTS</p>
        <h2 id="professionals-title">Featured <em>Professionals</em></h2>
        <p>Meet the local talent who make every detail feel personal.</p>
    </header>
    <div class="professionals-grid">
        <article class="professional-card">
            <a class="professional-photo" href="profile.php" aria-label="View profile of Arkan Photography">
                <img src="images/photography.png" alt="Camera and wedding flowers" loading="lazy" width="600" height="400">
                <span>View Profile <span aria-hidden="true">&rarr;</span></span>
            </a>
            <p class="professional-service">Photography &amp; Event Coverage</p>
            <h3>Arkan Photography</h3>
            <p class="professional-description">Capture special moments at weddings and other celebrations.</p>
        </article>
        <article class="professional-card">
            <a class="professional-photo" href="profile.php" aria-label="View profile of LOTUS Events">
                <img src="images/planning.png" alt="Event planning notebook and floral samples" loading="lazy" width="600" height="400">
                <span>View Profile <span aria-hidden="true">&rarr;</span></span>
            </a>
            <p class="professional-service">Event Planning</p>
            <h3>LOTUS Events</h3>
            <p class="professional-description">Get help planning and organizing your event from start to finish.</p>
        </article>
        <article class="professional-card">
            <a class="professional-photo" href="profile.php" aria-label="View profile of Afandi Band Group">
                <img src="images/music.png" alt="Music equipment at an evening reception" loading="lazy" width="600" height="400">
                <span>View Profile <span aria-hidden="true">&rarr;</span></span>
            </a>
            <p class="professional-service">Wedding &amp; Event Entertainment</p>
            <h3>Afandi Band Group</h3>
            <p class="professional-description">Enjoy live music and entertainment for your special occasion.</p>
        </article>
    </div>
</section>


<!-- How It Works: a simple journey from browsing to booking -->
<section class="how-it-works journey" aria-labelledby="how-title">
    <header class="journey-heading">
        <p>A SIMPLE JOURNEY</p>
        <h2 id="how-title">How It Works</h2>
    </header>
    <svg class="journey-line" viewBox="0 0 1100 600" fill="none" aria-hidden="true">
        <path d="M240 200 C390 350 530 140 680 250 S1050 510 790 490 S480 380 310 470"/>
    </svg>
    <ol class="journey-steps">
        <li class="journey-step journey-step-one">
            <div class="journey-photo">
                <img src="images/booking-browse.png" alt="Laptop displaying event services" loading="lazy" width="600" height="400">
                <span aria-hidden="true">01</span>
            </div>
            <div class="journey-copy">
                <h3>Choose a Service</h3>
                <p>Find the service you need for your event.</p>
            </div>
        </li>
        <li class="journey-step journey-step-two">
            <div class="journey-photo">
                <img src="images/booking-choose.png" alt="Browsing professional profiles on a phone" loading="lazy" width="600" height="400">
                <span aria-hidden="true">02</span>
            </div>
            <div class="journey-copy">
                <h3>Choose a Professional</h3>
                <p>Browse professional profiles and learn about their services.</p>
            </div>
        </li>
        <li class="journey-step journey-step-three">
            <div class="journey-photo">
                <img src="images/planning.png" alt="Notebook and flowers for planning an event" loading="lazy" width="600" height="400">
                <span aria-hidden="true">03</span>
            </div>
            <div class="journey-copy">
                <h3>Request a Booking</h3>
                <p>Choose your event date and send a booking request.</p>
            </div>
        </li>
    </ol>
</section>

<footer>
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

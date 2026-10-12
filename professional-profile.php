<?php
require_once 'config.php';
require_once 'professionals-data.php';

$id = $_GET['id'] ?? '';

// إذا الرابط غير صحيح أو المحترف غير موجود
if (!isset($professionals[$id])) {
    http_response_code(404);
    $notFound = true;
} else {
    $notFound = false;
    $p = $professionals[$id];
}
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <?php if ($notFound): ?>
        <title data-ar="غير موجود - بيت المناسبات">Not found - The Event House</title>
    <?php else: ?>
        <title data-ar="<?= esc($p['name_ar']) ?> - بيت المناسبات"><?= esc($p['name_en']) ?> - The Event House</title>
    <?php endif; ?>
    <link rel="stylesheet" href="style.css">
    <style>
        .profile-page .profile-layout {
            gap: 56px;
            padding: 32px;
            background: #ffffff;
            border: 1px solid #eadfce;
            border-radius: 28px;
            box-shadow: 0 24px 60px rgba(73, 57, 46, 0.08);
        }
        .profile-page .profile-layout img {
            height: 520px;
            border-radius: 20px;
            box-shadow: 0 18px 40px rgba(41, 67, 51, 0.18);
        }
        .profile-layout figcaption { text-align: center; }

        .profile-copy .professional-service {
            display: inline-block;
            margin: 0;
            padding: 6px 16px;
            border-radius: 999px;
            background: #f3ece2;
            color: #76602c;
            font-size: 12px;
            font-weight: 600;
            letter-spacing: 0.5px;
            text-transform: none;
        }
        .profile-copy h1 {
            margin: 18px 0 12px;
            color: #294333;
            font-size: clamp(34px, 4vw, 54px);
        }
        .profile-copy .professional-location {
            display: flex;
            align-items: center;
            gap: 8px;
            margin: 0 0 20px;
        }
        .profile-copy .professional-location::before {
            content: "";
            width: 8px;
            height: 8px;
            border-radius: 50%;
            background: #c7a35b;
        }
        .profile-copy > p:not([class]) {
            max-width: 460px;
            color: #626862;
            font-size: 16px;
            line-height: 1.8;
        }

        .profile-actions {
            display: flex;
            flex-wrap: wrap;
            align-items: center;
            gap: 14px;
            margin-top: 32px;
            padding-top: 28px;
            border-top: 1px solid #eadfce;
        }
        .profile-copy .booking-link {
            display: inline-flex;
            align-items: center;
            gap: 14px;
            margin: 0;
            padding: 15px 30px;
            border-radius: 999px;
            background: linear-gradient(135deg, #294333, #3d6650);
            color: #fff8ed;
            font-size: 15px;
            font-weight: 600;
            box-shadow: 0 10px 24px rgba(41, 67, 51, 0.28);
            transition: transform 0.25s ease, box-shadow 0.25s ease;
        }
        .profile-copy .booking-link:hover {
            transform: translateY(-3px);
            box-shadow: 0 16px 30px rgba(41, 67, 51, 0.36);
            text-decoration: none;
        }
        .profile-copy .booking-link::after {
            content: "\2192";
            display: grid;
            place-items: center;
            width: 28px;
            height: 28px;
            border-radius: 50%;
            background: #d5b36b;
            color: #203728;
            font-size: 15px;
            transition: transform 0.25s ease;
        }
        :dir(rtl) .profile-copy .booking-link::after { content: "\2190"; }
        .profile-copy .booking-link:hover::after { transform: translateX(4px); }
        :dir(rtl) .profile-copy .booking-link:hover::after { transform: translateX(-4px); }

        .profile-actions .profile-link {
            margin: 0;
            padding: 14px 26px;
            border: 1.5px solid #c7a35b;
            border-radius: 999px;
            color: #294333;
            font-size: 15px;
            font-weight: 600;
            transition: background 0.25s ease, transform 0.25s ease;
        }
        .profile-actions .profile-link:hover {
            background: #f3ece2;
            transform: translateY(-3px);
            text-decoration: none;
        }

        @media (max-width: 700px) {
            .profile-page .profile-layout { padding: 20px; gap: 24px; }
            .profile-page .profile-layout img { height: 340px; }
            .profile-actions { flex-direction: column; align-items: stretch; }
            .profile-copy .booking-link,
            .profile-actions .profile-link { justify-content: center; text-align: center; }
        }
    </style>
</head>
<body>
<?php include 'header.php'; ?>
<main class="profile-page">

    <?php if ($notFound): ?>
        <header class="services-heading">
            <h1 data-ar="المحترف غير موجود">Professional not found</h1>
            <p><a class="profile-link" href="professionals.php" data-ar="العودة إلى المحترفين &larr;">&larr; Back to professionals</a></p>
        </header>

    <?php else: ?>
        <a class="profile-link" href="professionals.php" data-ar="العودة إلى المحترفين &larr;">&larr; Back to professionals</a>

        <div class="profile-layout">
            <figure>
                <img src="<?= esc($p['image']) ?>" alt="<?= esc($p['name_en']) ?>" width="600" height="480">
                <figcaption data-ar="<?= esc($p['name_ar']) ?>"><?= esc($p['name_en']) ?></figcaption>
            </figure>

            <div class="profile-copy">
                <p class="professional-service" data-ar="<?= esc($p['service_ar']) ?>"><?= esc($p['service_en']) ?></p>
                <h1 data-ar="<?= esc($p['name_ar']) ?>"><?= esc($p['name_en']) ?></h1>

                <?php if (!empty($p['location_en'])): ?>
                    <p class="professional-location" data-ar="<?= esc($p['location_ar']) ?>"><?= esc($p['location_en']) ?></p>
                <?php endif; ?>

                <p data-ar="<?= esc($p['desc_ar']) ?>"><?= esc($p['desc_en']) ?></p>

                <div class="profile-actions">
                    <a class="booking-link" href="booking.php?pro=<?= urlencode($id) ?>" data-ar="احجز الآن">Book now</a>

                    <?php if (!empty($p['website'])): ?>
                        <a class="profile-link" href="<?= esc($p['website']) ?>" target="_blank" rel="noopener noreferrer" data-ar="موقع الشركة">Business website</a>
                    <?php endif; ?>
                </div>
            </div>
        </div>
    <?php endif; ?>

</main>
<footer>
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
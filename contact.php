<?php
require_once __DIR__ . '/content.php';

header('Cache-Control: no-store');

if (empty($_SESSION['contact_csrf'])) {
    $_SESSION['contact_csrf'] = bin2hex(random_bytes(32));
}

// Logged-in account (name and email come from the account)
$account = is_logged_in() ? current_user() : null;

$name = '';
$email = '';
$message = '';

if ($account) {
    $name = $account['name'];
    $email = $account['email'];
}

$notice = $_SESSION['contact_notice'] ?? '';
unset($_SESSION['contact_notice']);

if ($_SERVER['REQUEST_METHOD'] === 'POST') {

    $token = $_POST['csrf_token'] ?? '';

    $read = static function ($key) {
        $value = $_POST[$key] ?? '';
        return is_string($value) ? trim($value) : '';
    };

    $name = $read('name');
    $email = $read('email');
    $message = $read('message');

    // Logged-in users always send with their own account details
    if ($account) {
        $name = $account['name'];
        $email = $account['email'];
    }

    if (
        !is_string($token) ||
        !hash_equals($_SESSION['contact_csrf'], $token)
    ) {
        http_response_code(403);
        $notice = 'security';

    } elseif (
        mb_strlen($name) < 2 ||
        mb_strlen($name) > 150 ||
        strlen($email) > 255 ||
        !filter_var($email, FILTER_VALIDATE_EMAIL) ||
        mb_strlen($message) < 10 ||
        mb_strlen($message) > 5000
    ) {
        http_response_code(422);
        $notice = 'invalid';

    } elseif (
        time() - (int) ($_SESSION['contact_last_sent'] ?? 0) < 30
    ) {
        http_response_code(429);
        $notice = 'wait';

    } else {

        try {

            $stmt = db()->prepare(
                "INSERT INTO contact_messages
                 (name, email, message)
                 VALUES (?, ?, ?)"
            );

            $stmt->execute([
                $name,
                $email,
                $message
            ]);

            $_SESSION['contact_last_sent'] = time();

            $_SESSION['contact_notice'] = 'success';

            $_SESSION['contact_csrf'] =
                bin2hex(random_bytes(32));

            header('Location: contact.php', true, 303);
            exit;

        } catch (PDOException $ex) {

            error_log($ex->getMessage());

            http_response_code(500);

            $notice = 'error';
        }
    }
}

$notices = [

    'success' => [
        'Your message has been sent successfully!',
        'تم إرسال رسالتك بنجاح!'
    ],

    'security' => [
        'Invalid security token. Refresh the page and try again.',
        'رمز الحماية غير صالح. حدّث الصفحة وحاول مجدداً.'
    ],

    'invalid' => [
        'Enter a valid name, email and a message of 10–5000 characters.',
        'أدخل اسماً وبريداً صالحين ورسالة من 10 إلى 5000 حرف.'
    ],

    'wait' => [
        'Please wait 30 seconds between messages.',
        'يرجى الانتظار 30 ثانية بين الرسائل.'
    ],

    'error' => [
        'Unable to send your message. Please try again.',
        'تعذر إرسال رسالتك. يرجى المحاولة مجدداً.'
    ]
];

$content = load_page_content('contact');

?>

<!DOCTYPE html>
<html lang="en">

<head>

    <meta charset="utf-8">

    <meta name="viewport"
          content="width=device-width, initial-scale=1.0">

    <title>Contact - The Event House</title>

    <link rel="stylesheet" href="style.css?v=26">

    <style>

        .contact-page .contact-form #contact-submit {
            display: block !important;
            width: 100% !important;
            justify-self: stretch !important;
            margin-top: 14px;
            padding: 14px 24px;
            border: none;
            border-radius: 6px;
            background: #c5a35e !important;
            color: #254333 !important;
            font: inherit;
            font-weight: 600;
            cursor: pointer !important;
            pointer-events: auto !important;
            opacity: 1 !important;
            position: relative;
            z-index: 1;
            transition: background 0.2s ease;
        }

        .contact-page .contact-form #contact-submit:hover {
            background: #b79550 !important;
        }

        .contact-page .contact-form #contact-submit:focus-visible {
            outline: 2px solid #a68b66;
            outline-offset: 3px;
        }

        .contact-notice {
            padding: 13px 16px;
            border-radius: 8px;
            margin: 18px 0;
            font-size: 14px;
        }

        .contact-notice-success {
            background: #e1eee3;
            color: #28563b;
        }

        .contact-notice-error {
            background: #f8e7e5;
            color: #a83232;
        }

        .contact-form input[readonly] {
            background: #f1ede4;
            cursor: not-allowed;
        }

    </style>

</head>

<body>

<?php include 'header.php'; ?>

<main class="contact-page">

    <header class="services-heading">

        <p class="services-kicker"
           data-ar="<?= content_ar($content, 'intro_kicker') ?>">

            <?= content_en($content, 'intro_kicker') ?>

        </p>

        <h1 data-ar="<?= content_ar($content, 'intro_title') ?>">

            <?= content_en($content, 'intro_title') ?>

        </h1>

        <p data-ar="<?= content_ar($content, 'intro_description') ?>">

            <?= content_en($content, 'intro_description') ?>

        </p>

    </header>


    <div class="contact-layout">

        <div class="contact-intro">

            <img src="images/planning.png"
                 alt="Notebook and flowers on an event planning table"
                 width="600"
                 height="400">

            <h2 data-ar="<?= content_ar($content, 'help_title') ?>">

                <?= content_en($content, 'help_title') ?>

            </h2>

            <p data-ar="<?= content_ar($content, 'help_description') ?>">

                <?= content_en($content, 'help_description') ?>

            </p>

            <a class="profile-link"
               href="professionals.php"
               data-ar="<?= content_ar($content, 'professionals_button') ?>">

                <?= content_en($content, 'professionals_button') ?>

            </a>

        </div>


        <div class="contact-panel">

            <h2 data-ar="<?= content_ar($content, 'form_title') ?>">

                <?= content_en($content, 'form_title') ?>

            </h2>

            <p id="contact-preview"
               class="contact-preview"
               data-ar="أرسل استفسارك أو اقتراحك إلى إدارة الموقع.">

                Send your question or suggestion
                to our website team.

            </p>


            <?php if (
                is_string($notice) &&
                isset($notices[$notice])
            ): ?>

                <p role="status"
                   class="contact-notice <?= $notice === 'success'
                       ? 'contact-notice-success'
                       : 'contact-notice-error' ?>"
                   data-ar="<?= e($notices[$notice][1]) ?>">

                    <?= e($notices[$notice][0]) ?>

                </p>

            <?php endif; ?>


            <?php if ($account): ?>

                <p>
                    <a href="my_messages.php"
                       data-ar="رسائلي وردودها">
                        View my messages and replies &rarr;
                    </a>
                </p>

            <?php endif; ?>


            <form id="contact-message-form"
                  class="contact-form"
                  method="post"
                  action="contact.php"
                  aria-describedby="contact-preview">

                <input type="hidden"
                       name="csrf_token"
                       value="<?= e($_SESSION['contact_csrf']) ?>">


                <label for="contact-name"
                       data-ar="الاسم الكامل">

                    Full name

                </label>

                <input type="text"
                       id="contact-name"
                       name="name"
                       autocomplete="name"
                       minlength="2"
                       maxlength="150"
                       value="<?= e($name) ?>"
                    <?= $account ? 'readonly' : '' ?>
                       required>


                <label for="contact-email"
                       data-ar="البريد الإلكتروني">

                    Email

                </label>

                <input type="email"
                       id="contact-email"
                       name="email"
                       autocomplete="email"
                       maxlength="255"
                       value="<?= e($email) ?>"
                    <?= $account ? 'readonly' : '' ?>
                       required>


                <label for="contact-message"
                       data-ar="الرسالة">

                    Message

                </label>

                <textarea id="contact-message"
                          name="message"
                          rows="6"
                          placeholder="Write your message here"
                          data-ph-en="Write your message here"
                          data-ph-ar="اكتب رسالتك هنا"
                          minlength="10"
                          maxlength="5000"
                          required><?= e($message) ?></textarea>


                <button id="contact-submit"
                        type="submit"
                        form="contact-message-form"
                        data-ar="إرسال الرسالة">

                    Send Message

                </button>

            </form>

        </div>

    </div>

</main>


<footer>

    <video class="footer-video"
           autoplay
           muted
           loop
           playsinline
           preload="metadata"
           aria-hidden="true">

        <source src="videos/wedding-floral-lights.mp4"
                type="video/mp4">

    </video>

    <div class="footer-content">

        <div class="footer-brand">

            <h2 data-ar="بيت المناسبات">

                The Event House

            </h2>

            <p data-ar="اعثر على محترفين محليين يجعلون مناسبتك مميزة.">

                Find local professionals to help
                make your event special.

            </p>

        </div>


        <div class="footer-links"
             aria-label="Footer links">

            <a href="index.php" data-ar="الرئيسية">
                Home
            </a>

            <a href="services.php" data-ar="الخدمات">
                Services
            </a>

            <a href="about.php" data-ar="من نحن">
                About
            </a>

            <a href="contact.php" data-ar="اتصل بنا">
                Contact
            </a>

        </div>

    </div>


    <p class="footer-copyright"
       data-ar="&copy; 2026 بيت المناسبات. جميع الحقوق محفوظة.">

        &copy; 2026 The Event House.
        All rights reserved.

    </p>

</footer>

</body>
</html>
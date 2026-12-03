<?php
require_once __DIR__ . '/content.php';

require_role(['admin']);

$pages = [
    'home' => 'Home Page',
    'about' => 'About Page',
    'services' => 'Services Page',
    'contact' => 'Contact Page'
];

$page = $_GET['page'] ?? 'home';

if (!is_string($page) || !isset($pages[$page])) {
    http_response_code(400);
    exit('Invalid page.');
}

// CSRF protection
if (empty($_SESSION['content_csrf_token'])) {
    $_SESSION['content_csrf_token'] = bin2hex(random_bytes(32));
}

$csrfToken = $_SESSION['content_csrf_token'];

$error = '';
$content = load_page_content($page);

$labels = [
    'hero_eyebrow' => 'Hero Opening Text',
    'hero_title' => 'Main Title',
    'hero_description' => 'Main Description',
    'hero_button' => 'Button Text',
    'visual_caption' => 'Image Caption',
    'services_kicker' => 'Services Opening Text',
    'services_title' => 'Services Title',
    'services_description' => 'Services Description',
    'professionals_kicker' => 'Professionals Opening Text',
    'professionals_title' => 'Professionals Title',
    'professionals_description' => 'Professionals Description',
    'how_kicker' => 'How It Works Opening Text',
    'how_title' => 'How It Works Title'
];

// Save content
if ($_SERVER['REQUEST_METHOD'] === 'POST') {

    $submittedToken = $_POST['csrf_token'] ?? '';

    if (
        !is_string($submittedToken) ||
        !hash_equals($csrfToken, $submittedToken)
    ) {
        http_response_code(403);
        exit('Invalid security token.');
    }

    $submittedContent = $_POST['content'] ?? [];

    if (!is_array($submittedContent) || empty($content)) {
        $error = 'Invalid content.';
    } else {

        $validated = [];

        foreach ($content as $key => $oldValue) {

            $en = $submittedContent[$key]['en'] ?? null;
            $ar = $submittedContent[$key]['ar'] ?? null;

            if (!is_string($en) || !is_string($ar)) {
                $error = 'Invalid content fields.';
                break;
            }

            $en = trim($en);
            $ar = trim($ar);

            if ($en === '' || $ar === '') {
                $error = 'All content fields are required.';
                break;
            }

            if (
                mb_strlen($en, 'UTF-8') > 10000 ||
                mb_strlen($ar, 'UTF-8') > 10000
            ) {
                $error = 'Content is too long.';
                break;
            }

            $validated[$key] = [
                'en' => $en,
                'ar' => $ar
            ];
        }

        if ($error === '') {

            $pdo = db();

            try {

                $pdo->beginTransaction();

                $stmt = $pdo->prepare("
                    UPDATE site_content
                    SET content_en = ?,
                        content_ar = ?
                    WHERE page_name = ?
                    AND content_key = ?
                ");

                foreach ($validated as $key => $value) {

                    $stmt->execute([
                        $value['en'],
                        $value['ar'],
                        $page,
                        $key
                    ]);

                }

                $pdo->commit();

                header(
                    'Location: admineditcontent.php?page='
                    . urlencode($page)
                    . '&saved=1'
                );

                exit;

            } catch (PDOException $ex) {

                if ($pdo->inTransaction()) {
                    $pdo->rollBack();
                }

                $error = 'Could not save content. Please try again.';

                error_log($ex->getMessage());

                $content = $validated;
            }
        }
    }
}

$success = isset($_GET['saved']) && $_GET['saved'] === '1';

?>
<!DOCTYPE html>
<html lang="en">

<head>

    <meta charset="UTF-8">

    <meta name="viewport"
          content="width=device-width, initial-scale=1.0">

    <title>Edit Content - Admin Workspace</title>

    <link rel="stylesheet" href="style.css">

    <style>

        body.content-editor-page {
            background: #f8f5ef;
            color: #49392e;
            margin: 0;
        }

        .content-editor-page .editor-main {
            width: min(1100px, 92%);
            margin: 45px auto;
        }

        .editor-intro {
            margin-bottom: 30px;
        }

        .editor-intro h1 {
            font-family: Georgia, serif;
            font-weight: 400;
            font-size: 36px;
            margin-bottom: 12px;
        }
        .content-editor-page .editor-card {
            display: block !important;
            width: 100% !important;
            box-sizing: border-box !important;
            padding: 25px !important;
        }

        .content-editor-page .editor-card h2 {
            text-align: left !important;
            margin: 0 0 20px !important;
        }

        .content-editor-page .editor-fields {
            display: grid !important;
            grid-template-columns: repeat(2, minmax(0, 1fr)) !important;
            width: 100% !important;
            max-width: none !important;
            gap: 20px !important;
            padding: 0 !important;
            margin: 0 !important;
            border: none !important;
            background: transparent !important;
            box-shadow: none !important;
        }

        .content-editor-page .editor-field {
            display: block !important;
            width: 100% !important;
            max-width: none !important;
            min-width: 0 !important;
            padding: 0 !important;
        }

        .content-editor-page .editor-field textarea {
            display: block !important;
            width: 100% !important;
            max-width: none !important;
            min-height: 120px !important;
            box-sizing: border-box !important;
        }

        .content-editor-page .editor-page-tabs a {
            border-radius: 30px !important;
            padding: 10px 20px !important;
        }

        .content-editor-page form {
            display: block !important;
            width: 100% !important;
            max-width: none !important;
            padding: 0 !important;
            margin: 0 !important;
            background: transparent !important;
            box-shadow: none !important;
            border: none !important;
        }

        @media (max-width: 700px) {
            .content-editor-page .editor-fields {
                grid-template-columns: 1fr !important;
            }
        }

        .editor-kicker {
            color: #967135;
            font-size: 12px;
            font-weight: bold;
            letter-spacing: 2px;
        }

        .editor-description {
            color: #8a796c;
            line-height: 1.7;
        }

        .editor-page-tabs {
            display: flex;
            flex-wrap: wrap;
            gap: 10px;
            margin: 25px 0;
        }

        .editor-page-tabs a {
            padding: 10px 18px;
            border: 1px solid #ded6c8;
            border-radius: 25px;
            color: #49392e;
            text-decoration: none;
        }

        .editor-page-tabs a.active {
            background: #493326;
            border-color: #493326;
            color: white;
        }

        .content-editor-page .editor-card {
            background: #fffdf8;
            border: 1px solid #ded6c8;
            border-radius: 14px;
            padding: 25px;
            margin-bottom: 18px;
        }

        .editor-card h2 {
            font-family: Georgia, serif;
            font-size: 22px;
            font-weight: 400;
            margin: 0 0 18px;
        }

        .editor-fields {
            display: grid;
            grid-template-columns: repeat(2, minmax(0, 1fr));
            gap: 20px;
        }

        .editor-field {
            min-width: 0;
        }

        .editor-field label {
            display: block;
            font-size: 14px;
            font-weight: bold;
            margin-bottom: 10px;
        }

        .content-editor-page .editor-field textarea {
            display: block;
            width: 100%;
            min-height: 115px;
            border: 1px solid #d8d0c2;
            border-radius: 8px;
            padding: 13px;
            font-family: inherit;
            font-size: 14px;
            line-height: 1.6;
            color: #49392e;
            background: white;
            box-sizing: border-box;
            resize: vertical;
        }

        .editor-field textarea:focus {
            outline: 2px solid #c8a45d;
        }

        .editor-message {
            padding: 18px;
            border-radius: 8px;
            margin-bottom: 20px;
        }

        .editor-success {
            background: #dcebe0;
            color: #315e45;
        }

        .editor-error {
            background: #f8e1df;
            color: #a52e2e;
        }

        .editor-help {
            background: #eee8dd;
            padding: 18px;
            border-radius: 8px;
            margin-bottom: 25px;
            line-height: 1.7;
            font-size: 14px;
        }

        .editor-actions {
            display: flex;
            flex-wrap: wrap;
            align-items: center;
            gap: 20px;
            margin-top: 25px;
        }

        .content-editor-page .editor-save {
            background: #493326;
            color: white;
            border: none;
            border-radius: 7px;
            padding: 14px 28px;
            cursor: pointer;
            font-size: 15px;
        }

        .editor-save:hover {
            background: #654936;
        }

        .editor-actions a {
            color: #315e45;
            text-decoration: none;
        }

        @media (max-width: 700px) {

            .editor-fields {
                grid-template-columns: 1fr;
            }

            .content-editor-page .editor-card {
                padding: 18px;
            }

        }

    </style>

</head>

<body class="admin-page content-editor-page">

<header class="admin-header">

    <a class="admin-brand" href="index.php">
        The Event House
    </a>

    <div>

        <h1>Admin Workspace</h1>

        <a href="admindashboard.php#content">
            &larr; Back to Dashboard
        </a>

    </div>

</header>

<main class="editor-main">

    <div class="editor-intro">

        <p class="editor-kicker">
            THE EVENT HOUSE / CONTENT MANAGEMENT
        </p>

        <h1>Edit Website Content</h1>

        <p class="editor-description">
            Manage your website content in English and Arabic.
        </p>

    </div>

    <nav class="editor-page-tabs">

        <?php foreach ($pages as $key => $label): ?>

            <a href="admineditcontent.php?page=<?= urlencode($key) ?>"
               class="<?= $page === $key ? 'active' : '' ?>">

                <?= e($label) ?>

            </a>

        <?php endforeach; ?>

    </nav>

    <?php if ($success): ?>

        <div class="editor-message editor-success">

            Content updated successfully!

        </div>

    <?php endif; ?>

    <?php if ($error !== ''): ?>

        <div class="editor-message editor-error">

            <?= e($error) ?>

        </div>

    <?php endif; ?>

    <?php if (empty($content)): ?>

        <div class="editor-card">

            <h2>No editable content available</h2>

            <p>
                Content for this page has not been configured yet.
            </p>

        </div>

    <?php else: ?>

        <div class="editor-help">

            <strong><?= e($pages[$page]) ?></strong>

            <p>
                Edit the English and Arabic versions of each
                content element.
            </p>

            Use &lt;em&gt; and &lt;/em&gt; for emphasized text,
            and &lt;br&gt; for line breaks.

        </div>

        <form method="post"
              action="admineditcontent.php?page=<?= urlencode($page) ?>">

            <input type="hidden"
                   name="csrf_token"
                   value="<?= e($csrfToken) ?>">

            <?php foreach ($content as $key => $value): ?>

                <section class="editor-card">

                    <h2>

                        <?= e(
                            $labels[$key]
                            ?? ucwords(str_replace('_', ' ', $key))
                        ) ?>

                    </h2>

                    <div class="editor-fields">

                        <div class="editor-field">

                            <label>
                                English Content
                            </label>

                            <textarea
                                name="content[<?= e($key) ?>][en]"
                                lang="en"
                                dir="ltr"
                                maxlength="10000"
                                required><?= e($value['en']) ?></textarea>

                        </div>

                        <div class="editor-field">

                            <label>
                                المحتوى العربي
                            </label>

                            <textarea
                                name="content[<?= e($key) ?>][ar]"
                                lang="ar"
                                dir="rtl"
                                maxlength="10000"
                                required><?= e($value['ar']) ?></textarea>

                        </div>

                    </div>

                </section>

            <?php endforeach; ?>

            <div class="editor-actions">

                <button class="editor-save" type="submit">

                    Save Changes

                </button>

                <a href="admindashboard.php#content">

                    Cancel

                </a>

            </div>

        </form>

    <?php endif; ?>

</main>

</body>
</html>

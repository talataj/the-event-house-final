<?php
require_once __DIR__ . '/config.php';

require_role(['provider']);

$error = '';

// Form values (kept when there is an error)
$service_name = '';
$service_type = '';
$description = '';
$price = '';

if (empty($_SESSION['service_csrf'])) {
    $_SESSION['service_csrf'] = bin2hex(random_bytes(32));
}

$allowed_types = [
        'photography' => 'Photography',
        'music' => 'DJ & Music',
        'decoration' => 'Decoration',
        'catering' => 'Catering',
        'planning' => 'Event Planning'
];

if ($_SERVER['REQUEST_METHOD'] === 'POST') {

    $provider_id = (int) $_SESSION['user_id'];

    $service_image = null;

    // The upload was bigger than the server limit (post_max_size):
    // PHP then sends an empty $_POST.
    if (
            empty($_POST) &&
            (int) ($_SERVER['CONTENT_LENGTH'] ?? 0) > 0
    ) {

        $error = 'The upload is too large for the server. '
                . 'Please choose a smaller image.';

    } else {

        $service_name = is_string($_POST['service_name'] ?? null)
                ? trim($_POST['service_name']) : '';

        $service_type = is_string($_POST['service_type'] ?? null)
                ? $_POST['service_type'] : '';

        $description = is_string($_POST['description'] ?? null)
                ? trim($_POST['description']) : '';

        $price = is_string($_POST['price'] ?? null)
                ? trim($_POST['price']) : '';

        $token = $_POST['csrf_token'] ?? '';

        // Validate form data
        if (
                !is_string($token) ||
                !hash_equals($_SESSION['service_csrf'], $token)
        ) {

            $error = 'Invalid request. Please refresh the page and try again.';

        } elseif (
                $service_name === '' ||
                $description === '' ||
                $price === ''
        ) {

            $error = 'Please complete all required fields.';

        } elseif (mb_strlen($service_name) > 150) {

            $error = 'Service name is too long.';

        } elseif (mb_strlen($description) > 2000) {

            $error = 'Description is too long (maximum 2000 characters).';

        } elseif (!array_key_exists($service_type, $allowed_types)) {

            $error = 'Please select a valid service type.';

        } elseif (
                !preg_match('/^\d{1,8}(\.\d{1,2})?$/D', $price)
        ) {

            $error = 'Please enter a valid price.';

        }
    }

    // Upload service image
    if ($error === '' &&
            isset($_FILES['service_image']) &&
            $_FILES['service_image']['error'] !== UPLOAD_ERR_NO_FILE) {

        $file = $_FILES['service_image'];

        if (
                $file['error'] === UPLOAD_ERR_INI_SIZE ||
                $file['error'] === UPLOAD_ERR_FORM_SIZE
        ) {

            $error = 'The image is too large. Please choose a smaller one.';

        } elseif ($file['error'] !== UPLOAD_ERR_OK) {

            $error = 'Image upload failed. Please try again.';

        } elseif ($file['size'] > 5 * 1024 * 1024) {

            $error = 'Image must be smaller than 5 MB.';

        } else {

            $allowed_images = [
                    'image/jpeg' => 'jpg',
                    'image/png' => 'png',
                    'image/webp' => 'webp'
            ];

            // Check the real file type (not the file name)
            $finfo = new finfo(FILEINFO_MIME_TYPE);

            $mime = $finfo->file($file['tmp_name']);

            if (!isset($allowed_images[$mime]) ||
                    !getimagesize($file['tmp_name'])) {

                $error = 'Only JPG, PNG and WEBP images are allowed.';

            } else {

                $upload_dir = __DIR__ . '/uploads/services/';

                if (!is_dir($upload_dir) &&
                        !mkdir($upload_dir, 0755, true)) {

                    $error = 'Unable to create upload folder.';

                } else {

                    // Random file name, extension from the real type
                    $filename = bin2hex(random_bytes(16))
                            . '.' . $allowed_images[$mime];

                    if (move_uploaded_file(
                            $file['tmp_name'],
                            $upload_dir . $filename
                    )) {

                        $service_image =
                                'uploads/services/' . $filename;

                    } else {

                        $error = 'Unable to save the image.';

                    }
                }
            }
        }
    }

    // Save service in database
    if ($error === '') {

        try {

            $stmt = db()->prepare(
                    "INSERT INTO services
                (provider_id, service_name, service_type,
                 description, price, service_image)
                 VALUES (?, ?, ?, ?, ?, ?)"
            );

            $stmt->execute([
                    $provider_id,
                    $service_name,
                    $service_type,
                    $description,
                    $price,
                    $service_image
            ]);

            header('Location: providerdashboard.php?service=added');
            exit;

        } catch (PDOException $ex) {

            if ($service_image !== null) {
                @unlink(__DIR__ . '/' . $service_image);
            }

            error_log($ex->getMessage());

            $error = 'Unable to save the service. Please try again.';

        }
    }
}
?>
<!DOCTYPE html>
<html lang="en">

<head>

    <meta charset="utf-8">

    <meta name="viewport"
          content="width=device-width, initial-scale=1.0">

    <title>Add Service - The Event House</title>

    <link rel="stylesheet" href="style.css?v=8">

</head>

<body class="add-service-page">

<header class="service-page-header">

    <a class="service-brand" href="index.php">
        The Event House
    </a>

    <a href="providerdashboard.php">
        &larr; Back to Dashboard
    </a>

</header>

<main class="service-editor">

    <img class="service-editor-photo"
         src="images/event-hero.png"
         alt="Garden reception decorated with ivory flowers and candles">

    <div class="service-editor-content">

        <h1>Add Service</h1>

        <p class="service-editor-intro">
            Share your service with clients.
        </p>

        <?php if ($error !== ''): ?>

            <p role="alert" style="
                color: #a83232;
                background: #fce8e8;
                padding: 12px;
                border-radius: 6px;
            ">
                <?= e($error) ?>
            </p>

        <?php endif; ?>

        <form class="service-form"
              action="addservice.php"
              method="post"
              enctype="multipart/form-data"
              aria-describedby="service-save-note">

            <input type="hidden"
                   name="csrf_token"
                   value="<?= e($_SESSION['service_csrf']) ?>">

            <div class="service-field">

                <label for="service-name">
                    Service Name
                </label>

                <input type="text"
                       id="service-name"
                       name="service_name"
                       value="<?= e($service_name) ?>"
                       maxlength="150"
                       placeholder="Wedding Photography"
                       required>

            </div>

            <div class="service-field">

                <label for="service-type">
                    Service Type
                </label>

                <select id="service-type"
                        name="service_type"
                        required>

                    <option value="">
                        Choose a service type
                    </option>

                    <?php foreach ($allowed_types as $key => $label): ?>

                        <option value="<?= e($key) ?>"
                                <?= $service_type === $key ? 'selected' : '' ?>>
                            <?= e($label) ?>
                        </option>

                    <?php endforeach; ?>

                </select>

            </div>

            <div class="service-field service-field-wide">

                <label for="service-description">
                    Description
                </label>

                <textarea id="service-description"
                          name="description"
                          rows="4"
                          maxlength="2000"
                          placeholder="Tell clients about your service"
                          required><?= e($description) ?></textarea>

            </div>

            <div class="service-field">

                <label for="service-price">
                    Price (ILS)
                </label>

                <input type="number"
                       id="service-price"
                       name="price"
                       value="<?= e($price) ?>"
                       min="0"
                       max="99999999.99"
                       step="0.01"
                       placeholder="e.g. 2500"
                       required>

            </div>

            <div class="service-field">

                <label for="service-image">
                    Service Image
                </label>

                <input type="file"
                       id="service-image"
                       name="service_image"
                       accept="image/jpeg,image/png,image/webp">

            </div>

            <div class="service-form-actions service-field-wide">

                <button type="submit">
                    Save Service
                </button>

                <a href="providerdashboard.php">
                    Cancel
                </a>

                <p id="service-save-note">
                    Add your service to your business profile.
                </p>

            </div>

        </form>

    </div>

</main>

</body>
</html>
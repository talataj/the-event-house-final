<?php
require_once __DIR__ . '/config.php';

require_role(['provider']);

$provider_id = (int) $_SESSION['user_id'];

$service_id = filter_input(INPUT_GET, 'id', FILTER_VALIDATE_INT);

$error = '';

$service_types = [
        'photography' => 'Photography',
        'music' => 'DJ & Music',
        'decoration' => 'Decoration',
        'catering' => 'Catering',
        'planning' => 'Event Planning'
];

// Check service ID
if (!$service_id || $service_id < 1) {
    header('Location: providerdashboard.php');
    exit;
}

// Get service information (only if it belongs to this provider)
$stmt = db()->prepare(
        "SELECT * FROM services
     WHERE id = ? AND provider_id = ?"
);

$stmt->execute([$service_id, $provider_id]);

$service = $stmt->fetch();

// Prevent editing another provider's service
if (!$service) {
    http_response_code(403);
    exit('Service not found or access denied.');
}

// CSRF protection
if (empty($_SESSION['service_csrf'])) {
    $_SESSION['service_csrf'] =
            bin2hex(random_bytes(32));
}

// Process form
if ($_SERVER['REQUEST_METHOD'] === 'POST') {

    $service_image = $service['service_image'];

    $new_image = null;

    // The upload was bigger than the server limit (post_max_size):
    // PHP then sends an empty $_POST.
    if (
            empty($_POST) &&
            (int) ($_SERVER['CONTENT_LENGTH'] ?? 0) > 0
    ) {

        $error = 'The upload is too large for the server. '
                . 'Please choose a smaller image.';

        $service_name = $service['service_name'];
        $service_type = $service['service_type'];
        $description = $service['description'];
        $price = $service['price'];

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

        // Validate form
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

        } elseif (!isset($service_types[$service_type])) {

            $error = 'Please select a valid service type.';

        } elseif (
                !preg_match('/^\d{1,8}(\.\d{1,2})?$/D', $price)
        ) {

            $error = 'Please enter a valid price.';

        }
    }

    // Upload a new image if selected
    if (
            $error === '' &&
            isset($_FILES['service_image']) &&
            $_FILES['service_image']['error'] !== UPLOAD_ERR_NO_FILE
    ) {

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

            if (
                    !isset($allowed_images[$mime]) ||
                    !getimagesize($file['tmp_name'])
            ) {

                $error = 'Only JPG, PNG and WEBP images are allowed.';

            } else {

                $upload_dir =
                        __DIR__ . '/uploads/services/';

                if (
                        !is_dir($upload_dir) &&
                        !mkdir($upload_dir, 0755, true)
                ) {

                    $error = 'Unable to create upload folder.';

                } else {

                    // Random file name, extension from the real type
                    $filename = bin2hex(random_bytes(16))
                            . '.' . $allowed_images[$mime];

                    if (move_uploaded_file(
                            $file['tmp_name'],
                            $upload_dir . $filename
                    )) {

                        $new_image =
                                'uploads/services/' . $filename;

                        $service_image = $new_image;

                    } else {

                        $error = 'Unable to save the image.';

                    }
                }
            }
        }
    }

    // Update service in database
    if ($error === '') {

        try {

            $stmt = db()->prepare(
                    "UPDATE services
                 SET service_name = ?,
                     service_type = ?,
                     description = ?,
                     price = ?,
                     service_image = ?, status = 'pending'
                 WHERE id = ?
                 AND provider_id = ?"
            );

            $stmt->execute([
                    $service_name,
                    $service_type,
                    $description,
                    $price,
                    $service_image,
                    $service_id,
                    $provider_id
            ]);

            // Delete the old uploaded image (only files we uploaded)
            $old_image = (string) $service['service_image'];

            if (
                    $new_image !== null &&
                    $old_image !== '' &&
                    $old_image !== $new_image &&
                    preg_match(
                            '#^uploads/services/[a-f0-9]{32}\.(jpg|png|webp)$#',
                            $old_image
                    )
            ) {

                $old_path = __DIR__ . '/' . $old_image;

                if (is_file($old_path)) {
                    @unlink($old_path);
                }
            }

            header(
                    'Location: providerdashboard.php?service=updated#services'
            );

            exit;

        } catch (PDOException $ex) {

            // Remove the new image if the database update failed
            if ($new_image !== null) {

                $path = __DIR__ . '/' . $new_image;

                if (is_file($path)) {
                    @unlink($path);
                }
            }

            error_log($ex->getMessage());

            $error = 'Unable to update the service.';

        }
    }

    // Preserve entered values if an error occurs
    $service['service_name'] = $service_name;
    $service['service_type'] = $service_type;
    $service['description'] = $description;
    $service['price'] = $price;
}
?>
<!DOCTYPE html>
<html lang="en">

<head>

    <meta charset="utf-8">

    <meta name="viewport"
          content="width=device-width, initial-scale=1.0">

    <title>Edit Service - The Event House</title>

    <link rel="stylesheet" href="style.css?v=15">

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
         src="<?= e($service['service_image'] ?: 'images/event-hero.png') ?>"
         alt="Service image">

    <div class="service-editor-content">

        <h1>Edit Service</h1>

        <p class="service-editor-intro">
            Update your service information.
        </p>

        <?php if ($error !== ''): ?>

            <p role="alert" style="
                background: #fce8e8;
                color: #a83232;
                padding: 12px;
                border-radius: 6px;
            ">
                <?= e($error) ?>
            </p>

        <?php endif; ?>

        <form class="service-form"
              action="editservice.php?id=<?= (int) $service_id ?>"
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
                       maxlength="150"
                       value="<?= e($service['service_name']) ?>"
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

                    <?php foreach ($service_types as $value => $label): ?>

                        <option value="<?= e($value) ?>"
                                <?= $service['service_type'] === $value
                                        ? 'selected' : '' ?>>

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
                          required><?= e($service['description']) ?></textarea>

            </div>

            <div class="service-field">

                <label for="service-price">
                    Price (ILS)
                </label>

                <input type="number"
                       id="service-price"
                       name="price"
                       min="0"
                       max="99999999.99"
                       step="0.01"
                       value="<?= e($service['price']) ?>"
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

                <small>
                    Leave empty to keep the current image.
                </small>

            </div>

            <div class="service-form-actions service-field-wide">

                <button type="submit">
                    Save Changes
                </button>

                <a href="providerdashboard.php#services">
                    Cancel
                </a>

                <p id="service-save-note">
                    Update your service information and save changes.
                </p>

            </div>

        </form>

    </div>

</main>

</body>
</html>
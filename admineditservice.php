
<?php
require_once __DIR__ . '/config.php';

require_role(['admin']);

$pdo = db();

// Service categories
$categories = [
    'photography' => 'Photography',
    'music' => 'DJ & Music',
    'decoration' => 'Decoration',
    'catering' => 'Catering',
    'planning' => 'Event Planning'
];

// Get service ID
$id = filter_var(
    $_GET['id'] ?? null,
    FILTER_VALIDATE_INT
);

if (!$id || $id <= 0) {
    http_response_code(400);
    exit('Invalid service ID.');
}

// Get service information
$stmt = $pdo->prepare(
    "SELECT services.*,
            users.name AS provider_name,
            users.email AS provider_email

     FROM services

     INNER JOIN users
         ON services.provider_id = users.id

     WHERE services.id = ?
     AND users.role = 'provider'"
);

$stmt->execute([$id]);

$service = $stmt->fetch();

if (!$service) {
    http_response_code(404);
    exit('Service not found.');
}

// CSRF protection
if (empty($_SESSION['admin_edit_service_csrf'])) {

    $_SESSION['admin_edit_service_csrf'] =
        bin2hex(random_bytes(32));

}

$error = '';

$service_name = $service['service_name'];
$service_type = $service['service_type'];
$description = $service['description'];
$price = $service['price'];

$service_image = $service['service_image'];

$newImage = null;

// Process form submission
if ($_SERVER['REQUEST_METHOD'] === 'POST') {

    $token = $_POST['csrf_token'] ?? '';

    if (
        !is_string($token) ||
        !hash_equals(
            $_SESSION['admin_edit_service_csrf'],
            $token
        )
    ) {
        http_response_code(403);
        exit('Invalid security token.');
    }

    $service_name = is_string(
        $_POST['service_name'] ?? null
    )
        ? trim($_POST['service_name'])
        : '';

    $service_type = is_string(
        $_POST['service_type'] ?? null
    )
        ? $_POST['service_type']
        : '';

    $description = is_string(
        $_POST['description'] ?? null
    )
        ? trim($_POST['description'])
        : '';

    $price = is_string($_POST['price'] ?? null)
        ? trim($_POST['price'])
        : '';

    // Validate submitted information
    if (
        $service_name === '' ||
        $description === '' ||
        $price === ''
    ) {

        $error = 'Please complete all required fields.';

    } elseif (!isset($categories[$service_type])) {

        $error = 'Please choose a valid service type.';

    } elseif (
        !preg_match('/^\d+(\.\d{1,2})?$/', $price) ||
        !is_numeric($price) ||
        (float) $price < 0
    ) {

        $error = 'Please enter a valid price.';

    }

    // Upload new image if selected
    if (
        $error === '' &&
        isset($_FILES['service_image']) &&
        $_FILES['service_image']['error']
        !== UPLOAD_ERR_NO_FILE
    ) {

        $file = $_FILES['service_image'];

        if ($file['error'] !== UPLOAD_ERR_OK) {

            $error = 'Image upload failed.';

        } elseif ($file['size'] > 5 * 1024 * 1024) {

            $error = 'The image must be smaller than 5 MB.';

        } elseif (!is_uploaded_file($file['tmp_name'])) {

            $error = 'Invalid uploaded file.';

        } else {

            $finfo = new finfo(FILEINFO_MIME_TYPE);

            $mime = $finfo->file($file['tmp_name']);

            $allowedTypes = [
                'image/jpeg' => 'jpg',
                'image/png' => 'png',
                'image/webp' => 'webp'
            ];

            if (
                !isset($allowedTypes[$mime]) ||
                !getimagesize($file['tmp_name'])
            ) {

                $error =
                    'Only JPG, PNG and WEBP images are allowed.';

            } else {

                $uploadDir =
                    __DIR__ . '/uploads/services/';

                if (
                    !is_dir($uploadDir) &&
                    !mkdir($uploadDir, 0755, true)
                ) {

                    $error = 'Unable to create upload folder.';

                } else {

                    $fileName =
                        bin2hex(random_bytes(16))
                        . '.'
                        . $allowedTypes[$mime];

                    $destination = $uploadDir . $fileName;

                    if (
                        move_uploaded_file(
                            $file['tmp_name'],
                            $destination
                        )
                    ) {

                        $newImage =
                            'uploads/services/' . $fileName;

                        $service_image = $newImage;

                    } else {

                        $error = 'Unable to save uploaded image.';

                    }

                }

            }

        }

    }

    // Update service in the database
    if ($error === '') {

        try {

            $stmt = $pdo->prepare(
                "UPDATE services

                 SET service_name = ?,
                     service_type = ?,
                     description = ?,
                     price = ?,
                     service_image = ?

                 WHERE id = ?"
            );

            $stmt->execute([
                $service_name,
                $service_type,
                $description,
                $price,
                $service_image,
                $id
            ]);

            unset($_SESSION['admin_edit_service_csrf']);

            header(
                'Location: admindashboard.php?service_updated=1#services'
            );

            exit;

        } catch (PDOException $ex) {

            error_log($ex->getMessage());

            // Remove new image if update fails
            if (
                $newImage !== null &&
                is_file(__DIR__ . '/' . $newImage)
            ) {

                unlink(__DIR__ . '/' . $newImage);

            }

            $service_image = $service['service_image'];

            $error =
                'Unable to update the service. Please try again.';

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

    <title>Edit Service - Admin Workspace</title>

    <link rel="stylesheet" href="style.css?v=26">

    <style>

        .admin-service-page {
            background: #f8f5ef;
        }

        .admin-service-container {
            max-width: 760px;
            margin: 50px auto;
            padding: 40px;
            box-sizing: border-box;
            background: #fffdf8;
            border: 1px solid #ded6c8;
            border-radius: 16px;
        }

        .admin-service-kicker {
            color: #967135;
            font-size: 11px;
            font-weight: 600;
            letter-spacing: 2px;
        }

        .admin-service-container h1 {
            font-family: Georgia, serif;
            color: #49392e;
            font-size: 36px;
            font-weight: 400;
            margin: 12px 0;
        }

        .admin-service-intro {
            color: #897567;
            font-size: 14px;
            margin-bottom: 30px;
        }

        .admin-service-form {
            display: grid;
            grid-template-columns: 1fr 1fr;
            gap: 22px;
        }

        .admin-service-field {
            min-width: 0;
        }

        .admin-service-wide {
            grid-column: 1 / -1;
        }

        .admin-service-field label {
            display: block;
            color: #49392e;
            font-size: 14px;
            font-weight: 600;
            margin-bottom: 8px;
        }

        .admin-service-field input,
        .admin-service-field select,
        .admin-service-field textarea {
            display: block;
            width: 100%;
            padding: 13px;
            border: 1px solid #d8d0c2;
            border-radius: 6px;
            background: #ffffff;
            color: #49392e;
            box-sizing: border-box;
            font: inherit;
            font-size: 14px;
        }

        .admin-service-field select {
            min-height: 44px;
        }

        .admin-service-field input[readonly] {
            background: #ede8de;
            cursor: default;
        }

        .admin-service-field input:focus,
        .admin-service-field select:focus,
        .admin-service-field textarea:focus {
            outline: none;
            border-color: #c7a35b;
            box-shadow:
                    0 0 0 3px rgba(199,163,91,0.12);
        }

        .admin-service-field textarea {
            resize: vertical;
        }

        .admin-service-field small {
            display: block;
            color: #897567;
            margin-top: 7px;
            font-size: 12px;
            line-height: 1.6;
        }

        .current-image-box {
            padding: 20px;
            border: 1px solid #ded6c8;
            background: #f8f5ef;
            border-radius: 12px;
        }

        .current-image-box img {
            display: block;
            width: 170px;
            height: 130px;
            object-fit: cover;
            border-radius: 10px;
            margin-top: 12px;
        }

        .current-image-box p {
            color: #897567;
            font-size: 14px;
            margin: 10px 0 0;
        }

        .current-image-box strong {
            color: #49392e;
            font-size: 14px;
        }

        .admin-service-actions {
            display: flex;
            flex-wrap: wrap;
            align-items: center;
            gap: 20px;
            margin-top: 10px;
        }

        .admin-service-actions button {
            background: #493226;
            color: white;
            padding: 14px 26px;
            border: none;
            border-radius: 6px;
            cursor: pointer;
            font-weight: 600;
        }

        .admin-service-actions button:hover {
            background: #62483a;
        }

        .admin-service-actions a {
            color: #294333;
            text-decoration: none;
        }

        .admin-service-error {
            padding: 15px;
            background: #f8e5e3;
            color: #a83232;
            border-radius: 8px;
            margin-bottom: 25px;
        }

        .service-edit-note {
            font-size: 13px;
            color: #897567;
            line-height: 1.7;
            padding: 15px;
            background: #f3eee4;
            border-radius: 8px;
        }

        @media (max-width: 700px) {

            .admin-service-container {
                margin: 25px 15px;
                padding: 25px;
            }

            .admin-service-form {
                grid-template-columns: 1fr;
            }

        }

    </style>

</head>

<body class="admin-page admin-service-page">

<header class="admin-header">

    <a class="admin-brand" href="index.php">

        The Event House

    </a>

    <div>

        <h1>Admin Workspace</h1>

        <a href="admindashboard.php#services">

            &larr; Back to Dashboard

        </a>

    </div>

</header>

<main class="admin-service-container">

    <p class="admin-service-kicker">

        THE EVENT HOUSE / SERVICE MANAGEMENT

    </p>

    <h1>Edit Service</h1>

    <p class="admin-service-intro">

        Update the selected service information.

    </p>

    <?php if ($error !== ''): ?>

        <div class="admin-service-error" role="alert">

            <?= e($error) ?>

        </div>

    <?php endif; ?>

    <form class="admin-service-form"
          method="post"
          action="admineditservice.php?id=<?= (int) $id ?>"
          enctype="multipart/form-data">

        <input type="hidden"
               name="csrf_token"
               value="<?= e($_SESSION['admin_edit_service_csrf']) ?>">

        <!-- Provider information -->

        <div class="admin-service-field admin-service-wide">

            <label for="provider_name">

                Service Provider

            </label>

            <input type="text"
                   id="provider_name"
                   value="<?= e($service['provider_name']) ?>"
                   readonly>

            <small>

                The service will remain assigned
                to its current provider.

            </small>

        </div>

        <!-- Service name -->

        <div class="admin-service-field">

            <label for="service_name">

                Service Name

            </label>

            <input type="text"
                   id="service_name"
                   name="service_name"
                   value="<?= e($service_name) ?>"
                   required>

        </div>

        <!-- Service type -->

        <div class="admin-service-field">

            <label for="service_type">

                Service Type

            </label>

            <select id="service_type"
                    name="service_type"
                    required>

                <option value="">

                    Choose a service type

                </option>

                <?php foreach ($categories as $key => $category): ?>

                    <option value="<?= e($key) ?>"
                        <?= $service_type === $key
                            ? 'selected'
                            : '' ?>>

                        <?= e($category) ?>

                    </option>

                <?php endforeach; ?>

            </select>

        </div>

        <!-- Description -->

        <div class="admin-service-field admin-service-wide">

            <label for="description">

                Description

            </label>

            <textarea id="description"
                      name="description"
                      rows="5"
                      required><?= e($description) ?></textarea>

        </div>

        <!-- Price -->

        <div class="admin-service-field">

            <label for="price">

                Price (ILS)

            </label>

            <input type="number"
                   id="price"
                   name="price"
                   min="0"
                   step="0.01"
                   value="<?= e((string) $price) ?>"
                   required>

        </div>

        <!-- Replace image -->

        <div class="admin-service-field">

            <label for="service_image">

                Replace Service Image

            </label>

            <input type="file"
                   id="service_image"
                   name="service_image"
                   accept="image/jpeg,image/png,image/webp">

            <small>

                Leave empty to keep the current image.
                Maximum size: 5 MB.

            </small>

        </div>

        <!-- Current service image -->

        <div class="current-image-box admin-service-wide">

            <strong>Current Service Image</strong>

            <?php if (!empty($service['service_image'])): ?>

                <img src="<?= e($service['service_image']) ?>"
                     alt="<?= e($service['service_name']) ?>">

            <?php else: ?>

                <p>No image has been uploaded yet.</p>

            <?php endif; ?>

        </div>

        <!-- Booking price note -->

        <p class="service-edit-note admin-service-wide">

            Changes to the service price will apply
            to future bookings only. Existing booking
            prices will remain unchanged.

        </p>

        <!-- Actions -->

        <div class="admin-service-actions admin-service-wide">

            <button type="submit">

                Save Changes

            </button>

            <a href="admindashboard.php#services">

                Cancel

            </a>

        </div>

    </form>

</main>

</body>

</html>

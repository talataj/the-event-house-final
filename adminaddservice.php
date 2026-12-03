
<?php
require_once __DIR__ . '/config.php';

require_role(['admin']);

// Service categories
$categories = [
    'photography' => 'Photography',
    'music' => 'DJ & Music',
    'decoration' => 'Decoration',
    'catering' => 'Catering',
    'planning' => 'Event Planning'
];

// Get registered providers
$providers = db()->query(
    "SELECT id, name, email
     FROM users
     WHERE role = 'provider'
     ORDER BY name ASC"
)->fetchAll();

// CSRF protection
if (empty($_SESSION['admin_service_csrf'])) {
    $_SESSION['admin_service_csrf'] =
        bin2hex(random_bytes(32));
}

$error = '';

$provider_id = 0;
$service_name = '';
$service_type = '';
$description = '';
$price = '';

if ($_SERVER['REQUEST_METHOD'] === 'POST') {

    $token = $_POST['csrf_token'] ?? '';

    if (
        !is_string($token) ||
        !hash_equals($_SESSION['admin_service_csrf'], $token)
    ) {
        http_response_code(403);
        exit('Invalid security token.');
    }

    $provider_id = filter_var(
        $_POST['provider_id'] ?? null,
        FILTER_VALIDATE_INT
    );

    $service_name = is_string($_POST['service_name'] ?? null)
        ? trim($_POST['service_name'])
        : '';

    $service_type = is_string($_POST['service_type'] ?? null)
        ? $_POST['service_type']
        : '';

    $description = is_string($_POST['description'] ?? null)
        ? trim($_POST['description'])
        : '';

    $price = is_string($_POST['price'] ?? null)
        ? trim($_POST['price'])
        : '';

    $service_image = null;

    // Validate information
    if (
        !$provider_id ||
        $provider_id <= 0 ||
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

    } else {

        // Verify that the selected user is a provider
        $stmt = db()->prepare(
            "SELECT id
             FROM users
             WHERE id = ?
             AND role = 'provider'"
        );

        $stmt->execute([$provider_id]);

        if (!$stmt->fetch()) {

            $error = 'The selected provider does not exist.';

        }

    }

    // Upload service image
    if (
        $error === '' &&
        isset($_FILES['service_image']) &&
        $_FILES['service_image']['error'] !== UPLOAD_ERR_NO_FILE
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

                $error = 'Only JPG, PNG and WEBP images are allowed.';

            } else {

                $uploadDir = __DIR__ . '/uploads/services/';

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

                        $service_image =
                            'uploads/services/' . $fileName;

                    } else {

                        $error = 'Unable to save uploaded image.';

                    }

                }

            }

        }

    }

    // Save service in the database
    if ($error === '') {

        try {

            $stmt = db()->prepare(
                "INSERT INTO services
                (
                    provider_id,
                    service_name,
                    service_type,
                    description,
                    price,
                    service_image
                )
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

            unset($_SESSION['admin_service_csrf']);

            header(
                'Location: admindashboard.php?service_added=1#services'
            );

            exit;

        } catch (PDOException $ex) {

            error_log($ex->getMessage());

            // Remove uploaded image if database insertion fails
            if (
                $service_image !== null &&
                is_file(__DIR__ . '/' . $service_image)
            ) {

                unlink(__DIR__ . '/' . $service_image);

            }

            $error = 'Unable to add the service. Please try again.';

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

    <title>Add Service - Admin Workspace</title>

    <link rel="stylesheet" href="style.css?v=25">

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

        .admin-service-field input:focus,
        .admin-service-field select:focus,
        .admin-service-field textarea:focus {
            outline: none;
            border-color: #c7a35b;
            box-shadow: 0 0 0 3px rgba(199,163,91,0.12);
        }

        .admin-service-field textarea {
            resize: vertical;
        }

        .admin-service-field small {
            display: block;
            color: #897567;
            margin-top: 7px;
            font-size: 12px;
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

        .admin-service-actions button:disabled {
            opacity: 0.5;
            cursor: not-allowed;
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

    <h1>Add a Service</h1>

    <p class="admin-service-intro">

        Create a new service for a registered provider.

    </p>

    <?php if ($error !== ''): ?>

        <div class="admin-service-error" role="alert">

            <?= e($error) ?>

        </div>

    <?php endif; ?>

    <?php if (empty($providers)): ?>

        <div class="admin-service-error">

            No registered providers are available.
            A provider account must exist before adding a service.

        </div>

    <?php endif; ?>

    <form class="admin-service-form"
          method="post"
          action="adminaddservice.php"
          enctype="multipart/form-data">

        <input type="hidden"
               name="csrf_token"
               value="<?= e($_SESSION['admin_service_csrf']) ?>">

        <!-- Provider -->

        <div class="admin-service-field admin-service-wide">

            <label for="provider_id">

                Service Provider

            </label>

            <select id="provider_id"
                    name="provider_id"
                    required>

                <option value="">

                    Choose a registered provider

                </option>

                <?php foreach ($providers as $provider): ?>

                    <option
                        value="<?= (int) $provider['id'] ?>"
                        <?= (int) $provider_id === (int) $provider['id']
                            ? 'selected'
                            : '' ?>>

                        <?= e($provider['name']) ?>

                        — <?= e($provider['email']) ?>

                    </option>

                <?php endforeach; ?>

            </select>

        </div>

        <!-- Service name -->

        <div class="admin-service-field">

            <label for="service_name">

                Service Name

            </label>

            <input type="text"
                   id="service_name"
                   name="service_name"
                   placeholder="e.g. Wedding Catering"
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
                      placeholder="Describe the service..."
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
                   placeholder="e.g. 2500"
                   value="<?= e($price) ?>"
                   required>

        </div>

        <!-- Service image -->

        <div class="admin-service-field">

            <label for="service_image">

                Service Image

            </label>

            <input type="file"
                   id="service_image"
                   name="service_image"
                   accept="image/jpeg,image/png,image/webp">

            <small>

                JPG, PNG or WEBP. Maximum 5 MB.

            </small>

        </div>

        <!-- Actions -->

        <div class="admin-service-actions admin-service-wide">

            <button type="submit"
                <?= empty($providers) ? 'disabled' : '' ?>>

                Add Service

            </button>

            <a href="admindashboard.php#services">

                Cancel

            </a>

        </div>

    </form>

</main>

</body>
</html>

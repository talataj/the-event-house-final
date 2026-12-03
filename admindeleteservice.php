
<?php
require_once __DIR__ . '/config.php';

require_role(['admin']);

$pdo = db();

// CSRF protection
if (empty($_SESSION['admin_delete_service_csrf'])) {
    $_SESSION['admin_delete_service_csrf'] =
        bin2hex(random_bytes(32));
}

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
            users.name AS provider_name

     FROM services

     INNER JOIN users
         ON services.provider_id = users.id

     WHERE services.id = ?"
);

$stmt->execute([$id]);

$service = $stmt->fetch();

if (!$service) {
    http_response_code(404);
    exit('Service not found.');
}

// Count related bookings
$stmt = $pdo->prepare(
    "SELECT COUNT(*)
     FROM bookings
     WHERE service_id = ?"
);

$stmt->execute([$id]);

$bookingCount = (int) $stmt->fetchColumn();

$error = '';

// Process deletion
if ($_SERVER['REQUEST_METHOD'] === 'POST') {

    $token = $_POST['csrf_token'] ?? '';

    if (
        !is_string($token) ||
        !hash_equals(
            $_SESSION['admin_delete_service_csrf'],
            $token
        )
    ) {
        http_response_code(403);
        exit('Invalid security token.');
    }

    try {

        $pdo->beginTransaction();

        // Lock service during deletion
        $stmt = $pdo->prepare(
            "SELECT id
             FROM services
             WHERE id = ?
             FOR UPDATE"
        );

        $stmt->execute([$id]);

        if (!$stmt->fetch()) {

            $pdo->rollBack();

            $error = 'Service not found.';

        } else {

            // Check bookings again before deletion
            $stmt = $pdo->prepare(
                "SELECT COUNT(*)
                 FROM bookings
                 WHERE service_id = ?"
            );

            $stmt->execute([$id]);

            $bookingCount =
                (int) $stmt->fetchColumn();

            if ($bookingCount > 0) {

                $pdo->rollBack();

                $error =
                    'Cannot delete this service because it has existing bookings.';

            } else {

                // Delete only the selected service
                $stmt = $pdo->prepare(
                    "DELETE FROM services
                     WHERE id = ?
                     AND NOT EXISTS (
                         SELECT 1
                         FROM bookings
                         WHERE service_id = ?
                     )"
                );

                $stmt->execute([$id, $id]);

                if ($stmt->rowCount() !== 1) {

                    $pdo->rollBack();

                    $error =
                        'The service could not be deleted.';

                } else {

                    $pdo->commit();

                    unset(
                        $_SESSION['admin_delete_service_csrf']
                    );

                    header(
                        'Location: admindashboard.php?service_deleted=1#services'
                    );

                    exit;

                }

            }

        }

    } catch (PDOException $ex) {

        if ($pdo->inTransaction()) {
            $pdo->rollBack();
        }

        error_log($ex->getMessage());

        $error =
            'Unable to delete the service. It may be linked to other records.';

    }

}

?>

<!DOCTYPE html>
<html lang="en">

<head>

    <meta charset="utf-8">

    <meta name="viewport"
          content="width=device-width, initial-scale=1.0">

    <title>Delete Service - Admin Workspace</title>

    <link rel="stylesheet" href="style.css?v=27">

    <style>

        .admin-delete-page {
            background: #f8f5ef;
        }

        .admin-delete-container {
            max-width: 650px;
            margin: 60px auto;
            padding: 40px;
            background: #fffdf8;
            border: 1px solid #ded6c8;
            border-radius: 16px;
            box-sizing: border-box;
        }

        .admin-delete-kicker {
            color: #967135;
            font-size: 11px;
            font-weight: 600;
            letter-spacing: 2px;
        }

        .admin-delete-container h1 {
            font-family: Georgia, serif;
            font-size: 36px;
            font-weight: 400;
            color: #49392e;
            margin: 12px 0;
        }

        .admin-delete-intro {
            color: #897567;
            font-size: 14px;
            line-height: 1.7;
            margin-bottom: 25px;
        }

        .delete-service-card {
            display: flex;
            align-items: center;
            gap: 22px;
            padding: 22px;
            border: 1px solid #ded6c8;
            border-radius: 12px;
            background: #f8f5ef;
            margin: 25px 0;
        }

        .delete-service-card img {
            width: 110px;
            height: 110px;
            object-fit: cover;
            border-radius: 10px;
        }

        .delete-service-info {
            flex: 1;
            min-width: 0;
        }

        .delete-service-info h2 {
            color: #49392e;
            font-size: 23px;
            margin: 0 0 10px;
        }

        .delete-service-info p {
            color: #897567;
            font-size: 14px;
            margin: 6px 0;
        }

        .delete-service-price {
            color: #967135 !important;
            font-weight: 700;
        }

        .delete-warning {
            padding: 18px;
            border: 1px solid #ecc8c4;
            border-radius: 10px;
            background: #f8e5e3;
            color: #a83232;
            font-size: 14px;
            line-height: 1.7;
            margin: 22px 0;
        }

        .delete-notice {
            padding: 18px;
            border: 1px solid #ddd3bd;
            border-radius: 10px;
            background: #f3eee4;
            color: #786342;
            font-size: 14px;
            line-height: 1.7;
            margin: 22px 0;
        }

        .delete-actions {
            display: flex;
            align-items: center;
            flex-wrap: wrap;
            gap: 20px;
            margin-top: 30px;
        }

        .delete-actions button {
            padding: 13px 24px;
            background: #ac403b;
            color: #ffffff;
            border: none;
            border-radius: 6px;
            font-weight: 600;
            cursor: pointer;
        }

        .delete-actions button:hover {
            background: #90332f;
        }

        .delete-actions button:disabled {
            opacity: 0.45;
            cursor: not-allowed;
        }

        .delete-actions a {
            color: #294333;
            text-decoration: none;
            font-weight: 500;
        }

        @media (max-width: 650px) {

            .admin-delete-container {
                margin: 25px 15px;
                padding: 25px;
            }

            .delete-service-card {
                align-items: flex-start;
                flex-direction: column;
            }

        }

    </style>

</head>

<body class="admin-page admin-delete-page">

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

<main class="admin-delete-container">

    <p class="admin-delete-kicker">

        THE EVENT HOUSE / SERVICE MANAGEMENT

    </p>

    <h1>Delete Service</h1>

    <p class="admin-delete-intro">

        Review the service information before
        confirming deletion.

    </p>

    <?php if ($error !== ''): ?>

        <div class="delete-warning" role="alert">

            <?= e($error) ?>

        </div>

    <?php endif; ?>

    <!-- Selected service -->

    <div class="delete-service-card">

        <?php if (!empty($service['service_image'])): ?>

            <img src="<?= e($service['service_image']) ?>"
                 alt="<?= e($service['service_name']) ?>">

        <?php endif; ?>

        <div class="delete-service-info">

            <h2>

                <?= e($service['service_name']) ?>

            </h2>

            <p>

                Provider:
                <?= e($service['provider_name']) ?>

            </p>

            <p>

                Category:
                <?= e(ucfirst($service['service_type'])) ?>

            </p>

            <p class="delete-service-price">

                <?= number_format(
                    (float) $service['price'],
                    2
                ) ?>

                ILS

            </p>

            <p>

                Related bookings:
                <?= $bookingCount ?>

            </p>

        </div>

    </div>

    <?php if ($bookingCount > 0): ?>

        <div class="delete-warning">

            <strong>Deletion is not allowed.</strong>

            <p>

                This service is associated with

                <?= $bookingCount ?>

                booking(s).

                Deleting it would affect existing
                booking records.

            </p>

        </div>

    <?php else: ?>

        <div class="delete-notice">

            <strong>Confirm service deletion</strong>

            <p>

                This service has no existing bookings.
                You can safely remove it from the platform.

                This action cannot be undone.

            </p>

        </div>

    <?php endif; ?>

    <form method="post"
          action="admindeleteservice.php?id=<?= (int) $id ?>">

        <input type="hidden"
               name="csrf_token"
               value="<?= e(
                   $_SESSION['admin_delete_service_csrf']
               ) ?>">

        <div class="delete-actions">

            <button type="submit"
                <?= $bookingCount > 0 ? 'disabled' : '' ?>
                    onclick="return confirm('Are you sure you want to delete this service?');">

                Delete Service

            </button>

            <a href="admindashboard.php#services">

                Cancel

            </a>

        </div>

    </form>

</main>

</body>

</html>

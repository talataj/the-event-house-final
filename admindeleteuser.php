
<?php
require_once __DIR__ . '/config.php';

require_role(['admin']);

$pdo = db();

$admin_id = (int) $_SESSION['user_id'];

// Verify administrator
$stmt = $pdo->prepare(
    "SELECT id FROM users
     WHERE id = ? AND role = 'admin'"
);

$stmt->execute([$admin_id]);

if (!$stmt->fetch()) {
    http_response_code(403);
    exit('Access denied.');
}

// Allow POST requests only
if ($_SERVER['REQUEST_METHOD'] !== 'POST') {
    http_response_code(405);
    exit('Method not allowed.');
}

// Check CSRF token
$token = $_POST['csrf_token'] ?? '';

if (
    empty($_SESSION['admin_csrf']) ||
    !is_string($token) ||
    !hash_equals($_SESSION['admin_csrf'], $token)
) {
    http_response_code(403);
    exit('Invalid security token.');
}

// Get user ID
$id = filter_input(
    INPUT_POST,
    'id',
    FILTER_VALIDATE_INT
);

if (!$id || $id < 1) {
    http_response_code(400);
    exit('Invalid user ID.');
}

try {

    $pdo->beginTransaction();

    // Get and lock user
    $stmt = $pdo->prepare(
        "SELECT id, role FROM users
         WHERE id = ?
         FOR UPDATE"
    );

    $stmt->execute([$id]);

    $user = $stmt->fetch();

    if (!$user) {

        throw new RuntimeException(
            'User not found.'
        );

    }

    // Protect administrator accounts
    if (
        $user['role'] === 'admin' ||
        $id === $admin_id
    ) {

        throw new RuntimeException(
            'Administrator accounts cannot be deleted.'
        );

    }

    // Check existing bookings
    $stmt = $pdo->prepare(
        "SELECT COUNT(*)
         FROM bookings
         WHERE client_id = ?"
    );

    $stmt->execute([$id]);

    $booking_count = (int) $stmt->fetchColumn();

    if ($booking_count > 0) {

        throw new RuntimeException(
            'Cannot delete this user because the account has bookings.'
        );

    }

    // Check existing services
    $stmt = $pdo->prepare(
        "SELECT COUNT(*)
         FROM services
         WHERE provider_id = ?"
    );

    $stmt->execute([$id]);

    $service_count = (int) $stmt->fetchColumn();

    if ($service_count > 0) {

        throw new RuntimeException(
            'Cannot delete this provider because the account has services.'
        );

    }

    // Delete user
    $stmt = $pdo->prepare(
        "DELETE FROM users
         WHERE id = ?
         AND role IN ('client', 'provider')"
    );

    $stmt->execute([$id]);

    if ($stmt->rowCount() !== 1) {

        throw new RuntimeException(
            'Unable to delete this user.'
        );

    }

    $pdo->commit();

    $_SESSION['admin_user_message'] =
        'User deleted successfully!';

} catch (PDOException $ex) {

    if ($pdo->inTransaction()) {
        $pdo->rollBack();
    }

    error_log($ex->getMessage());

    $_SESSION['admin_user_error'] =
        'Unable to delete this user. Related records may exist.';

} catch (RuntimeException $ex) {

    if ($pdo->inTransaction()) {
        $pdo->rollBack();
    }

    $_SESSION['admin_user_error'] =
        $ex->getMessage();

}

header('Location: admindashboard.php#users');

exit;

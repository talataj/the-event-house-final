
<?php
require_once __DIR__ . '/config.php';

require_role(['client']);

// Allow POST requests only
if ($_SERVER['REQUEST_METHOD'] !== 'POST') {

    http_response_code(405);
    exit('Method not allowed.');

}

// CSRF protection
$token = $_POST['csrf_token'] ?? '';

if (
    empty($_SESSION['booking_csrf']) ||
    !is_string($token) ||
    !hash_equals($_SESSION['booking_csrf'], $token)
) {

    http_response_code(403);
    exit('Invalid request.');

}

// Get logged-in client
$client_id = (int) $_SESSION['user_id'];

// Get booking ID
$booking_id = filter_input(
    INPUT_POST,
    'booking_id',
    FILTER_VALIDATE_INT
);

if (!$booking_id || $booking_id < 1) {

    http_response_code(400);
    exit('Invalid booking ID.');

}

try {

    // Cancel only the client's pending bookings
    $stmt = db()->prepare(
        "UPDATE bookings
         SET status = 'cancelled'
         WHERE id = ?
         AND client_id = ?
         AND status = 'pending'"
    );

    $stmt->execute([
        $booking_id,
        $client_id
    ]);

    if ($stmt->rowCount() !== 1) {

        header(
            'Location: clientdashboard.php?booking=error#bookings'
        );

        exit;
    }

    header(
        'Location: clientdashboard.php?booking=cancelled#bookings'
    );

    exit;

} catch (PDOException $ex) {

    error_log($ex->getMessage());

    header(
        'Location: clientdashboard.php?booking=error#bookings'
    );

    exit;
}

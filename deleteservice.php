<?php


require_once __DIR__ . '/config.php';

require_role(['provider']);

if ($_SERVER['REQUEST_METHOD'] !== 'POST') {
    http_response_code(405);
    exit('Method not allowed.');
}

$token = $_POST['csrf_token'] ?? '';

if (
    empty($_SESSION['service_csrf']) ||
    !is_string($token) ||
    !hash_equals($_SESSION['service_csrf'], $token)
) {
    http_response_code(403);
    exit('Invalid request.');
}

$provider_id = (int)$_SESSION['user_id'];

$service_id = filter_input(
    INPUT_POST,
    'id',
    FILTER_VALIDATE_INT
);

if (!$service_id || $service_id < 1) {
    http_response_code(400);
    exit('Invalid service ID.');
}

try {

    $stmt = db()->prepare(
        "DELETE FROM services
         WHERE id = ?
         AND provider_id = ?"
    );

    $stmt->execute([
        $service_id,
        $provider_id
    ]);

    if ($stmt->rowCount() === 0) {
        http_response_code(404);
        exit('Service not found or access denied.');
    }

    header(
        'Location: providerdashboard.php?service=deleted#services'
    );

    exit;

} catch (PDOException $ex) {

    error_log($ex->getMessage());

    http_response_code(500);
    exit('Unable to delete the service.');
}


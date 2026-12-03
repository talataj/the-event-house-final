<?php
require_once __DIR__ . '/config.php';
require_role(['provider']);
date_default_timezone_set('Asia/Hebron');
header('Cache-Control: no-store');

function booking_redirect(string $status): void {
    header('Location: providerdashboard.php?booking=' . $status . '#bookings', true, 303);
    exit;
}

if ($_SERVER['REQUEST_METHOD'] !== 'POST') {
    http_response_code(405);
    header('Allow: POST');
    exit('Method not allowed.');
}
$token = $_POST['csrf_token'] ?? null;
$expected = $_SESSION['booking_csrf'] ?? null;
if (!is_string($token) || !is_string($expected) || $expected === '' || !hash_equals($expected, $token)) {
    http_response_code(403);
    exit('Invalid security token.');
}
$id = filter_var($_POST['booking_id'] ?? null, FILTER_VALIDATE_INT);
$action = $_POST['action'] ?? '';
$provider_id = (int) ($_SESSION['user_id'] ?? 0);
if (!$id || $id < 1 || $provider_id < 1 || !in_array($action, ['accept', 'reject', 'complete'], true)) {
    booking_redirect('error');
}
$pdo = db();
try {
    $pdo->beginTransaction();
    // Same provider-row lock as booking.php: serialize competing operations.
    $stmt = $pdo->prepare("SELECT id FROM users WHERE id = ? AND role = 'provider' FOR UPDATE");
    $stmt->execute([$provider_id]);
    if (!$stmt->fetch()) {
        $pdo->rollBack();
        booking_redirect('error');
    }
    // Read current booking and verify ownership on the server.
    $stmt = $pdo->prepare("SELECT b.id, b.status, b.event_date FROM bookings b
        INNER JOIN services s ON s.id = b.service_id
        WHERE b.id = ? AND s.provider_id = ? FOR UPDATE");
    $stmt->execute([$id, $provider_id]);
    $booking = $stmt->fetch();
    if (!$booking) {
        $pdo->rollBack();
        booking_redirect('error');
    }
    $old = $booking['status'];
    if ($action === 'accept' && $old === 'pending') {
        // Check every service of this provider, not just the selected service.
        $stmt = $pdo->prepare("SELECT b.id FROM bookings b
            INNER JOIN services s ON s.id = b.service_id
            WHERE s.provider_id = ? AND b.event_date = ? AND b.id <> ?
            AND b.status IN ('accepted', 'completed') LIMIT 1 FOR UPDATE");
        $stmt->execute([$provider_id, $booking['event_date'], $id]);
        if ($stmt->fetch()) {
            $pdo->rollBack();
            booking_redirect('conflict');
        }
        $new = 'accepted';
    } elseif ($action === 'reject' && $old === 'pending') {
        $new = 'rejected';
    } elseif ($action === 'complete' && $old === 'accepted' && $booking['event_date'] <= date('Y-m-d')) {
        $new = 'completed';
    } else {
        $pdo->rollBack();
        booking_redirect('error');
    }
    $stmt = $pdo->prepare("UPDATE bookings b INNER JOIN services s ON s.id = b.service_id
        SET b.status = ? WHERE b.id = ? AND s.provider_id = ? AND b.status = ?");
    $stmt->execute([$new, $id, $provider_id, $old]);
    if ($stmt->rowCount() !== 1) {
        $pdo->rollBack();
        booking_redirect('error');
    }
    $pdo->commit();
    booking_redirect($new);
} catch (PDOException $ex) {
    if ($pdo->inTransaction()) {
        $pdo->rollBack();
    }
    error_log($ex->getMessage());
    booking_redirect('error');
}

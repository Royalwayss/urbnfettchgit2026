<?php
/**
 * AJAX endpoint - always responds with JSON, even when not logged in
 * (unlike the shared auth.php, which redirects to the HTML login page -
 * that would break a fetch() call expecting JSON if a session expires).
 */
if (session_status() === PHP_SESSION_NONE) {
    session_start();
}

header('Content-Type: application/json');

require_once __DIR__ . '/../include/db.php';

if (empty($_SESSION['admin_id'])) {
    http_response_code(401);
    echo json_encode(['status' => 'error', 'message' => 'Session expired. Please log in again.']);
    exit;
}

$id = isset($_GET['id']) ? (int) $_GET['id'] : 0;

if ($id <= 0) {
    echo json_encode(['status' => 'error', 'message' => 'Invalid ID.']);
    exit;
}

$stmt = $conn->prepare('SELECT id, name, email, phone, position, message, resume_path, created_at, is_seen FROM career_applications WHERE id = ? LIMIT 1');
$stmt->bind_param('i', $id);
$stmt->execute();
$row = $stmt->get_result()->fetch_assoc();
$stmt->close();

if (!$row) {
    echo json_encode(['status' => 'error', 'message' => 'Record not found.']);
    exit;
}

// Mark as seen (only needs to run once, but harmless if already seen)
if ((int) $row['is_seen'] === 0) {
    $update = $conn->prepare('UPDATE career_applications SET is_seen = 1 WHERE id = ?');
    $update->bind_param('i', $id);
    $update->execute();
    $update->close();
}

echo json_encode(['status' => 'success', 'data' => $row]);

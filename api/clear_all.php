<?php
header('Content-Type: application/json');

require_once '../config/db.php';
require_once '../includes/functions.php';

if (!isLoggedIn()) {
    http_response_code(401);
    echo json_encode(['error' => 'Unauthorized']);
    exit;
}

$user_id = $_SESSION['user_id'];

try {
    $stmt = $pdo->prepare("DELETE FROM health_entries WHERE user_id = ?");
    $stmt->execute([$user_id]);
    echo json_encode(['success' => true, 'message' => 'All your data has been cleared']);
} catch (Exception $e) {
    http_response_code(500);
    echo json_encode(['error' => 'Failed to clear data']);
}
?>
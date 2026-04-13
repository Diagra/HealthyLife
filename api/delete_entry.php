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
$input = json_decode(file_get_contents('php://input'), true);

if (empty($input['date'])) {
    http_response_code(400);
    echo json_encode(['error' => 'Date required']);
    exit;
}

try {
    $stmt = $pdo->prepare("DELETE FROM health_entries WHERE user_id = ? AND entry_date = ?");
    $stmt->execute([$user_id, $input['date']]);
    echo json_encode(['success' => true]);
} catch (Exception $e) {
    http_response_code(500);
    echo json_encode(['error' => 'Failed to delete']);
}
?>
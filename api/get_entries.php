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
    $stmt = $pdo->prepare("
        SELECT entry_date, steps, water_ml, calories_burned, sleep_hours, exercise_min 
        FROM health_entries 
        WHERE user_id = ? 
        ORDER BY entry_date DESC
    ");
    $stmt->execute([$user_id]);
    $entries = $stmt->fetchAll();
    echo json_encode($entries);
} catch (Exception $e) {
    http_response_code(500);
    echo json_encode([]);
}
?>
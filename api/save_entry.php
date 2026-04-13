<?php
header('Content-Type: application/json');
header('Access-Control-Allow-Origin: *');
header('Access-Control-Allow-Methods: POST');
header('Access-Control-Allow-Headers: Content-Type');

require_once '../config/db.php';
require_once '../includes/functions.php';

if (!isLoggedIn()) {
    http_response_code(401);
    echo json_encode(['error' => 'Unauthorized']);
    exit;
}

$user_id = $_SESSION['user_id'];
$input = json_decode(file_get_contents('php://input'), true);

if (!$input || empty($input['date'])) {
    http_response_code(400);
    echo json_encode(['error' => 'Date is required']);
    exit;
}

$date       = $input['date'];
$steps      = (int)($input['steps'] ?? 0);
$water      = (int)($input['water'] ?? 0);
$calories   = (int)($input['calories'] ?? 0);
$sleep      = round((float)($input['sleep'] ?? 0), 1);
$exercise   = (int)($input['exercise'] ?? 0);

try {
    $sql = "INSERT INTO health_entries 
            (user_id, entry_date, steps, water_ml, calories_burned, sleep_hours, exercise_min)
            VALUES (?, ?, ?, ?, ?, ?, ?)
            ON DUPLICATE KEY UPDATE 
            steps = VALUES(steps),
            water_ml = VALUES(water_ml),
            calories_burned = VALUES(calories_burned),
            sleep_hours = VALUES(sleep_hours),
            exercise_min = VALUES(exercise_min)";

    $stmt = $pdo->prepare($sql);
    $stmt->execute([$user_id, $date, $steps, $water, $calories, $sleep, $exercise]);

    echo json_encode(['success' => true, 'message' => 'Entry saved successfully']);
} catch (Exception $e) {
    http_response_code(500);
    echo json_encode(['error' => 'Failed to save entry']);
}
?>
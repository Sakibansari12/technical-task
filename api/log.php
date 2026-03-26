<?php
require_once '../classes/ActivityLogger.php';
require_once '../classes/RateLimiter.php';

header("Content-Type: application/json");

(new RateLimiter())->check();

$data = json_decode(file_get_contents("php://input"), true);

if (!isset($data['user_id'], $data['action'])) {
    echo json_encode(['error' => 'Invalid input']);
    exit;
}

$logger = new ActivityLogger();
$logger->log($data['user_id'], $data['action'], $data['metadata'] ?? []);

echo json_encode(['message' => 'Logged successfully']);
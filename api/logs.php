<?php
require_once '../config/database.php';
require_once '../classes/RateLimiter.php';

header("Content-Type: application/json");

(new RateLimiter())->check();

$db = (new Database())->connect();

$where = [];
$params = [];


if (!empty($_GET['user_id'])) {
    $where[] = "user_id = :user_id";
    $params[':user_id'] = $_GET['user_id'];
}

if (!empty($_GET['action'])) {
    $where[] = "action = :action";
    $params[':action'] = $_GET['action'];
}

if (!empty($_GET['date_from'])) {
    $where[] = "created_at >= :date_from";
    $params[':date_from'] = $_GET['date_from'];
}

if (!empty($_GET['date_to'])) {
    $where[] = "created_at <= :date_to";
    $params[':date_to'] = $_GET['date_to'];
}

$whereSQL = $where ? "WHERE " . implode(" AND ", $where) : "";


$limit = $_GET['limit'] ?? 20;
$offset = $_GET['offset'] ?? 0;

$query = "SELECT * FROM activity_logs 
          $whereSQL 
          ORDER BY created_at DESC 
          LIMIT :limit OFFSET :offset";

$stmt = $db->prepare($query);


foreach ($params as $key => $val) {
    $stmt->bindValue($key, $val);
}

$stmt->bindValue(':limit', (int)$limit, PDO::PARAM_INT);
$stmt->bindValue(':offset', (int)$offset, PDO::PARAM_INT);

$stmt->execute();

echo json_encode($stmt->fetchAll(PDO::FETCH_ASSOC));
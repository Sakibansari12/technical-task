<?php
require_once '../config/database.php';

header("Content-Type: application/json");

$cacheFile = "../cache/top_users.json";


if (file_exists($cacheFile) && time() - filemtime($cacheFile) < 120) {
    echo file_get_contents($cacheFile);
    exit;
}

$db = (new Database())->connect();

$query = "SELECT user_id, COUNT(*) as total 
          FROM activity_logs 
          GROUP BY user_id 
          ORDER BY total DESC 
          LIMIT 5";

$data = $db->query($query)->fetchAll(PDO::FETCH_ASSOC);

file_put_contents($cacheFile, json_encode($data));

echo json_encode($data);
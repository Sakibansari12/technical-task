<?php
require_once '../config/database.php';

header("Content-Type: application/json");

$db = (new Database())->connect();


$q1 = "SELECT user_id, COUNT(*) as total, MIN(created_at) as start_time
       FROM activity_logs
       GROUP BY user_id, DATE_FORMAT(created_at, '%Y-%m-%d %H:%i')
       HAVING total > 10";


$q2 = "SELECT user_id, COUNT(DISTINCT ip_address) as ip_count
       FROM activity_logs
       WHERE created_at >= NOW() - INTERVAL 5 MINUTE
       GROUP BY user_id
       HAVING ip_count > 1";

$data = [
    'high_activity' => $db->query($q1)->fetchAll(PDO::FETCH_ASSOC),
    'multiple_ips' => $db->query($q2)->fetchAll(PDO::FETCH_ASSOC)
];

echo json_encode($data);
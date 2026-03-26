<?php
require_once __DIR__ . '/../config/database.php';

class ActivityLogger {
    private $db;

    public function __construct() {
        $database = new Database();
        $this->db = $database->connect();
    }

    public function log($userId, $action, $metadata = []) {
        $query = "INSERT INTO activity_logs 
                  (user_id, action, metadata, ip_address, user_agent) 
                  VALUES (:user_id, :action, :metadata, :ip, :agent)";

        $stmt = $this->db->prepare($query);

        $stmt->execute([
            ':user_id' => $userId,
            ':action' => $action,
            ':metadata' => json_encode($metadata),
            ':ip' => $_SERVER['REMOTE_ADDR'],
            ':agent' => $_SERVER['HTTP_USER_AGENT']
        ]);

        return true;
    }
}
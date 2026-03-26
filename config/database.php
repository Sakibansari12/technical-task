<?php
class Database {
    private $host = "127.0.0.1";
    private $port = "3306"; 
    private $db_name = "activity_db"; 
    private $username = "root";
    private $password = "";

    public function connect() {
        try {
            return new PDO(
                "mysql:host=$this->host;port=$this->port;dbname=$this->db_name;charset=utf8mb4",
                $this->username,
                $this->password,
                [PDO::ATTR_ERRMODE => PDO::ERRMODE_EXCEPTION]
            );
        } catch (PDOException $e) {
            header("Content-Type: application/json");
            echo json_encode([
                "error" => "DB connection failed",
                "message" => $e->getMessage()
            ]);
            exit;
        }
    }
}
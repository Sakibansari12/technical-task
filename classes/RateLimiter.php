<?php
class RateLimiter {
    private $limit = 100;
    private $window = 3600; 

    public function check() {
        $ip = $_SERVER['REMOTE_ADDR'];
        $file = __DIR__ . "/../cache/rate_" . md5($ip) . ".json";

        $data = ['count' => 0, 'time' => time()];

        if (file_exists($file)) {
            $data = json_decode(file_get_contents($file), true);

            if (time() - $data['time'] > $this->window) {
                $data = ['count' => 0, 'time' => time()];
            }
        }

        if ($data['count'] >= $this->limit) {
            http_response_code(429);
            echo json_encode(['error' => 'Rate limit exceeded']);
            exit;
        }

        $data['count']++;
        file_put_contents($file, json_encode($data));
    }
}
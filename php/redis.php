<?php
// php/redis.php  — Redis connection

$redis = new Redis();

try {
    $redis->connect('127.0.0.1', 6379);
    // If Redis requires a password, uncomment below:
    // $redis->auth('your_redis_password');
} catch (Exception $e) {
    http_response_code(500);
    echo json_encode(['status' => 'error', 'message' => 'Redis connection failed.']);
    exit;
}
?>

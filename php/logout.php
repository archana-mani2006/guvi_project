<?php
header('Content-Type: application/json');

$token = $_POST['token'] ?? '';

if ($token && extension_loaded('redis')) {
    try {
        $redis = new Redis();
        $redis->connect('127.0.0.1', 6379);
        $redis->del('session:' . $token);
    } catch (Exception $e) {
        // silently ignore
    }
}

echo json_encode(['status' => 'success']);
exit;
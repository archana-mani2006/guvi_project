<?php
header('Content-Type: application/json');
ini_set('display_errors', 0);

require_once 'db.php';

$email    = $_POST['email']    ?? '';
$password = $_POST['password'] ?? '';

if (empty($email) || empty($password)) {
    echo json_encode(['status' => 'error', 'message' => 'Email and password are required.']);
    exit;
}

$stmt = $mysqli->prepare("SELECT id, name, email, password FROM users WHERE email = ?");
$stmt->bind_param("s", $email);
$stmt->execute();
$result = $stmt->get_result();
$user = $result->fetch_assoc();
$stmt->close();

if (!$user || !password_verify($password, $user['password'])) {
    echo json_encode(['status' => 'error', 'message' => 'Invalid email or password.']);
    exit;
}

// Create session token and store in Redis
$token = bin2hex(random_bytes(32));

if (extension_loaded('redis')) {
    try {
        $redis = new Redis();
        $redis->connect('127.0.0.1', 6379);
        $redis->setex('session:' . $token, 86400, (string)$user['id']);
    } catch (Exception $e) {
        error_log('Redis error: ' . $e->getMessage());
    }
}

echo json_encode([
    'status'  => 'success',
    'token'   => $token,
    'user_id' => (string)$user['id'],
    'name'    => $user['name'],
    'email'   => $user['email'],
]);
exit;
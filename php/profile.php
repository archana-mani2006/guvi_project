<?php
header('Content-Type: application/json');
ini_set('display_errors', 0);

require_once 'db.php';

$method = $_SERVER['REQUEST_METHOD'];

// GET - load profile from MongoDB
if ($method === 'GET') {
    $userId = $_GET['user_id'] ?? '';

    if (extension_loaded('mongodb') && file_exists('mongo.php')) {
        require_once 'mongo.php';
        if (isset($mongoDB)) {
            $doc = $mongoDB->profiles->findOne(['user_id' => $userId]);
            if ($doc) {
                echo json_encode([
                    'status'  => 'success',
                    'profile' => [
                        'age'     => $doc['age']     ?? '',
                        'dob'     => $doc['dob']     ?? '',
                        'contact' => $doc['contact'] ?? '',
                        'city'    => $doc['city']    ?? '',
                        'bio'     => $doc['bio']     ?? '',
                    ]
                ]);
                exit;
            }
        }
    }

    echo json_encode(['status' => 'success', 'profile' => null]);
    exit;
}

// POST - save profile to MongoDB
if ($method === 'POST') {
    $userId  = $_POST['user_id'] ?? '';
    $age     = $_POST['age']     ?? '';
    $dob     = $_POST['dob']     ?? '';
    $contact = $_POST['contact'] ?? '';
    $city    = $_POST['city']    ?? '';
    $bio     = $_POST['bio']     ?? '';

    if (extension_loaded('mongodb') && file_exists('mongo.php')) {
        require_once 'mongo.php';
        if (isset($mongoDB)) {
            $mongoDB->profiles->updateOne(
                ['user_id' => $userId],
                ['$set' => [
                    'user_id'    => $userId,
                    'age'        => $age,
                    'dob'        => $dob,
                    'contact'    => $contact,
                    'city'       => $city,
                    'bio'        => $bio,
                    'updated_at' => date('Y-m-d H:i:s'),
                ]],
                ['upsert' => true]
            );
        }
    }

    echo json_encode(['status' => 'success', 'message' => 'Profile updated.']);
    exit;
}
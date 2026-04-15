<?php
// Connects to MySQL using mysqli
$mysqli = new mysqli('localhost', 'root', '', 'guvi_app', 3306);

if ($mysqli->connect_error) {
    die(json_encode([
        'status'  => 'error',
        'message' => 'MySQL connection failed: ' . $mysqli->connect_error
    ]));
}
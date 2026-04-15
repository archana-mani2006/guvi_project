<?php
// php/mongo.php  — MongoDB connection

require_once __DIR__ . '/../vendor/autoload.php'; // MongoDB PHP library via Composer

$mongoClient = new MongoDB\Client("mongodb://localhost:27017");
$mongoDB     = $mongoClient->guvi_app;  // Database name: guvi_app
?>

<?php
// db.php - central connections for MySQL, Redis, MongoDB
header('Content-Type: application/json');

// --- MySQL (mysqli) ---
$DB_HOST = '127.0.0.1';
$DB_USER = 'root';
$DB_PASS = 'your_mysql_password';
$DB_NAME = 'internship';

$conn = new mysqli($DB_HOST, $DB_USER, $DB_PASS, $DB_NAME);
if ($conn->connect_error) {
    http_response_code(500);
    echo json_encode(['status'=>'error','message'=>'DB connection failed']);
    exit;
}
$conn->set_charset('utf8mb4');

// --- Redis ---
$redis = new Redis();
try {
    $redis->connect('127.0.0.1', 6379);
} catch (Exception $e) {
    // If Redis unavailable, still proceed but warn
    // (Production: fail hard or degrade gracefully)
}

// --- MongoDB (php mongodb driver via Composer) ---
require_once __DIR__ . '/vendor/autoload.php'; // ensure composer installed
try {
    $mongoClient = new MongoDB\Client("mongodb://127.0.0.1:27017");
    $mongoDB = $mongoClient->selectDatabase('internship');
    $profilesCollection = $mongoDB->selectCollection('profiles');
} catch (Exception $e) {
    // handle if needed
}

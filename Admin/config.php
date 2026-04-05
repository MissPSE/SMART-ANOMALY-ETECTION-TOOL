<?php
// config.php - Main configuration file
session_start();

// Database configuration
define('DB_HOST', 'localhost');
define('DB_USER', 'root');
define('DB_PASS', '');
define('DB_NAME', 'smart_anomaly_detection');

// Application configuration
define('APP_NAME', 'Smart Anomaly Detection');
define('APP_URL', 'http://localhost/Admin');
define('UPLOAD_DIR', __DIR__ . '/uploads/');
define('MAX_FILE_SIZE', 500 * 1024 * 1024); // 500MB
define('SESSION_LIFETIME', 24 * 60 * 60); // 24 hours

// Error reporting
error_reporting(E_ALL);
ini_set('display_errors', 1);

// Create upload directory if not exists
if (!file_exists(UPLOAD_DIR)) {
    mkdir(UPLOAD_DIR, 0777, true);
    mkdir(UPLOAD_DIR . 'temp/', 0777, true);
    mkdir(UPLOAD_DIR . 'avatars/', 0777, true);
}

// Database connection
$conn = new mysqli(DB_HOST, DB_USER, DB_PASS, DB_NAME);

if ($conn->connect_error) {
    die(json_encode(['success' => false, 'error' => 'Database connection failed: ' . $conn->connect_error]));
}

// Set charset
$conn->set_charset('utf8mb4');
?>
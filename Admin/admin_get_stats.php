<?php
// admin_get_stats.php - Get admin statistics
require_once 'config.php';
require_once 'session_manager.php';

header('Content-Type: application/json');

// Enable error reporting
error_reporting(E_ALL);
ini_set('display_errors', 1);

// Check if user is admin
$user = getCurrentUser();
if (!$user || $user['role'] !== 'admin') {
    echo json_encode(['success' => false, 'error' => 'Unauthorized']);
    exit;
}

// Get total users
$usersResult = $conn->query("SELECT COUNT(*) as total FROM users");
$totalUsers = $usersResult ? $usersResult->fetch_assoc()['total'] : 0;

// Get total analyses (if table exists)
$totalAnalyses = 0;
$threatsDetected = 0;
$cleanScans = 0;

$tableCheck = $conn->query("SHOW TABLES LIKE 'file_uploads'");
if ($tableCheck && $tableCheck->num_rows > 0) {
    $analysesResult = $conn->query("SELECT COUNT(*) as total FROM file_uploads");
    $totalAnalyses = $analysesResult ? $analysesResult->fetch_assoc()['total'] : 0;
    
    $threatsResult = $conn->query("SELECT COUNT(*) as total FROM file_uploads WHERE scan_result IN ('Suspicious', 'Infected')");
    $threatsDetected = $threatsResult ? $threatsResult->fetch_assoc()['total'] : 0;
    
    $cleanResult = $conn->query("SELECT COUNT(*) as total FROM file_uploads WHERE scan_result = 'Clean'");
    $cleanScans = $cleanResult ? $cleanResult->fetch_assoc()['total'] : 0;
}

echo json_encode([
    'success' => true,
    'stats' => [
        'total_users' => $totalUsers,
        'total_analyses' => $totalAnalyses,
        'threats_detected' => $threatsDetected,
        'clean_scans' => $cleanScans
    ]
]);

$conn->close();
?>
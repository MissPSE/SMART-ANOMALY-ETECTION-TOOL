<?php
// get_user_stats.php - Get user statistics
require_once 'config.php';

header('Content-Type: application/json');

// Check if user is logged in
$currentUser = $sessionManager->getCurrentUser();
if (!$currentUser) {
    echo json_encode(['success' => false, 'error' => 'Not authenticated']);
    exit;
}

$userId = $_GET['user_id'] ?? $currentUser['id'];

// Only allow users to view their own stats unless admin
if ($userId != $currentUser['id'] && $currentUser['role'] !== 'admin') {
    echo json_encode(['success' => false, 'error' => 'Unauthorized']);
    exit;
}

// Get total uploads and statistics
$stmt = $conn->prepare("
    SELECT 
        COUNT(*) as total_uploads,
        SUM(CASE WHEN result != 'Clean' THEN 1 ELSE 0 END) as infected_files,
        SUM(CASE WHEN result = 'Clean' THEN 1 ELSE 0 END) as clean_files,
        SUM(threats_found) as total_threats,
        MAX(uploaded_at) as last_upload
    FROM analysis_history 
    WHERE user_id = ?
");
$stmt->bind_param("i", $userId);
$stmt->execute();
$result = $stmt->get_result();
$stats = $result->fetch_assoc();

// Get member since date
$stmt = $conn->prepare("SELECT created_at FROM users WHERE id = ?");
$stmt->bind_param("i", $userId);
$stmt->execute();
$result = $stmt->get_result();
$user = $result->fetch_assoc();

echo json_encode([
    'success' => true,
    'total_uploads' => $stats['total_uploads'] ?? 0,
    'threats_found' => $stats['total_threats'] ?? 0,
    'clean_files' => $stats['clean_files'] ?? 0,
    'infected_files' => $stats['infected_files'] ?? 0,
    'last_upload' => $stats['last_upload'] ?? 'Never',
    'member_since' => date('M Y', strtotime($user['created_at']))
]);

$conn->close();
?>
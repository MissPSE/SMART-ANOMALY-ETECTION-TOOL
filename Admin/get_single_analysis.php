<?php
// get_single_analysis.php - Get single analysis details
require_once 'config.php';
require_once 'session_manager.php';

header('Content-Type: application/json');

// Check authentication
$user = getCurrentUser();
if (!$user) {
    echo json_encode(['success' => false, 'error' => 'Not authenticated']);
    exit;
}

$analysisId = isset($_GET['id']) ? intval($_GET['id']) : 0;

if ($analysisId <= 0) {
    echo json_encode(['success' => false, 'error' => 'Invalid analysis ID']);
    exit;
}

// Get analysis details
$stmt = $conn->prepare("
    SELECT 
        f.*,
        u.username,
        u.email as user_email
    FROM file_uploads f
    LEFT JOIN users u ON f.user_id = u.id
    WHERE f.id = ?
");
$stmt->bind_param("i", $analysisId);
$stmt->execute();
$result = $stmt->get_result();

if ($row = $result->fetch_assoc()) {
    // Check permission
    if ($user['role'] !== 'admin' && $row['user_id'] != $user['user_id']) {
        echo json_encode(['success' => false, 'error' => 'Permission denied']);
        exit;
    }
    
    echo json_encode([
        'success' => true,
        'data' => [
            'id' => $row['id'],
            'user_id' => $row['user_id'],
            'username' => $row['username'] ?? 'Unknown',
            'detection_type' => 'File Scan',
            'result' => $row['scan_result'] ?? 'Unknown',
            'risk' => $row['risk_level'] ?? 'Unknown',
            'filename' => $row['original_filename'] ?? 'N/A',
            'file_size' => $row['file_size'] ?? 0,
            'file_type' => $row['file_type'] ?? 'Unknown',
            'analysis_date' => $row['analyzed_at'] ?: $row['uploaded_at'],
            'created_at' => $row['uploaded_at']
        ]
    ]);
} else {
    echo json_encode(['success' => false, 'error' => 'Analysis not found']);
}

$conn->close();
?>
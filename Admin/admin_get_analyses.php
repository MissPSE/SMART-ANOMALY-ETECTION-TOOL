<?php
// admin_get_analyses.php - Get all analyses
require_once 'config.php';
require_once 'session_manager.php';

header('Content-Type: application/json');

// Check if user is admin
$user = getCurrentUser();
if (!$user || $user['role'] !== 'admin') {
    echo json_encode(['success' => false, 'error' => 'Unauthorized']);
    exit;
}

// Get all analyses with user information
$query = "
    SELECT 
        f.*,
        u.username,
        u.email as user_email
    FROM file_uploads f
    LEFT JOIN users u ON f.user_id = u.id
    ORDER BY f.uploaded_at DESC
    LIMIT 100
";

$result = $conn->query($query);

$analyses = [];
if ($result) {
    while ($row = $result->fetch_assoc()) {
        $analyses[] = [
            'id' => $row['id'],
            'user_id' => $row['user_id'],
            'username' => $row['username'] ?? 'Unknown',
            'detection_type' => 'File Scan',
            'result' => $row['scan_result'] ?? 'Unknown',
            'risk' => $row['risk_level'] ?? 'Unknown',
            'filename' => $row['original_filename'],
            'analysis_date' => $row['analyzed_at'] ?: $row['uploaded_at'],
            'created_at' => $row['uploaded_at']
        ];
    }
}

echo json_encode(['success' => true, 'analyses' => $analyses, 'total' => count($analyses)]);
$conn->close();
?>
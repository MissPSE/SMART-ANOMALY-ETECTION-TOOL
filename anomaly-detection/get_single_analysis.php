<?php
// get_single_analysis.php - Get single analysis details
session_start();
require_once 'config.php';
require_once 'session_manager.php';

header('Content-Type: application/json');

// Check authentication
$sessionToken = $_COOKIE['session_token'] ?? $_SESSION['session_token'] ?? null;
if (!$sessionToken) {
    echo json_encode(['success' => false, 'error' => 'Not authenticated']);
    exit;
}

$session = $sessionManager->validateSession($sessionToken);
if (!$session) {
    echo json_encode(['success' => false, 'error' => 'Session expired']);
    exit;
}

$analysisId = isset($_GET['id']) ? intval($_GET['id']) : 0;

if ($analysisId <= 0) {
    echo json_encode(['success' => false, 'error' => 'Invalid analysis ID']);
    exit;
}

// Get analysis details with user info
$stmt = $conn->prepare("
    SELECT 
        f.*,
        u.username,
        u.email as user_email,
        ar.threats_found,
        ar.clean_files,
        ar.suspicious_files,
        ar.scan_duration,
        ar.malware_type,
        ar.recommendations,
        ar.detailed_report
    FROM file_uploads f
    LEFT JOIN users u ON f.user_id = u.id
    LEFT JOIN analysis_results ar ON f.id = ar.upload_id
    WHERE f.id = ?
");
$stmt->bind_param("i", $analysisId);
$stmt->execute();
$result = $stmt->get_result();

if ($row = $result->fetch_assoc()) {
    // Check if user has permission (admin or own analysis)
    if ($session['role'] !== 'admin' && $row['user_id'] != $session['user_id']) {
        echo json_encode(['success' => false, 'error' => 'Permission denied']);
        exit;
    }
    
    // Format the response
    $response = [
        'success' => true,
        'data' => [
            'id' => $row['id'],
            'user_id' => $row['user_id'],
            'username' => $row['username'] ?? 'Unknown',
            'user_email' => $row['user_email'] ?? '',
            'detection_type' => 'File Scan',
            'result' => $row['scan_result'] ?? 'Unknown',
            'risk' => $row['risk_level'] ?? 'Unknown',
            'filename' => $row['original_filename'] ?? 'N/A',
            'stored_filename' => $row['stored_filename'] ?? '',
            'file_path' => $row['file_path'] ?? '',
            'file_size' => $row['file_size'] ?? 0,
            'file_type' => $row['file_type'] ?? 'Unknown',
            'md5_hash' => $row['md5_hash'] ?? '',
            'sha256_hash' => $row['sha256_hash'] ?? '',
            'scan_status' => $row['scan_status'] ?? 'Unknown',
            'analysis_date' => $row['analyzed_at'] ?: $row['uploaded_at'],
            'created_at' => $row['uploaded_at'],
            'threats_found' => $row['threats_found'] ?? 0,
            'clean_files' => $row['clean_files'] ?? 0,
            'suspicious_files' => $row['suspicious_files'] ?? 0,
            'malware_type' => $row['malware_type'] ?? 'None',
            'recommendations' => $row['recommendations'] ?? 'No recommendations available',
            'detailed_report' => $row['detailed_report'] ?? '',
            'scan_duration' => $row['scan_duration'] ?? 'N/A'
        ]
    ];
    
    // Format file size for display
    if ($response['data']['file_size'] > 0) {
        $response['data']['file_size_formatted'] = formatFileSize($response['data']['file_size']);
    } else {
        $response['data']['file_size_formatted'] = 'N/A';
    }
    
    echo json_encode($response);
} else {
    echo json_encode(['success' => false, 'error' => 'Analysis not found']);
}

$stmt->close();
$conn->close();

/**
 * Format file size helper function
 */
function formatFileSize($bytes) {
    if ($bytes >= 1073741824) {
        return number_format($bytes / 1073741824, 2) . ' GB';
    } elseif ($bytes >= 1048576) {
        return number_format($bytes / 1048576, 2) . ' MB';
    } elseif ($bytes >= 1024) {
        return number_format($bytes / 1024, 2) . ' KB';
    } else {
        return $bytes . ' B';
    }
}
?>
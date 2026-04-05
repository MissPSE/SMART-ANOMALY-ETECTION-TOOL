<?php
// get_analyses.php - Fetch analysis history
header('Content-Type: application/json');
session_start();

require_once 'config.php';

$userId = $_SESSION['user_id'] ?? 1; // Default to demo user

// Fetch recent analyses
$sql = "SELECT fu.*, ar.threats_found, ar.scan_duration, ar.malware_type 
        FROM file_uploads fu 
        LEFT JOIN analysis_results ar ON fu.id = ar.upload_id 
        WHERE fu.user_id = ? 
        ORDER BY fu.uploaded_at DESC 
        LIMIT 50";

$stmt = $conn->prepare($sql);
$stmt->bind_param("i", $userId);
$stmt->execute();
$result = $stmt->get_result();

$analyses = [];
while ($row = $result->fetch_assoc()) {
    $analyses[] = [
        'id' => $row['id'],
        'filename' => $row['original_filename'],
        'result' => $row['scan_result'] ?? 'Pending',
        'risk_level' => $row['risk_level'] ?? 'Unknown',
        'date' => date('Y-m-d', strtotime($row['uploaded_at'])),
        'size' => formatFileSize($row['file_size']),
        'threats' => $row['threats_found'] ?? 0,
        'malware_type' => $row['malware_type'] ?? 'None'
    ];
}

echo json_encode(['success' => true, 'analyses' => $analyses]);

function formatFileSize($bytes) {
    if ($bytes >= 1048576) {
        return number_format($bytes / 1048576, 2) . ' MB';
    } elseif ($bytes >= 1024) {
        return number_format($bytes / 1024, 2) . ' KB';
    } else {
        return $bytes . ' B';
    }
}
?>
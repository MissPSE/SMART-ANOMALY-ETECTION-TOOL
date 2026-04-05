<?php
// get_analysis.php - Get analysis details
require_once 'config.php';

header('Content-Type: application/json');

// Check if user is logged in
$currentUser = $sessionManager->getCurrentUser();
if (!$currentUser) {
    echo json_encode(['success' => false, 'error' => 'Not authenticated']);
    exit;
}

$id = $_GET['id'] ?? 0;

$stmt = $conn->prepare("
    SELECT a.*, u.username 
    FROM analysis_history a
    LEFT JOIN users u ON a.user_id = u.id
    WHERE a.id = ?
");
$stmt->bind_param("i", $id);
$stmt->execute();
$result = $stmt->get_result();

if ($row = $result->fetch_assoc()) {
    // Check if user has permission to view this analysis
    if ($row['user_id'] != $currentUser['id'] && $currentUser['role'] !== 'admin') {
        echo json_encode(['success' => false, 'error' => 'Unauthorized']);
        exit;
    }
    
    echo json_encode([
        'success' => true,
        'id' => $row['id'],
        'filename' => $row['filename'],
        'result' => $row['result'],
        'risk' => $row['risk'],
        'threats_found' => $row['threats_found'],
        'uploaded_at' => $row['uploaded_at'],
        'scan_details' => $row['scan_details'],
        'user' => $row['username']
    ]);
} else {
    echo json_encode(['success' => false, 'error' => 'Analysis not found']);
}

$conn->close();
?>
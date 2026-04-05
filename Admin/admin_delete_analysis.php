<?php
// admin_delete_analysis.php - Delete analysis
require_once 'config.php';
require_once 'session_manager.php';

header('Content-Type: application/json');

// Check if user is admin
$user = getCurrentUser();
if (!$user || $user['role'] !== 'admin') {
    echo json_encode(['success' => false, 'error' => 'Unauthorized']);
    exit;
}

if ($_SERVER['REQUEST_METHOD'] !== 'POST') {
    echo json_encode(['success' => false, 'error' => 'Invalid request method']);
    exit;
}

$input = json_decode(file_get_contents('php://input'), true);
$analysisId = intval($input['id'] ?? 0);

if ($analysisId <= 0) {
    echo json_encode(['success' => false, 'error' => 'Invalid analysis ID']);
    exit;
}

// Start transaction
$conn->begin_transaction();

try {
    // Delete analysis results first
    $stmt = $conn->prepare("DELETE FROM analysis_results WHERE upload_id = ?");
    $stmt->bind_param("i", $analysisId);
    $stmt->execute();
    $stmt->close();
    
    // Delete file upload
    $stmt = $conn->prepare("DELETE FROM file_uploads WHERE id = ?");
    $stmt->bind_param("i", $analysisId);
    $stmt->execute();
    
    if ($stmt->affected_rows > 0) {
        $conn->commit();
        echo json_encode(['success' => true, 'message' => 'Analysis deleted successfully']);
    } else {
        $conn->rollback();
        echo json_encode(['success' => false, 'error' => 'Analysis not found']);
    }
    
    $stmt->close();
} catch (Exception $e) {
    $conn->rollback();
    echo json_encode(['success' => false, 'error' => 'Failed to delete analysis: ' . $e->getMessage()]);
}

$conn->close();
?>
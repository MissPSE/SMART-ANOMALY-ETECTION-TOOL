<?php
// admin_get_user.php - Get single user details
require_once 'config.php';
require_once 'session_manager.php';

header('Content-Type: application/json');

// Check if user is admin
$user = getCurrentUser();
if (!$user || $user['role'] !== 'admin') {
    echo json_encode(['success' => false, 'error' => 'Unauthorized']);
    exit;
}

$userId = isset($_GET['id']) ? intval($_GET['id']) : 0;

if ($userId <= 0) {
    echo json_encode(['success' => false, 'error' => 'Invalid user ID']);
    exit;
}

$stmt = $conn->prepare("SELECT id, username, email, position, role FROM users WHERE id = ?");
$stmt->bind_param("i", $userId);
$stmt->execute();
$result = $stmt->get_result();

if ($row = $result->fetch_assoc()) {
    echo json_encode([
        'success' => true, 
        'user' => [
            'id' => $row['id'],
            'username' => $row['username'],
            'email' => $row['email'],
            'position' => $row['position'] ?? '',
            'role' => $row['role'] ?? 'user'
        ]
    ]);
} else {
    echo json_encode(['success' => false, 'error' => 'User not found']);
}

$conn->close();
?>
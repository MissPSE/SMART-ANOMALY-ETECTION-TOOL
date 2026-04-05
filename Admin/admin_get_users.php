<?php
// admin_get_users.php - Get all users
require_once 'config.php';
require_once 'session_manager.php';

header('Content-Type: application/json');

// Enable error reporting
error_reporting(E_ALL);
ini_set('display_errors', 1);

// Check if user is authenticated and is admin
$user = getCurrentUser();
if (!$user) {
    echo json_encode(['success' => false, 'error' => 'Not authenticated']);
    exit;
}

if ($user['role'] !== 'admin') {
    echo json_encode(['success' => false, 'error' => 'Unauthorized - Admin access required']);
    exit;
}

// Get all users
$query = "SELECT id, username, email, position, role, created_at FROM users ORDER BY id ASC";
$result = $conn->query($query);

if (!$result) {
    echo json_encode(['success' => false, 'error' => 'Database error: ' . $conn->error]);
    exit;
}

$users = [];
while ($row = $result->fetch_assoc()) {
    $users[] = [
        'id' => $row['id'],
        'username' => $row['username'],
        'email' => $row['email'],
        'position' => $row['position'] ?? '',
        'role' => $row['role'] ?? 'user',
        'created_at' => $row['created_at']
    ];
}

echo json_encode([
    'success' => true, 
    'users' => $users, 
    'total' => count($users)
]);

$conn->close();
?>
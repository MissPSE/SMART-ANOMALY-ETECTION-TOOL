<?php
// admin_update_user.php - Update existing user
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
$userId = intval($input['id'] ?? 0);

if ($userId <= 0) {
    echo json_encode(['success' => false, 'error' => 'Invalid user ID']);
    exit;
}

// Validate input
$errors = [];
if (empty($input['username'])) $errors[] = 'Username is required';
if (empty($input['email'])) $errors[] = 'Email is required';
if (!filter_var($input['email'], FILTER_VALIDATE_EMAIL)) $errors[] = 'Invalid email format';

if (!empty($errors)) {
    echo json_encode(['success' => false, 'errors' => $errors]);
    exit;
}

// Check if username/email exists for other users
$stmt = $conn->prepare("SELECT id FROM users WHERE (username = ? OR email = ?) AND id != ?");
$stmt->bind_param("ssi", $input['username'], $input['email'], $userId);
$stmt->execute();
$result = $stmt->get_result();

if ($result->num_rows > 0) {
    echo json_encode(['success' => false, 'error' => 'Username or email already exists']);
    exit;
}

// Build update query
if (!empty($input['password'])) {
    if (strlen($input['password']) < 6) {
        echo json_encode(['success' => false, 'error' => 'Password must be at least 6 characters']);
        exit;
    }
    $hashedPassword = password_hash($input['password'], PASSWORD_DEFAULT);
    $stmt = $conn->prepare("UPDATE users SET username = ?, email = ?, password = ?, position = ?, role = ? WHERE id = ?");
    $stmt->bind_param("sssssi", $input['username'], $input['email'], $hashedPassword, $input['position'], $input['role'], $userId);
} else {
    $stmt = $conn->prepare("UPDATE users SET username = ?, email = ?, position = ?, role = ? WHERE id = ?");
    $stmt->bind_param("ssssi", $input['username'], $input['email'], $input['position'], $input['role'], $userId);
}

if ($stmt->execute()) {
    echo json_encode(['success' => true, 'message' => 'User updated successfully']);
} else {
    echo json_encode(['success' => false, 'error' => 'Failed to update user: ' . $conn->error]);
}

$conn->close();
?>
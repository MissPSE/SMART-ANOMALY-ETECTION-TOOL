<?php
// admin_add_user.php - Add new user
require_once 'config.php';
require_once 'session_manager.php';

header('Content-Type: application/json');

// Enable error reporting
error_reporting(E_ALL);
ini_set('display_errors', 1);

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

// Validate input
$errors = [];
if (empty($input['username'])) $errors[] = 'Username is required';
if (empty($input['email'])) $errors[] = 'Email is required';
if (empty($input['password'])) $errors[] = 'Password is required';
if (!filter_var($input['email'], FILTER_VALIDATE_EMAIL)) $errors[] = 'Invalid email format';
if (strlen($input['password']) < 6) $errors[] = 'Password must be at least 6 characters';

if (!empty($errors)) {
    echo json_encode(['success' => false, 'errors' => $errors]);
    exit;
}

// Check if user exists
$stmt = $conn->prepare("SELECT id FROM users WHERE username = ? OR email = ?");
$stmt->bind_param("ss", $input['username'], $input['email']);
$stmt->execute();
$result = $stmt->get_result();

if ($result->num_rows > 0) {
    echo json_encode(['success' => false, 'error' => 'Username or email already exists']);
    exit;
}

// Hash password
$hashedPassword = password_hash($input['password'], PASSWORD_DEFAULT);

// Insert user
$stmt = $conn->prepare("INSERT INTO users (username, email, password, position, role) VALUES (?, ?, ?, ?, ?)");
$stmt->bind_param("sssss", $input['username'], $input['email'], $hashedPassword, $input['position'], $input['role']);

if ($stmt->execute()) {
    echo json_encode([
        'success' => true, 
        'message' => 'User added successfully',
        'user_id' => $conn->insert_id
    ]);
} else {
    echo json_encode(['success' => false, 'error' => 'Failed to add user: ' . $conn->error]);
}

$conn->close();
?>
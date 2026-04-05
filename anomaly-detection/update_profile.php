<?php
// update_profile.php - Update user profile
require_once 'config.php';

header('Content-Type: application/json');

// Check if user is logged in
$currentUser = $sessionManager->getCurrentUser();
if (!$currentUser) {
    echo json_encode(['success' => false, 'error' => 'Not authenticated']);
    exit;
}

$input = json_decode(file_get_contents('php://input'), true);

$username = trim($input['username'] ?? '');
$email = trim($input['email'] ?? '');
$position = trim($input['position'] ?? '');
$currentPassword = $input['currentPassword'] ?? '';
$newPassword = $input['newPassword'] ?? '';
$confirmPassword = $input['confirmPassword'] ?? '';
$avatar = $input['avatar'] ?? null;

// Validate email if changed
if ($email && $email !== $currentUser['email']) {
    if (!filter_var($email, FILTER_VALIDATE_EMAIL)) {
        echo json_encode(['success' => false, 'error' => 'Invalid email format']);
        exit;
    }
    
    // Check if email already exists
    $stmt = $conn->prepare("SELECT id FROM users WHERE email = ? AND id != ?");
    $stmt->bind_param("si", $email, $currentUser['id']);
    $stmt->execute();
    $result = $stmt->get_result();
    if ($result->num_rows > 0) {
        echo json_encode(['success' => false, 'error' => 'Email already in use']);
        exit;
    }
}

// Validate username if changed
if ($username && $username !== $currentUser['username']) {
    if (strlen($username) < 3) {
        echo json_encode(['success' => false, 'error' => 'Username must be at least 3 characters']);
        exit;
    }
    
    // Check if username already exists
    $stmt = $conn->prepare("SELECT id FROM users WHERE username = ? AND id != ?");
    $stmt->bind_param("si", $username, $currentUser['id']);
    $stmt->execute();
    $result = $stmt->get_result();
    if ($result->num_rows > 0) {
        echo json_encode(['success' => false, 'error' => 'Username already taken']);
        exit;
    }
}

// Handle password change
if ($newPassword || $confirmPassword) {
    if (!$currentPassword) {
        echo json_encode(['success' => false, 'error' => 'Current password is required']);
        exit;
    }
    
    // Verify current password
    $stmt = $conn->prepare("SELECT password FROM users WHERE id = ?");
    $stmt->bind_param("i", $currentUser['id']);
    $stmt->execute();
    $result = $stmt->get_result();
    $user = $result->fetch_assoc();
    
    if (!password_verify($currentPassword, $user['password'])) {
        echo json_encode(['success' => false, 'error' => 'Current password is incorrect']);
        exit;
    }
    
    if ($newPassword !== $confirmPassword) {
        echo json_encode(['success' => false, 'error' => 'New passwords do not match']);
        exit;
    }
    
    if (strlen($newPassword) < 6) {
        echo json_encode(['success' => false, 'error' => 'New password must be at least 6 characters']);
        exit;
    }
    
    $hashedPassword = password_hash($newPassword, PASSWORD_DEFAULT);
}

// Build update query
$updates = [];
$params = [];
$types = "";

if ($username && $username !== $currentUser['username']) {
    $updates[] = "username = ?";
    $params[] = $username;
    $types .= "s";
}

if ($email && $email !== $currentUser['email']) {
    $updates[] = "email = ?";
    $params[] = $email;
    $types .= "s";
}

if ($position && $position !== $currentUser['position']) {
    $updates[] = "position = ?";
    $params[] = $position;
    $types .= "s";
}

if (isset($hashedPassword)) {
    $updates[] = "password = ?";
    $params[] = $hashedPassword;
    $types .= "s";
}

if ($avatar !== null) {
    $updates[] = "avatar = ?";
    $params[] = $avatar;
    $types .= "s";
}

if (empty($updates)) {
    echo json_encode(['success' => false, 'error' => 'No changes to update']);
    exit;
}

// Add user ID to params
$params[] = $currentUser['id'];
$types .= "i";

// Execute update
$sql = "UPDATE users SET " . implode(", ", $updates) . " WHERE id = ?";
$stmt = $conn->prepare($sql);
$stmt->bind_param($types, ...$params);

if ($stmt->execute()) {
    echo json_encode(['success' => true, 'message' => 'Profile updated successfully']);
} else {
    echo json_encode(['success' => false, 'error' => 'Update failed']);
}

$conn->close();
?>
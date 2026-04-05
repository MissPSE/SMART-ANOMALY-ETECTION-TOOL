<?php
// login_handler.php - Process login
require_once 'config.php';

header('Content-Type: application/json');

$input = json_decode(file_get_contents('php://input'), true);
$username = trim($input['username'] ?? '');
$password = $input['password'] ?? '';

$response = ['success' => false, 'error' => 'Invalid username or password'];

if (empty($username) || empty($password)) {
    $response['error'] = 'Username and password are required';
    echo json_encode($response);
    exit;
}

// Log login attempt
$ip = $_SERVER['REMOTE_ADDR'] ?? '';
$stmt = $conn->prepare("INSERT INTO login_attempts (username, ip_address) VALUES (?, ?)");
$stmt->bind_param("ss", $username, $ip);
$stmt->execute();

// Check for too many failed attempts
$stmt = $conn->prepare("
    SELECT COUNT(*) as attempts 
    FROM login_attempts 
    WHERE username = ? AND ip_address = ? AND success = 0 AND attempt_time > NOW() - INTERVAL 15 MINUTE
");
$stmt->bind_param("ss", $username, $ip);
$stmt->execute();
$result = $stmt->get_result();
$attempts = $result->fetch_assoc()['attempts'];

if ($attempts >= 5) {
    $response['error'] = 'Too many failed attempts. Please try again later.';
    echo json_encode($response);
    exit;
}

// Get user from database
$stmt = $conn->prepare("SELECT id, username, email, password, position, role, avatar FROM users WHERE username = ? OR email = ?");
$stmt->bind_param("ss", $username, $username);
$stmt->execute();
$result = $stmt->get_result();

if ($user = $result->fetch_assoc()) {
    if (password_verify($password, $user['password'])) {
        // Update login attempt to success
        $successStmt = $conn->prepare("UPDATE login_attempts SET success = 1 WHERE username = ? AND ip_address = ? ORDER BY attempt_time DESC LIMIT 1");
        $successStmt->bind_param("ss", $username, $ip);
        $successStmt->execute();
        
        // Create session
        $token = $sessionManager->createSession($user['id']);
        
        if ($token) {
            $response = [
                'success' => true,
                'user' => [
                    'id' => $user['id'],
                    'username' => $user['username'],
                    'email' => $user['email'],
                    'position' => $user['position'],
                    'role' => $user['role'],
                    'avatar' => $user['avatar']
                ],
                'is_admin' => ($user['role'] === 'admin')
            ];
        } else {
            $response['error'] = 'Failed to create session';
        }
    }
}

echo json_encode($response);
$conn->close();
?>
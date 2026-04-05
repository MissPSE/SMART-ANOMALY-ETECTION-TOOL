<?php
// login_handler.php - Process login
require_once 'config.php';
require_once 'session_manager.php';

header('Content-Type: application/json');
header('Access-Control-Allow-Origin: *');
header('Access-Control-Allow-Methods: POST');
header('Access-Control-Allow-Headers: Content-Type');

$input = json_decode(file_get_contents('php://input'), true);
$username = trim($input['username'] ?? '');
$password = $input['password'] ?? '';

$response = ['success' => false, 'error' => 'Invalid username or password'];

if (empty($username) || empty($password)) {
    $response['error'] = 'Username and password are required';
    echo json_encode($response);
    exit;
}

// Get user from database
$stmt = $conn->prepare("SELECT id, username, password, role FROM users WHERE username = ? OR email = ?");
$stmt->bind_param("ss", $username, $username);
$stmt->execute();
$result = $stmt->get_result();

if ($user = $result->fetch_assoc()) {
    if (password_verify($password, $user['password'])) {
        // Create session
        $token = $sessionManager->createSession($user['id']);
        
        if ($token) {
            $response = [
                'success' => true,
                'user' => [
                    'id' => $user['id'],
                    'username' => $user['username'],
                    'role' => $user['role']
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
<?php
// check_auth.php - Check authentication status
require_once 'config.php';
require_once 'session_manager.php';

header('Content-Type: application/json');

$user = getCurrentUser();

if ($user) {
    echo json_encode([
        'authenticated' => true,
        'user' => [
            'id' => $user['user_id'],
            'username' => $user['username'],
            'email' => $user['email'],
            'role' => $user['role']
        ],
        'is_admin' => ($user['role'] === 'admin')
    ]);
} else {
    echo json_encode(['authenticated' => false]);
}
?>
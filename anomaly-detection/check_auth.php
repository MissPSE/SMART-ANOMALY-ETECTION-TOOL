<?php
// check_auth.php - Check if user is authenticated
require_once 'config.php';

header('Content-Type: application/json');

$currentUser = $sessionManager->getCurrentUser();

if ($currentUser) {
    echo json_encode([
        'authenticated' => true,
        'user' => [
            'id' => $currentUser['id'],
            'username' => $currentUser['username'],
            'email' => $currentUser['email'],
            'position' => $currentUser['position'],
            'role' => $currentUser['role'],
            'avatar' => $currentUser['avatar']
        ],
        'is_admin' => ($currentUser['role'] === 'admin')
    ]);
} else {
    echo json_encode(['authenticated' => false]);
}
?>
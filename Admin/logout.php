<?php
// logout.php - Handle logout
require_once 'config.php';
require_once 'session_manager.php';

header('Content-Type: application/json');

$sessionToken = $_COOKIE['session_token'] ?? $_SESSION['session_token'] ?? null;

if ($sessionToken) {
    $sessionManager->destroySession($sessionToken);
    echo json_encode(['success' => true]);
} else {
    echo json_encode(['success' => false, 'error' => 'No active session']);
}
?>
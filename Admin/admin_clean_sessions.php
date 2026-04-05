<?php
// admin/clean_sessions.php - Clean expired sessions
require_once __DIR__ . '/../admin_auth_check.php';

header('Content-Type: application/json');

$cleaned = $sessionManager->cleanExpiredSessions();

echo json_encode(['success' => true, 'cleaned' => $cleaned]);
?>
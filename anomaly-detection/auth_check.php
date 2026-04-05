<?php
// auth_check.php - General authentication check
require_once __DIR__ . '/config.php';

function requireAuth() {
    global $sessionManager;
    
    $sessionToken = $_COOKIE['session_token'] ?? $_SESSION['session_token'] ?? null;
    
    if (!$sessionToken) {
        if (isAjaxRequest()) {
            header('Content-Type: application/json');
            echo json_encode(['success' => false, 'error' => 'Not authenticated', 'redirect' => 'index.html']);
            exit;
        } else {
            header('Location: index.html');
            exit;
        }
    }
    
    $user = $sessionManager->validateSession($sessionToken);
    
    if (!$user) {
        if (isAjaxRequest()) {
            header('Content-Type: application/json');
            echo json_encode(['success' => false, 'error' => 'Session expired', 'redirect' => 'index.html']);
            exit;
        } else {
            header('Location: index.html');
            exit;
        }
    }
    
    return $user;
}

function requireAdmin() {
    $user = requireAuth();
    
    if ($user['role'] !== 'admin') {
        if (isAjaxRequest()) {
            header('Content-Type: application/json');
            echo json_encode(['success' => false, 'error' => 'Access denied. Admin only.', 'redirect' => 'index.html']);
            exit;
        } else {
            header('Location: index.html');
            exit;
        }
    }
    
    return $user;
}

function isAjaxRequest() {
    return !empty($_SERVER['HTTP_X_REQUESTED_WITH']) && 
           strtolower($_SERVER['HTTP_X_REQUESTED_WITH']) == 'xmlhttprequest';
}

function getCurrentUser() {
    global $sessionManager;
    
    $sessionToken = $_COOKIE['session_token'] ?? $_SESSION['session_token'] ?? null;
    
    if (!$sessionToken) {
        return null;
    }
    
    return $sessionManager->validateSession($sessionToken);
}
?>
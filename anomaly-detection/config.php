<?php
// config.php - Database configuration and session management
error_reporting(E_ALL);
ini_set('display_errors', 1);

// Database connection settings
define('DB_HOST', 'localhost');
define('DB_USER', 'root');
define('DB_PASS', '');
define('DB_NAME', 'anomaly_detection');

// Create connection
$conn = new mysqli(DB_HOST, DB_USER, DB_PASS, DB_NAME);

// Check connection
if ($conn->connect_error) {
    die(json_encode(['error' => 'Database connection failed: ' . $conn->connect_error]));
}

// Set charset to UTF-8
$conn->set_charset('utf8mb4');

// Start session
if (session_status() === PHP_SESSION_NONE) {
    session_start();
}

// Session Manager Class
class SessionManager {
    private $conn;
    
    public function __construct($db) {
        $this->conn = $db;
    }
    
    public function createSession($userId) {
        $token = bin2hex(random_bytes(32));
        $expires = date('Y-m-d H:i:s', strtotime('+7 days'));
        $ip = $_SERVER['REMOTE_ADDR'] ?? '';
        $userAgent = $_SERVER['HTTP_USER_AGENT'] ?? '';
        
        $stmt = $this->conn->prepare("INSERT INTO sessions (user_id, session_token, ip_address, user_agent, expires_at) VALUES (?, ?, ?, ?, ?)");
        $stmt->bind_param("issss", $userId, $token, $ip, $userAgent, $expires);
        
        if ($stmt->execute()) {
            setcookie('session_token', $token, time() + (86400 * 7), '/', '', false, true);
            $_SESSION['session_token'] = $token;
            return $token;
        }
        return false;
    }
    
    public function destroySession($token) {
        $stmt = $this->conn->prepare("DELETE FROM sessions WHERE session_token = ?");
        $stmt->bind_param("s", $token);
        $stmt->execute();
        
        setcookie('session_token', '', time() - 3600, '/');
        unset($_SESSION['session_token']);
        return true;
    }
    
    public function validateSession($token) {
        $stmt = $this->conn->prepare("
            SELECT s.*, u.id as user_id, u.username, u.email, u.position, u.role, u.avatar
            FROM sessions s 
            JOIN users u ON s.user_id = u.id 
            WHERE s.session_token = ? AND s.expires_at > NOW()
        ");
        $stmt->bind_param("s", $token);
        $stmt->execute();
        $result = $stmt->get_result();
        return $result->fetch_assoc();
    }
    
    public function getCurrentUser() {
        $token = $_COOKIE['session_token'] ?? $_SESSION['session_token'] ?? null;
        if ($token) {
            return $this->validateSession($token);
        }
        return null;
    }
}

// Initialize session manager
$sessionManager = new SessionManager($conn);

// Get current user if logged in
$currentUser = $sessionManager->getCurrentUser();
?>
<?php
// session_manager.php - Complete session management class

class SessionManager {
    private $conn;
    
    public function __construct($db) {
        $this->conn = $db;
    }
    
    public function createSession($userId) {
        $token = bin2hex(random_bytes(32));
        $expiresAt = date('Y-m-d H:i:s', time() + SESSION_LIFETIME);
        $ip = $_SERVER['REMOTE_ADDR'] ?? '';
        $userAgent = $_SERVER['HTTP_USER_AGENT'] ?? '';
        
        $stmt = $this->conn->prepare("
            INSERT INTO user_sessions (user_id, session_token, ip_address, user_agent, expires_at) 
            VALUES (?, ?, ?, ?, ?)
        ");
        $stmt->bind_param("issss", $userId, $token, $ip, $userAgent, $expiresAt);
        
        if ($stmt->execute()) {
            setcookie('session_token', $token, [
                'expires' => time() + SESSION_LIFETIME,
                'path' => '/',
                'httponly' => true,
                'samesite' => 'Strict'
            ]);
            
            $_SESSION['session_token'] = $token;
            $_SESSION['user_id'] = $userId;
            
            return $token;
        }
        return false;
    }
    
    public function validateSession($token) {
        if (empty($token)) {
            return false;
        }
        
        $stmt = $this->conn->prepare("
            SELECT s.*, u.id as user_id, u.username, u.email, u.role, u.avatar 
            FROM user_sessions s 
            JOIN users u ON s.user_id = u.id 
            WHERE s.session_token = ? AND s.expires_at > NOW()
        ");
        $stmt->bind_param("s", $token);
        $stmt->execute();
        $result = $stmt->get_result();
        
        if ($row = $result->fetch_assoc()) {
            // Update last activity
            $this->updateLastActivity($token);
            
            return [
                'user_id' => $row['user_id'],
                'username' => $row['username'],
                'email' => $row['email'],
                'role' => $row['role'],
                'avatar' => $row['avatar']
            ];
        }
        
        return false;
    }
    
    private function updateLastActivity($token) {
        $stmt = $this->conn->prepare("UPDATE user_sessions SET last_activity = NOW() WHERE session_token = ?");
        $stmt->bind_param("s", $token);
        $stmt->execute();
    }
    
    public function destroySession($token) {
        $stmt = $this->conn->prepare("DELETE FROM user_sessions WHERE session_token = ?");
        $stmt->bind_param("s", $token);
        $result = $stmt->execute();
        
        setcookie('session_token', '', [
            'expires' => time() - 3600,
            'path' => '/',
            'httponly' => true
        ]);
        
        unset($_SESSION['session_token']);
        unset($_SESSION['user_id']);
        
        return $result;
    }
    
    public function cleanExpiredSessions() {
        $stmt = $this->conn->prepare("DELETE FROM user_sessions WHERE expires_at < NOW()");
        $stmt->execute();
        return $stmt->affected_rows;
    }
}
?>
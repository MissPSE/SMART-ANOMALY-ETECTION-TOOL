<?php
// admin_auth_check.php - Include at top of all admin PHP files
require_once __DIR__ . '/config.php';

$user = requireAdmin();

// Make user data available
define('ADMIN_ID', $user['user_id']);
define('ADMIN_NAME', $user['username']);
?>
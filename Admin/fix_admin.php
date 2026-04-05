<?php
// fix_admin.php - Force create admin user
require_once 'config.php';

// Delete existing admin if any
$conn->query("DELETE FROM users WHERE username = 'admin'");

// Create new admin
$username = 'admin';
$password = password_hash('admin123', PASSWORD_DEFAULT);
$email = 'admin@localhost.com';

$sql = "INSERT INTO users (username, email, password, role) VALUES ('$username', '$email', '$password', 'admin')";

if ($conn->query($sql)) {
    echo "<h1 style='color:green'>✅ Admin user created successfully!</h1>";
    echo "<p>Username: <strong>admin</strong></p>";
    echo "<p>Password: <strong>admin123</strong></p>";
    echo "<p><a href='index.html'>Go to Login Page</a></p>";
} else {
    echo "<h1 style='color:red'>❌ Error: " . $conn->error . "</h1>";
}

$conn->close();
?>
<?php
// debug_login.php - Debug login issues
require_once 'config.php';
require_once 'session_manager.php';

echo "<!DOCTYPE html>
<html>
<head>
    <title>Login Debug Tool</title>
    <style>
        body { font-family: Arial; padding: 20px; background: #f5f5f5; }
        .container { max-width: 800px; margin: 0 auto; background: white; padding: 30px; border-radius: 10px; box-shadow: 0 2px 10px rgba(0,0,0,0.1); }
        h1 { color: #333; }
        h2 { color: #666; margin-top: 30px; }
        .success { color: green; background: #e8f5e8; padding: 10px; border-radius: 5px; }
        .error { color: red; background: #ffebee; padding: 10px; border-radius: 5px; }
        .warning { color: orange; background: #fff3cd; padding: 10px; border-radius: 5px; }
        table { width: 100%; border-collapse: collapse; margin: 10px 0; }
        th, td { padding: 10px; text-align: left; border-bottom: 1px solid #ddd; }
        th { background: #f0f0f0; }
        code { background: #f0f0f0; padding: 2px 5px; border-radius: 3px; }
        .btn { background: #667eea; color: white; padding: 10px 20px; text-decoration: none; border-radius: 5px; display: inline-block; margin: 5px; }
        .btn:hover { background: #5a67d8; }
    </style>
</head>
<body>
    <div class='container'>";

echo "<h1>🔍 Login Debug Tool</h1>";

// Test database connection
echo "<h2>1. Database Connection</h2>";
if ($conn) {
    echo "<p class='success'>✅ Database connected successfully</p>";
} else {
    echo "<p class='error'>❌ Database connection failed</p>";
    exit;
}

// Check if users table exists
echo "<h2>2. Users Table</h2>";
$result = $conn->query("SHOW TABLES LIKE 'users'");
if ($result->num_rows > 0) {
    echo "<p class='success'>✅ Users table exists</p>";
    
    // Count users
    $count = $conn->query("SELECT COUNT(*) as total FROM users");
    $total = $count->fetch_assoc()['total'];
    echo "<p>Total users in database: <strong>$total</strong></p>";
    
    // Show all users
    $users = $conn->query("SELECT id, username, email, role, created_at FROM users");
    if ($users->num_rows > 0) {
        echo "<h3>Users in database:</h3>";
        echo "<table>";
        echo "<tr><th>ID</th><th>Username</th><th>Email</th><th>Role</th><th>Created</th></tr>";
        while ($user = $users->fetch_assoc()) {
            echo "<tr>";
            echo "<td>" . $user['id'] . "</td>";
            echo "<td>" . $user['username'] . "</td>";
            echo "<td>" . $user['email'] . "</td>";
            echo "<td>" . $user['role'] . "</td>";
            echo "<td>" . $user['created_at'] . "</td>";
            echo "</tr>";
        }
        echo "</table>";
    }
} else {
    echo "<p class='error'>❌ Users table does not exist!</p>";
    echo "<p>Run this SQL in phpMyAdmin:</p>";
    echo "<code>CREATE TABLE users (
        id INT AUTO_INCREMENT PRIMARY KEY,
        username VARCHAR(50) UNIQUE NOT NULL,
        email VARCHAR(100) UNIQUE NOT NULL,
        password VARCHAR(255) NOT NULL,
        position VARCHAR(100),
        role ENUM('user', 'admin') DEFAULT 'user',
        avatar VARCHAR(255) NULL,
        created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP
    );</code>";
}

// Create admin user if not exists
echo "<h2>3. Create Admin User</h2>";

// Check if admin exists
$check = $conn->query("SELECT id FROM users WHERE username = 'admin' OR role = 'admin'");
if ($check && $check->num_rows > 0) {
    $admin = $check->fetch_assoc();
    echo "<p class='success'>✅ Admin user already exists (ID: " . $admin['id'] . ")</p>";
} else {
    echo "<p class='warning'>⚠️ No admin user found. Creating now...</p>";
    
    $username = 'admin';
    $password = 'admin123';
    $email = 'admin@localhost.com';
    $hashedPassword = password_hash($password, PASSWORD_DEFAULT);
    
    $insert = $conn->query("INSERT INTO users (username, email, password, role) VALUES ('$username', '$email', '$hashedPassword', 'admin')");
    
    if ($insert) {
        echo "<p class='success'>✅ Admin user created successfully!</p>";
    } else {
        echo "<p class='error'>❌ Failed to create admin: " . $conn->error . "</p>";
    }
}

// Test password verification
echo "<h2>4. Test Password Verification</h2>";

$testUser = $conn->query("SELECT * FROM users WHERE username = 'admin'");
if ($testUser && $testUser->num_rows > 0) {
    $user = $testUser->fetch_assoc();
    echo "<p>Testing password for user: <strong>" . $user['username'] . "</strong></p>";
    
    $testPassword = 'admin123';
    if (password_verify($testPassword, $user['password'])) {
        echo "<p class='success'>✅ Password 'admin123' is CORRECT</p>";
    } else {
        echo "<p class='error'>❌ Password 'admin123' is INCORRECT</p>";
        
        // Show hash info
        echo "<p>Stored hash: <code>" . $user['password'] . "</code></p>";
        
        // Create new hash
        $newHash = password_hash('admin123', PASSWORD_DEFAULT);
        echo "<p>New hash for 'admin123': <code>" . $newHash . "</code></p>";
        
        // Update with new hash
        $update = $conn->query("UPDATE users SET password = '$newHash' WHERE username = 'admin'");
        if ($update) {
            echo "<p class='success'>✅ Password hash updated! Try logging in now.</p>";
        }
    }
}

// Test login_handler.php directly
echo "<h2>5. Test Login Handler API</h2>";
echo "<div id='apiTest' style='background: #f0f0f0; padding: 15px; border-radius: 5px;'>";
echo "<button onclick='testLogin()' style='padding: 10px 20px; background: #667eea; color: white; border: none; border-radius: 5px; cursor: pointer;'>Test Login API</button>";
echo "<div id='apiResult' style='margin-top: 10px;'></div>";
echo "</div>";

echo "<h2>6. Quick Actions</h2>";
echo "<a href='create_admin.php' class='btn'>Run create_admin.php</a>";
echo "<a href='login_handler.php' class='btn' target='_blank'>Test login_handler.php directly</a>";
echo "<a href='index.html' class='btn'>Go to Login Page</a>";
echo "<a href='admin.html' class='btn'>Go to Admin Panel</a>";

echo "</div>";

echo "<script>
function testLogin() {
    const result = document.getElementById('apiResult');
    result.innerHTML = 'Testing...';
    
    fetch('login_handler.php', {
        method: 'POST',
        headers: {
            'Content-Type': 'application/json'
        },
        body: JSON.stringify({ username: 'admin', password: 'admin123' })
    })
    .then(response => response.json())
    .then(data => {
        result.innerHTML = '<pre style=\"background: #000; color: #0f0; padding: 10px; border-radius: 5px;\">' + 
            JSON.stringify(data, null, 2) + '</pre>';
    })
    .catch(error => {
        result.innerHTML = '<p class=\"error\">Error: ' + error.message + '</p>';
    });
}
</script>";

echo "</body></html>";

$conn->close();
?>
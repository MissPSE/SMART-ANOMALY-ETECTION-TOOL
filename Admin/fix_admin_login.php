<?php
// fix_admin_login.php - Fix admin login credentials
require_once 'config.php';

echo "<!DOCTYPE html>
<html>
<head>
    <title>Fix Admin Login</title>
    <style>
        body { font-family: Arial; padding: 20px; background: #f5f5f5; }
        .container { max-width: 600px; margin: 0 auto; background: white; padding: 30px; border-radius: 10px; box-shadow: 0 2px 10px rgba(0,0,0,0.1); }
        .success { background: #d4edda; color: #155724; padding: 15px; border-radius: 5px; margin: 10px 0; }
        .error { background: #f8d7da; color: #721c24; padding: 15px; border-radius: 5px; margin: 10px 0; }
        .info { background: #e3f2fd; color: #0c5460; padding: 15px; border-radius: 5px; margin: 10px 0; }
        code { background: #f0f0f0; padding: 2px 5px; border-radius: 3px; }
        button { background: #667eea; color: white; border: none; padding: 10px 20px; border-radius: 5px; cursor: pointer; margin-top: 10px; }
        button:hover { background: #5a67d8; }
    </style>
</head>
<body>
    <div class='container'>";

echo "<h1>🔧 Fix Admin Login</h1>";

// Check if users table exists
$tableCheck = $conn->query("SHOW TABLES LIKE 'users'");
if ($tableCheck->num_rows == 0) {
    echo "<div class='error'>❌ Users table does not exist!</div>";
    
    // Create users table
    echo "<div class='info'>Creating users table...</div>";
    $sql = "CREATE TABLE IF NOT EXISTS users (
        id INT AUTO_INCREMENT PRIMARY KEY,
        username VARCHAR(50) UNIQUE NOT NULL,
        email VARCHAR(100) UNIQUE NOT NULL,
        password VARCHAR(255) NOT NULL,
        position VARCHAR(100),
        role ENUM('user', 'admin') DEFAULT 'user',
        avatar VARCHAR(255) NULL,
        created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP
    )";
    
    if ($conn->query($sql)) {
        echo "<div class='success'>✅ Users table created</div>";
    } else {
        echo "<div class='error'>❌ Failed to create table: " . $conn->error . "</div>";
    }
}

// Check if admin exists
$checkAdmin = $conn->query("SELECT * FROM users WHERE username = 'admin' OR role = 'admin'");
$adminExists = $checkAdmin && $checkAdmin->num_rows > 0;

if ($adminExists) {
    $admin = $checkAdmin->fetch_assoc();
    echo "<div class='info'>📋 Existing admin found: " . $admin['username'] . " (ID: " . $admin['id'] . ")</div>";
    
    // Test current password
    $testPassword = 'admin123';
    if (password_verify($testPassword, $admin['password'])) {
        echo "<div class='success'>✅ Current password is correct: $testPassword</div>";
    } else {
        echo "<div class='error'>❌ Current password is incorrect or corrupted</div>";
        
        // Create new hash
        $newHash = password_hash('admin123', PASSWORD_DEFAULT);
        $update = $conn->query("UPDATE users SET password = '$newHash' WHERE id = " . $admin['id']);
        
        if ($update) {
            echo "<div class='success'>✅ Password has been reset to: admin123</div>";
        } else {
            echo "<div class='error'>❌ Failed to update password</div>";
        }
    }
} else {
    echo "<div class='info'>No admin user found. Creating one...</div>";
    
    // Create admin user
    $username = 'admin';
    $password = password_hash('admin123', PASSWORD_DEFAULT);
    $email = 'admin@smartdetection.com';
    $position = 'System Administrator';
    $role = 'admin';
    
    $insert = $conn->query("INSERT INTO users (username, email, password, position, role) 
                            VALUES ('$username', '$email', '$password', '$position', '$role')");
    
    if ($insert) {
        echo "<div class='success'>✅ Admin user created successfully!</div>";
        echo "<div class='info'>Username: admin<br>Password: admin123</div>";
    } else {
        echo "<div class='error'>❌ Failed to create admin: " . $conn->error . "</div>";
    }
}

// Show all users in database
echo "<h2>📋 All Users in Database</h2>";
$allUsers = $conn->query("SELECT id, username, email, role, created_at FROM users");
if ($allUsers && $allUsers->num_rows > 0) {
    echo "<table border='1' cellpadding='8' style='width:100%; border-collapse: collapse;'>";
    echo "<tr style='background:#f0f0f0'><th>ID</th><th>Username</th><th>Email</th><th>Role</th><th>Created</th></tr>";
    while ($user = $allUsers->fetch_assoc()) {
        echo "<tr>";
        echo "<td>" . $user['id'] . "</td>";
        echo "<td>" . $user['username'] . "</td>";
        echo "<td>" . $user['email'] . "</td>";
        echo "<td>" . $user['role'] . "</td>";
        echo "<td>" . $user['created_at'] . "</td>";
        echo "</tr>";
    }
    echo "</table>";
} else {
    echo "<div class='error'>No users found in database</div>";
}

// Test login_handler.php
echo "<h2>🧪 Test Login API</h2>";
echo "<button onclick='testLogin()'>Test Login with admin/admin123</button>";
echo "<div id='testResult' style='margin-top: 10px;'></div>";

echo "<h2>🔗 Quick Links</h2>";
echo "<ul>";
echo "<li><a href='index.html'>Go to Login Page</a></li>";
echo "<li><a href='admin.html'>Go to Admin Panel</a></li>";
echo "<li><a href='check_auth.php'>Check Auth Status</a></li>";
echo "</ul>";

echo "</div>";

echo "<script>
async function testLogin() {
    const resultDiv = document.getElementById('testResult');
    resultDiv.innerHTML = 'Testing login...';
    resultDiv.className = 'info';
    
    try {
        const response = await fetch('login_handler.php', {
            method: 'POST',
            headers: {
                'Content-Type': 'application/json'
            },
            body: JSON.stringify({ username: 'admin', password: 'admin123' })
        });
        
        const data = await response.json();
        
        if (data.success) {
            resultDiv.innerHTML = '<div class=\"success\">✅ Login successful! Redirecting...</div>';
            resultDiv.className = 'success';
            setTimeout(() => {
                window.location.href = 'admin.html';
            }, 2000);
        } else {
            resultDiv.innerHTML = '<div class=\"error\">❌ Login failed: ' + (data.error || 'Unknown error') + '</div>';
            resultDiv.className = 'error';
        }
    } catch (error) {
        resultDiv.innerHTML = '<div class=\"error\">❌ Error: ' + error.message + '</div>';
        resultDiv.className = 'error';
    }
}
</script>";

echo "</body></html>";

$conn->close();
?>
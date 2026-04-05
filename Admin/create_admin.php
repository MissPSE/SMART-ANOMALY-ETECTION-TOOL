<?php
// create_admin.php - Create admin user
require_once 'config.php';
require_once 'session_manager.php';

// Admin credentials
$username = 'admin';
$password = 'admin123';
$email = 'admin@localhost.com';
$position = 'System Administrator';
$role = 'admin';

// Hash password
$hashedPassword = password_hash($password, PASSWORD_DEFAULT);

// Check if user exists
$check = $conn->query("SELECT id FROM users WHERE username = '$username'");

if ($check && $check->num_rows > 0) {
    // Update existing user
    $conn->query("UPDATE users SET role = 'admin', password = '$hashedPassword', email = '$email', position = '$position' WHERE username = '$username'");
    $message = "✅ Existing user updated to admin.";
} else {
    // Insert new admin
    $sql = "INSERT INTO users (username, email, password, position, role) VALUES ('$username', '$email', '$hashedPassword', '$position', '$role')";
    
    if ($conn->query($sql)) {
        $message = "✅ Admin user created successfully!";
    } else {
        $message = "❌ Error: " . $conn->error;
    }
}
?>

<!DOCTYPE html>
<html>
<head>
    <title>Create Admin User</title>
    <style>
        body {
            font-family: 'Segoe UI', Tahoma, Geneva, Verdana, sans-serif;
            background: linear-gradient(135deg, #667eea 0%, #764ba2 100%);
            min-height: 100vh;
            display: flex;
            align-items: center;
            justify-content: center;
            padding: 20px;
        }
        .container {
            background: white;
            border-radius: 10px;
            box-shadow: 0 20px 60px rgba(0,0,0,0.3);
            padding: 40px;
            max-width: 500px;
            width: 100%;
        }
        h1 { color: #333; margin-bottom: 20px; }
        .success { 
            background: #d4edda;
            color: #155724;
            padding: 15px;
            border-radius: 5px;
            margin-bottom: 20px;
        }
        .info {
            background: #e3f2fd;
            padding: 20px;
            border-radius: 5px;
            margin: 20px 0;
        }
        .credentials {
            background: #f8f9fa;
            padding: 15px;
            border-radius: 5px;
            font-family: monospace;
            font-size: 16px;
        }
        .btn {
            background: linear-gradient(135deg, #667eea 0%, #764ba2 100%);
            color: white;
            border: none;
            padding: 12px 30px;
            border-radius: 5px;
            text-decoration: none;
            display: inline-block;
            margin-top: 20px;
            cursor: pointer;
        }
        .btn:hover {
            transform: translateY(-2px);
            box-shadow: 0 5px 15px rgba(102,126,234,0.4);
        }
    </style>
</head>
<body>
    <div class="container">
        <h1>🔧 Admin User Setup</h1>
        
        <div class="success">
            <?php echo $message; ?>
        </div>
        
        <div class="info">
            <h3>📋 Login Credentials:</h3>
            <div class="credentials">
                <p><strong>Username:</strong> admin</p>
                <p><strong>Password:</strong> admin123</p>
                <p><strong>Email:</strong> admin@localhost.com</p>
                <p><strong>Role:</strong> Administrator</p>
            </div>
        </div>
        
        <a href="index.html" class="btn">Go to Login Page</a>
        <a href="admin.html" class="btn" style="margin-left: 10px;">Go to Admin Panel</a>
    </div>
</body>
</html>
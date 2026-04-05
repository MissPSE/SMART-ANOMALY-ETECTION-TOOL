<?php
// test_files.php - Check if all required files exist
echo "<h1>🔍 File Structure Test</h1>";

$root = __DIR__;
echo "<h2>Root Directory: $root</h2>";

$required_files = [
    'config.php',
    'session_manager.php',
    'login_handler.php',
    'check_auth.php',
    'admin.html',
    'script.js',
    'admin-script.js',
    'admin/get_users.php',
    'admin/get_stats.php',
    'admin/add_user.php',
    'admin/update_user.php',
    'admin/delete_user.php',
    'admin/get_user.php'
];

echo "<table border='1' cellpadding='8' style='border-collapse: collapse;'>";
echo "<tr><th>File</th><th>Status</th><th>Path</th></tr>";

foreach ($required_files as $file) {
    $full_path = $root . '/' . $file;
    if (file_exists($full_path)) {
        $status = "<span style='color:green'>✅ Found</span>";
        $perms = substr(sprintf('%o', fileperms($full_path)), -4);
        $path = $full_path . " (perms: $perms)";
    } else {
        $status = "<span style='color:red'>❌ Missing</span>";
        $path = $full_path;
    }
    echo "<tr>";
    echo "<td>$file</td>";
    echo "<td>$status</td>";
    echo "<td>$path</td>";
    echo "</tr>";
}

echo "</table>";

// Test database connection
echo "<h2>Database Connection Test</h2>";
if (file_exists('config.php')) {
    require_once 'config.php';
    if ($conn) {
        echo "<p style='color:green'>✅ Database connected</p>";
        
        // Check users table
        $result = $conn->query("SELECT COUNT(*) as count FROM users");
        if ($result) {
            $count = $result->fetch_assoc()['count'];
            echo "<p>Total users in database: $count</p>";
        } else {
            echo "<p style='color:red'>❌ Users table error: " . $conn->error . "</p>";
        }
    } else {
        echo "<p style='color:red'>❌ Database connection failed</p>";
    }
}

// List all files in admin folder
echo "<h2>Files in /admin folder:</h2>";
if (is_dir($root . '/admin')) {
    $files = scandir($root . '/admin');
    echo "<ul>";
    foreach ($files as $file) {
        if ($file != '.' && $file != '..') {
            echo "<li>$file</li>";
        }
    }
    echo "</ul>";
} else {
    echo "<p style='color:red'>❌ admin folder not found!</p>";
}
?>
<?php
// check_structure.php - Check if all required files exist
echo "<!DOCTYPE html>
<html>
<head>
    <title>File Structure Check</title>
    <style>
        body { font-family: Arial; padding: 20px; background: #f5f5f5; }
        .container { max-width: 800px; margin: 0 auto; background: white; padding: 30px; border-radius: 10px; }
        h1 { color: #333; }
        .success { color: green; }
        .error { color: red; }
        .warning { color: orange; }
        table { width: 100%; border-collapse: collapse; margin: 20px 0; }
        th, td { padding: 10px; text-align: left; border-bottom: 1px solid #ddd; }
        th { background: #f0f0f0; }
        .path { font-family: monospace; background: #f0f0f0; padding: 2px 5px; border-radius: 3px; }
    </style>
</head>
<body>
    <div class='container'>";

echo "<h1>📁 File Structure Check</h1>";
echo "<p>Current directory: <code>" . __DIR__ . "</code></p>";

$required_files = [
    'config.php',
    'session_manager.php',
    'login_handler.php',
    'logout.php',
    'check_auth.php',
    'script.js',
    'admin-script.js',
    'admin.html',
    'index.html',
    'admin_get_user.php',
    'admin_get_stats.php',
    'admin_add_user.php',
    'admin_update_user.php',
    'admin_delete_user.php',
    'admin_get_user.php',
    'admin_get_analyses.php',
    'admin_delete_analysis.php'
];

echo "<h2>Required Files Check</h2>";
echo "<table>";
echo "<tr><th>File</th><th>Status</th><th>Path</th></tr>";

foreach ($required_files as $file) {
    $full_path = __DIR__ . '/' . $file;
    if (file_exists($full_path)) {
        $status = "<span class='success'>✅ Found</span>";
        $size = filesize($full_path);
        $perms = substr(sprintf('%o', fileperms($full_path)), -4);
        $path_info = "<span class='path'>$full_path</span> (size: $size bytes, perms: $perms)";
    } else {
        $status = "<span class='error'>❌ Missing</span>";
        $path_info = "<span class='path'>$full_path</span>";
    }
    echo "<tr>";
    echo "<td>$file</td>";
    echo "<td>$status</td>";
    echo "<td>$path_info</td>";
    echo "</tr>";
}

echo "</table>";

// Check admin directory
echo "<h2>Admin Directory Contents</h2>";
$admin_dir = __DIR__ . '/admin';
if (is_dir($admin_dir)) {
    $files = scandir($admin_dir);
    echo "<ul>";
    foreach ($files as $file) {
        if ($file != '.' && $file != '..') {
            $file_path = $admin_dir . '/' . $file;
            $size = filesize($file_path);
            echo "<li>$file <span style='color: #666;'>(" . number_format($size) . " bytes)</span></li>";
        }
    }
    echo "</ul>";
} else {
    echo "<p class='error'>❌ admin directory not found!</p>";
    echo "<p>Create it: <code>mkdir " . __DIR__ . "\\admin</code></p>";
}

// Test write permissions
echo "<h2>Write Permissions</h2>";
$uploads_dir = __DIR__ . '/uploads';
if (!file_exists($uploads_dir)) {
    if (mkdir($uploads_dir, 0777, true)) {
        echo "<p class='success'>✅ Uploads directory created</p>";
    } else {
        echo "<p class='error'>❌ Cannot create uploads directory</p>";
    }
} else {
    echo "<p class='success'>✅ Uploads directory exists</p>";
}

echo "<h2>Quick Actions</h2>";
echo "<ul>";
echo "<li><a href='create_admin.php'>Create Admin User</a></li>";
echo "<li><a href='index.html'>Go to Login Page</a></li>";
echo "<li><a href='admin.html'>Go to Admin Panel</a></li>";
echo "<li><a href='test_login.html'>Test Login API</a></li>";
echo "</ul>";

echo "</div></body></html>";
?>
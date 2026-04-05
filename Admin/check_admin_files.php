<?php
// check_admin_files.php - Check if all admin files exist
echo "<!DOCTYPE html>
<html>
<head>
    <title>Admin Files Check</title>
    <style>
        body { font-family: Arial; padding: 20px; background: #f5f5f5; }
        .container { max-width: 800px; margin: 0 auto; background: white; padding: 30px; border-radius: 10px; }
        h1 { color: #333; }
        .success { color: green; font-weight: bold; }
        .error { color: red; font-weight: bold; }
        table { width: 100%; border-collapse: collapse; margin: 20px 0; }
        th, td { padding: 10px; text-align: left; border-bottom: 1px solid #ddd; }
        th { background: #f0f0f0; }
        .path { font-family: monospace; background: #f0f0f0; padding: 2px 5px; border-radius: 3px; }
    </style>
</head>
<body>
    <div class='container'>";

echo "<h1>🔍 Admin Files Check</h1>";
echo "<p>Current directory: <code>" . __DIR__ . "</code></p>";

$admin_files = [
    'admin_get_user.php',
    'admin_get_stats.php',
    'admin_get_user.php',
    'admin_add_user.php',
    'admin_update_user.php',
    'admin_delete_user.php',
    'admin_get_analyses.php',
    'admin_delete_analysis.php'
];

echo "<h2>Required Admin Files</h2>";
echo "<table>";
echo "<tr><th>File</th><th>Status</th><th>Size</th><th>Last Modified</th></tr>";

foreach ($admin_files as $file) {
    $full_path = __DIR__ . '/' . $file;
    if (file_exists($full_path)) {
        $size = filesize($full_path);
        $modified = date("Y-m-d H:i:s", filemtime($full_path));
        echo "<tr>";
        echo "<td>$file</td>";
        echo "<td><span class='success'>✅ FOUND</span></td>";
        echo "<td>" . number_format($size) . " bytes</td>";
        echo "<td>$modified</td>";
        echo "</tr>";
    } else {
        echo "<tr>";
        echo "<td>$file</td>";
        echo "<td><span class='error'>❌ MISSING</span></td>";
        echo "<td>-</td>";
        echo "<td>-</td>";
        echo "</tr>";
    }
}

echo "</table>";

echo "<h2>Quick Actions</h2>";
echo "<ul>";
echo "<li><a href='admin.html' target='_blank'>Open Admin Panel</a></li>";
echo "<li><a href='check_auth.php' target='_blank'>Check Auth Status</a></li>";
echo "<li><a href='create_admin.php' target='_blank'>Create Admin User</a></li>";
echo "</ul>";

echo "<h2>Debug Info</h2>";
echo "<p>Your script.js is looking for: <code>admin_add_user.php</code></p>";
echo "<p>This file should be at: <code>" . __DIR__ . "\\admin_add_user.php</code></p>";

echo "</div></body></html>";
?>
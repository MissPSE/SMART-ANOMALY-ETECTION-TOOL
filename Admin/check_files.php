<?php
// check_files.php - Check if all admin files exist
echo "<h1>Admin Files Check</h1>";

$files = [
    'admin_get_users.php',
    'admin_get_stats.php',
    'admin_get_user.php',
    'admin_add_user.php',
    'admin_update_user.php',
    'admin_delete_user.php',
    'admin_get_analyses.php',
    'admin_delete_analysis.php'
];

echo "<table border='1' cellpadding='10'>";
echo "<tr><th>File</th><th>Status</th><th>Size</th></tr>";

foreach ($files as $file) {
    if (file_exists($file)) {
        $size = filesize($file);
        echo "<tr style='color:green'>";
        echo "<td>$file</td>";
        echo "<td>✅ EXISTS</td>";
        echo "<td>" . number_format($size) . " bytes</td>";
        echo "</tr>";
    } else {
        echo "<tr style='color:red'>";
        echo "<td>$file</td>";
        echo "<td>❌ MISSING</td>";
        echo "<td>-</td>";
        echo "</tr>";
    }
}

echo "</table>";

echo "<h2>Next Steps:</h2>";
echo "<ol>";
echo "<li>Make sure all files show ✅ EXISTS</li>";
echo "<li>Run: <a href='fix_admin_login.php'>fix_admin_login.php</a> to setup admin user</li>";
echo "<li>Login at: <a href='indextest.html'>indextest.html</a></li>";
echo "</ol>";
?>
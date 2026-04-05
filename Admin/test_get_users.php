<?php
// test_get_users.php - Direct test of get_users.php
require_once 'config.php';
require_once 'session_manager.php';

// First, let's check if we can get users directly from database
echo "<h1>Direct Database Query Test</h1>";

$query = "SELECT id, username, email, role FROM users";
$result = $conn->query($query);

if ($result) {
    echo "<h2 style='color:green'>✅ Database query successful</h2>";
    echo "<table border='1' cellpadding='5'>";
    echo "<tr><th>ID</th><th>Username</th><th>Email</th><th>Role</th></tr>";
    while ($row = $result->fetch_assoc()) {
        echo "<tr>";
        echo "<td>" . $row['id'] . "</td>";
        echo "<td>" . $row['username'] . "</td>";
        echo "<td>" . $row['email'] . "</td>";
        echo "<td>" . $row['role'] . "</td>";
        echo "</tr>";
    }
    echo "</table>";
} else {
    echo "<h2 style='color:red'>❌ Database query failed: " . $conn->error . "</h2>";
}

echo "<h1>Testing admin/get_users.php via AJAX</h1>";
echo "<div id='result' style='background:#f0f0f0; padding:10px;'></div>";

echo "<script>
fetch('admin/get_users.php', {
    headers: {
        'X-Requested-With': 'XMLHttpRequest'
    },
    credentials: 'same-origin'
})
.then(response => response.json())
.then(data => {
    document.getElementById('result').innerHTML = 
        '<pre>' + JSON.stringify(data, null, 2) + '</pre>';
})
.catch(error => {
    document.getElementById('result').innerHTML = 'Error: ' + error.message;
});
</script>";

$conn->close();
?>
<?php
// login.php - Handles login requests from AJAX
header('Content-Type: application/json'); // Tell the browser we are sending JSON data
include 'config.php'; // Include the database connection

// Get the raw POST data sent by JavaScript
$input = json_decode(file_get_contents('php://input'), true);

$username = $input['username'] ?? ''; // Null coalescing to avoid undefined index notices
$password = $input['password'] ?? '';

$response = ['success' => false, 'error' => 'Invalid username or password.']; // Default response

if ($username && $password) {
    // Use a prepared statement to prevent SQL injection [citation:7]
    $stmt = $conn->prepare("SELECT id, username, password_hash FROM users WHERE username = ?");
    $stmt->bind_param("s", $username);
    $stmt->execute();
    $result = $stmt->get_result();

    if ($user = $result->fetch_assoc()) {
        // In a real app, you'd verify a hashed password here.
        // For this example, we're just checking if the user exists.
        // NEVER store or compare plain text passwords.
        if ($password == 'your-password-check') { // Replace with password_verify()
            $response = ['success' => true, 'user' => ['username' => $user['username']]];
        }
    }
    $stmt->close();
}

echo json_encode($response); // Send the response back to your JavaScript
$conn->close();
?>
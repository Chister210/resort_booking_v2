<?php
// Simple login test - check if form is submitting correctly
require_once 'config.php';

echo "<h1>Login Form Test</h1>";

// Check if this is a POST request
if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    echo "<h2>POST Request Detected</h2>";
    echo "<p>POST data received:</p>";
    echo "<pre>";
    print_r($_POST);
    echo "</pre>";

    // Test sanitize function
    if (isset($_POST['email'])) {
        $email = sanitize($_POST['email']);
        echo "<p>Sanitized email: '$email'</p>";
    }

    // Test database query
    if (isset($_POST['email'])) {
        $query = "SELECT COUNT(*) as count FROM users WHERE email = ?";
        $stmt = mysqli_prepare($conn, $query);
        mysqli_stmt_bind_param($stmt, "s", $email);
        mysqli_stmt_execute($stmt);
        $result = mysqli_stmt_get_result($stmt);
        $row = mysqli_fetch_assoc($result);
        echo "<p>Users with this email: " . $row['count'] . "</p>";
    }

} else {
    echo "<h2>No POST Request</h2>";
    echo "<p>This page was accessed directly (GET request)</p>";
}

// Show a simple login form
echo "<h2>Test Login Form</h2>";
echo "<form method='POST' action=''>";
echo "<label>Email: <input type='email' name='email' required></label><br>";
echo "<label>Password: <input type='password' name='password' required></label><br>";
echo "<input type='submit' value='Test Login'>";
echo "</form>";

echo "<hr>";
echo "<p><a href='login.php'>Back to Real Login</a></p>";
echo "<p><a href='debug_login.php'>Full Debug</a></p>";
?>
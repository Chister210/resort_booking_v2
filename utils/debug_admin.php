<?php
// Debug script to check admin login
require_once 'config.php';

echo "<h1>Admin Login Debug</h1>";

// Check if admin user exists
$query = "SELECT id, name, email, password FROM users WHERE email = 'admin@resort.com'";
$result = mysqli_query($conn, $query);

if ($result && mysqli_num_rows($result) > 0) {
    $user = mysqli_fetch_assoc($result);
    echo "<h2>Admin user found:</h2>";
    echo "<p>ID: " . $user['id'] . "</p>";
    echo "<p>Name: " . $user['name'] . "</p>";
    echo "<p>Email: " . $user['email'] . "</p>";
    echo "<p>Password hash: " . $user['password'] . "</p>";

    // Test password verification
    $test_password = 'admin123';
    if (password_verify($test_password, $user['password'])) {
        echo "<p style='color: green;'>✓ Password 'admin123' is correct!</p>";
    } else {
        echo "<p style='color: red;'>✗ Password 'admin123' is incorrect!</p>";
    }
} else {
    echo "<p style='color: red;'>Admin user not found in database!</p>";
    echo "<p>Please run the create_admin.sql file first.</p>";
}

// Show all users in database
echo "<h2>All users in database:</h2>";
$query = "SELECT id, name, email FROM users";
$result = mysqli_query($conn, $query);

if ($result && mysqli_num_rows($result) > 0) {
    echo "<ul>";
    while ($user = mysqli_fetch_assoc($result)) {
        echo "<li>" . $user['name'] . " (" . $user['email'] . ")</li>";
    }
    echo "</ul>";
} else {
    echo "<p>No users found in database.</p>";
}
?>
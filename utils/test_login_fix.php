<?php
// Quick login test
require_once 'config.php';

echo "<h1>Quick Login Test</h1>";

// Test with michael@gmail.com
$test_email = 'michael@gmail.com';
$test_password = 'password123'; // Assuming this is the password

$query = "SELECT * FROM users WHERE email = ?";
$stmt = mysqli_prepare($conn, $query);
mysqli_stmt_bind_param($stmt, "s", $test_email);
mysqli_stmt_execute($stmt);
$result = mysqli_stmt_get_result($stmt);
$user = mysqli_fetch_assoc($result);

if ($user) {
    echo "<p>User found: " . htmlspecialchars($user['email']) . "</p>";
    echo "<p>Role: " . $user['role'] . "</p>";

    if (password_verify($test_password, $user['password'])) {
        echo "<p style='color: green;'>✓ Password verification successful!</p>";

        // Simulate login
        $_SESSION['user_id'] = $user['id'];
        $_SESSION['user_name'] = $user['name'];
        $_SESSION['user_email'] = $user['email'];
        $_SESSION['user_role'] = $user['role'];

        echo "<p style='color: green;'>✓ Session variables set successfully!</p>";
        echo "<p>Session user_id: " . $_SESSION['user_id'] . "</p>";
        echo "<p>Session user_name: " . $_SESSION['user_name'] . "</p>";

        // Test redirect
        echo "<p><a href='dashboard.php'>Click here to test redirect to dashboard</a></p>";

    } else {
        echo "<p style='color: red;'>✗ Password verification failed</p>";
    }
} else {
    echo "<p style='color: red;'>✗ User not found</p>";
}

echo "<hr>";
echo "<p><a href='login.php'>Back to Login</a></p>";
?>
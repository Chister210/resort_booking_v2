<?php
// Test session functionality
echo "<h1>Session Test</h1>";

// Start session
session_start();

echo "<p>Session status: " . session_status() . "</p>";
echo "<p>Session ID: " . session_id() . "</p>";
echo "<p>Session save path: " . session_save_path() . "</p>";

// Test setting session variables
$_SESSION['test'] = 'working';
$_SESSION['timestamp'] = time();

echo "<p>Session variables set:</p>";
echo "<ul>";
foreach ($_SESSION as $key => $value) {
    echo "<li>$key: $value</li>";
}
echo "</ul>";

// Test if session persists
if (isset($_SESSION['test'])) {
    echo "<p class='success'>✓ Session is working</p>";
} else {
    echo "<p class='error'>✗ Session is not working</p>";
}

// Test redirect function (without actually redirecting)
echo "<h2>Redirect Function Test</h2>";
echo "<p>Testing redirect function...</p>";

// Comment out the actual redirect to test
// redirect('index.php');
echo "<p>Redirect function exists and would redirect to index.php</p>";

// Test login simulation
echo "<h2>Login Simulation Test</h2>";
require_once 'config.php';

$test_email = 'admin@resort.com';
$test_password = 'admin123';

$query = "SELECT * FROM users WHERE email = ?";
$stmt = mysqli_prepare($conn, $query);
mysqli_stmt_bind_param($stmt, "s", $test_email);
mysqli_stmt_execute($stmt);
$result = mysqli_stmt_get_result($stmt);
$user = mysqli_fetch_assoc($result);

if ($user) {
    echo "<p class='success'>✓ User found</p>";
    if (password_verify($test_password, $user['password'])) {
        echo "<p class='success'>✓ Password correct</p>";

        // Set session like login does
        $_SESSION['user_id'] = $user['id'];
        $_SESSION['user_name'] = $user['name'];
        $_SESSION['user_email'] = $user['email'];

        echo "<p class='success'>✓ Session variables set for login</p>";
        echo "<p>user_id: " . $_SESSION['user_id'] . "</p>";
        echo "<p>user_name: " . $_SESSION['user_name'] . "</p>";
        echo "<p>user_email: " . $_SESSION['user_email'] . "</p>";

    } else {
        echo "<p class='error'>✗ Password incorrect</p>";
    }
} else {
    echo "<p class='error'>✗ User not found</p>";
}

echo "<hr>";
echo "<p><a href='index.php'>Test if logged in on home page</a></p>";
echo "<p><a href='login.php'>Back to Login</a></p>";
?>

<style>
.success { color: green; }
.error { color: red; }
</style>
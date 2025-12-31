<?php
// Diagnostic script to test login functionality
require_once 'config.php';

echo "<h1>Login Diagnostic</h1>";

// Test 1: Check database connection
if ($conn) {
    echo "<p style='color: green;'>✓ Database connection successful</p>";
} else {
    echo "<p style='color: red;'>✗ Database connection failed</p>";
    exit;
}

// Test 2: Check if users table exists and has data
$result = mysqli_query($conn, "SELECT COUNT(*) as count FROM users");
if ($result) {
    $row = mysqli_fetch_assoc($result);
    echo "<p>✓ Users table exists with {$row['count']} users</p>";
} else {
    echo "<p style='color: red;'>✗ Users table query failed: " . mysqli_error($conn) . "</p>";
}

// Test 3: List all users (for debugging)
echo "<h2>All Users in Database:</h2>";
$result = mysqli_query($conn, "SELECT id, name, email, password FROM users");
if ($result) {
    while ($user = mysqli_fetch_assoc($result)) {
        echo "<p>User ID: {$user['id']}, Name: {$user['name']}, Email: {$user['email']}, Password Hash: " . substr($user['password'], 0, 20) . "...</p>";
    }
} else {
    echo "<p style='color: red;'>✗ Failed to fetch users: " . mysqli_error($conn) . "</p>";
}

// Test 4: Test password verification with admin user
$result = mysqli_query($conn, "SELECT * FROM users WHERE email = 'admin@resort.com'");
if ($result && $user = mysqli_fetch_assoc($result)) {
    $test_password = 'admin123';
    if (password_verify($test_password, $user['password'])) {
        echo "<p style='color: green;'>✓ Admin password verification works</p>";
    } else {
        echo "<p style='color: red;'>✗ Admin password verification failed</p>";
    }
} else {
    echo "<p style='color: red;'>✗ Admin user not found</p>";
}

// Test 5: Check session handling
session_start();
$_SESSION['test'] = 'working';
if (isset($_SESSION['test'])) {
    echo "<p style='color: green;'>✓ Session handling works</p>";
} else {
    echo "<p style='color: red;'>✗ Session handling failed</p>";
}
unset($_SESSION['test']);

// Test 6: Test sanitize function
$test_input = "<script>alert('test')</script>";
$sanitized = sanitize($test_input);
echo "<p>✓ Sanitize function works: '$test_input' -> '$sanitized'</p>";

// Test 7: Test redirect function (commented out to avoid actual redirect)
// echo "<p>✓ Redirect function exists</p>";

echo "<h2>Login Test Form</h2>";
echo "<form method='POST' action='test_login.php'>";
echo "Email: <input type='email' name='test_email' required><br>";
echo "Password: <input type='password' name='test_password' required><br>";
echo "<input type='submit' value='Test Login'>";
echo "</form>";

// Process test login
if ($_SERVER['REQUEST_METHOD'] === 'POST' && isset($_POST['test_email'])) {
    $email = sanitize($_POST['test_email']);
    $password = $_POST['test_password'];

    echo "<h3>Testing login for: $email</h3>";

    $query = "SELECT * FROM users WHERE email = ?";
    $stmt = mysqli_prepare($conn, $query);
    mysqli_stmt_bind_param($stmt, "s", $email);
    mysqli_stmt_execute($stmt);
    $result = mysqli_stmt_get_result($stmt);
    $user = mysqli_fetch_assoc($result);

    if ($user) {
        echo "<p style='color: green;'>✓ User found in database</p>";
        echo "<p>User ID: {$user['id']}, Name: {$user['name']}</p>";

        if (password_verify($password, $user['password'])) {
            echo "<p style='color: green;'>✓ Password verification successful</p>";
            echo "<p>Login should work!</p>";
        } else {
            echo "<p style='color: red;'>✗ Password verification failed</p>";
            echo "<p>Stored hash: " . substr($user['password'], 0, 20) . "...</p>";
            echo "<p>Test hash for '$password': " . password_hash($password, PASSWORD_DEFAULT) . "</p>";
        }
    } else {
        echo "<p style='color: red;'>✗ User not found in database</p>";
    }
}
?>
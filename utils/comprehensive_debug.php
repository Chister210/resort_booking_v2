<?php
// Comprehensive debug script
require_once 'config.php';

echo "<h1>Comprehensive Login Debug</h1>";
echo "<style>body { font-family: Arial, sans-serif; margin: 20px; } .success { color: green; } .error { color: red; }</style>";

// Test database connection
echo "<h2>Database Connection:</h2>";
if ($conn) {
    echo "<p class='success'>✓ Database connected successfully</p>";
} else {
    echo "<p class='error'>✗ Database connection failed: " . mysqli_connect_error() . "</p>";
    exit;
}

// Check current database
$current_db = mysqli_query($conn, "SELECT DATABASE() as db");
if ($current_db) {
    $db_result = mysqli_fetch_assoc($current_db);
    echo "<p>Current database: <strong>" . $db_result['db'] . "</strong></p>";
}

// Check if users table exists
$table_check = mysqli_query($conn, "SHOW TABLES LIKE 'users'");
if (mysqli_num_rows($table_check) > 0) {
    echo "<p class='success'>✓ Users table exists</p>";
} else {
    echo "<p class='error'>✗ Users table does not exist</p>";
}

// Check admin user
echo "<h2>Admin User Check:</h2>";
$query = "SELECT id, name, email, password FROM users WHERE email = 'admin@resort.com'";
$result = mysqli_query($conn, $query);

if ($result && mysqli_num_rows($result) > 0) {
    $user = mysqli_fetch_assoc($result);
    echo "<p class='success'>✓ Admin user found:</p>";
    echo "<ul>";
    echo "<li>ID: " . $user['id'] . "</li>";
    echo "<li>Name: " . $user['name'] . "</li>";
    echo "<li>Email: " . $user['email'] . "</li>";
    echo "<li>Password hash: " . substr($user['password'], 0, 20) . "...</li>";
    echo "</ul>";

    // Test password verification
    $test_password = 'admin123';
    if (password_verify($test_password, $user['password'])) {
        echo "<p class='success'>✓ Password 'admin123' verification: PASSED</p>";
    } else {
        echo "<p class='error'>✗ Password 'admin123' verification: FAILED</p>";
        echo "<p>Stored hash: " . $user['password'] . "</p>";
        echo "<p>Test hash: " . password_hash($test_password, PASSWORD_DEFAULT) . "</p>";
    }
} else {
    echo "<p class='error'>✗ Admin user not found in database!</p>";
}

// Show all users
echo "<h2>All Users in Database:</h2>";
$query = "SELECT id, name, email FROM users ORDER BY id";
$result = mysqli_query($conn, $query);

if ($result && mysqli_num_rows($result) > 0) {
    echo "<table border='1' cellpadding='5' cellspacing='0'>";
    echo "<tr><th>ID</th><th>Name</th><th>Email</th></tr>";
    while ($user = mysqli_fetch_assoc($result)) {
        echo "<tr>";
        echo "<td>" . $user['id'] . "</td>";
        echo "<td>" . $user['name'] . "</td>";
        echo "<td>" . $user['email'] . "</td>";
        echo "</tr>";
    }
    echo "</table>";
} else {
    echo "<p class='error'>No users found in database.</p>";
}

// Test login simulation
echo "<h2>Login Simulation:</h2>";
$test_email = 'admin@resort.com';
$test_password = 'admin123';

$query = "SELECT * FROM users WHERE email = ?";
$stmt = mysqli_prepare($conn, $query);
mysqli_stmt_bind_param($stmt, "s", $test_email);
mysqli_stmt_execute($stmt);
$result = mysqli_stmt_get_result($stmt);
$user = mysqli_fetch_assoc($result);

if ($user) {
    echo "<p>✓ User found with email: $test_email</p>";
    if (password_verify($test_password, $user['password'])) {
        echo "<p class='success'>✓ Password verification successful - LOGIN SHOULD WORK!</p>";
    } else {
        echo "<p class='error'>✗ Password verification failed</p>";
    }
} else {
    echo "<p class='error'>✗ User not found with email: $test_email</p>";
}

echo "<h2>Config Check:</h2>";
echo "<p>DB_HOST: " . DB_HOST . "</p>";
echo "<p>DB_NAME: " . DB_NAME . "</p>";
echo "<p>DB_USER: " . DB_USER . "</p>";
?>
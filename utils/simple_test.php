<?php
// Simple login test script
echo "<h1>Simple Login Test</h1>";
echo "<style>body { font-family: Arial, sans-serif; margin: 20px; } .success { color: green; } .error { color: red; }</style>";

// Test 1: Database connection
echo "<h2>Test 1: Database Connection</h2>";
$conn = mysqli_connect('localhost', 'root', '', 'resort_booking_v2');
if ($conn) {
    echo "<p class='success'>✓ Database connection successful</p>";
} else {
    echo "<p class='error'>✗ Database connection failed: " . mysqli_connect_error() . "</p>";
    exit;
}

// Test 2: Check current database
echo "<h2>Test 2: Current Database</h2>";
$result = mysqli_query($conn, "SELECT DATABASE() as db");
if ($result) {
    $row = mysqli_fetch_assoc($result);
    echo "<p>Current database: <strong>" . $row['db'] . "</strong></p>";
} else {
    echo "<p class='error'>✗ Could not get current database</p>";
}

// Test 3: Check if users table exists
echo "<h2>Test 3: Users Table</h2>";
$result = mysqli_query($conn, "SHOW TABLES LIKE 'users'");
if (mysqli_num_rows($result) > 0) {
    echo "<p class='success'>✓ Users table exists</p>";
} else {
    echo "<p class='error'>✗ Users table does not exist</p>";
}

// Test 4: Check admin user
echo "<h2>Test 4: Admin User Check</h2>";
$result = mysqli_query($conn, "SELECT id, name, email, password FROM users WHERE email = 'admin@resort.com'");
if ($result && mysqli_num_rows($result) > 0) {
    $user = mysqli_fetch_assoc($result);
    echo "<p class='success'>✓ Admin user found:</p>";
    echo "<ul>";
    echo "<li>ID: " . $user['id'] . "</li>";
    echo "<li>Name: " . $user['name'] . "</li>";
    echo "<li>Email: " . $user['email'] . "</li>";
    echo "<li>Password hash: " . $user['password'] . "</li>";
    echo "</ul>";

    // Test password
    $test_password = 'admin123';
    if (password_verify($test_password, $user['password'])) {
        echo "<p class='success'>✓ Password verification: PASSED</p>";
    } else {
        echo "<p class='error'>✗ Password verification: FAILED</p>";
        echo "<p>Expected hash for 'admin123': " . password_hash('admin123', PASSWORD_DEFAULT) . "</p>";
    }
} else {
    echo "<p class='error'>✗ Admin user not found</p>";
    echo "<p>Please create the admin user first.</p>";
}

// Test 5: Show all users
echo "<h2>Test 5: All Users</h2>";
$result = mysqli_query($conn, "SELECT id, name, email FROM users");
if ($result && mysqli_num_rows($result) > 0) {
    echo "<table border='1' cellpadding='5'>";
    echo "<tr><th>ID</th><th>Name</th><th>Email</th></tr>";
    while ($user = mysqli_fetch_assoc($result)) {
        echo "<tr><td>" . $user['id'] . "</td><td>" . $user['name'] . "</td><td>" . $user['email'] . "</td></tr>";
    }
    echo "</table>";
} else {
    echo "<p class='error'>No users found in database</p>";
}

// Test 6: Manual login simulation
echo "<h2>Test 6: Manual Login Simulation</h2>";
$email = 'admin@resort.com';
$password = 'admin123';

$stmt = mysqli_prepare($conn, "SELECT * FROM users WHERE email = ?");
mysqli_stmt_bind_param($stmt, "s", $email);
mysqli_stmt_execute($stmt);
$result = mysqli_stmt_get_result($stmt);
$user = mysqli_fetch_assoc($result);

if ($user) {
    echo "<p class='success'>✓ User found with email: $email</p>";
    if (password_verify($password, $user['password'])) {
        echo "<p class='success'>✓ Password correct - LOGIN SHOULD WORK!</p>";
        echo "<p>User data: " . json_encode($user) . "</p>";
    } else {
        echo "<p class='error'>✗ Password incorrect</p>";
    }
} else {
    echo "<p class='error'>✗ User not found with email: $email</p>";
}

mysqli_close($conn);
?>
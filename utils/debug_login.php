<?php
// Debug login step by step
require_once 'config.php';

echo "<h1>Login Debug - Step by Step</h1>";
echo "<style>body { font-family: Arial, sans-serif; margin: 20px; } .success { color: green; } .error { color: red; } .info { color: blue; }</style>";

// Step 1: Check database connection
echo "<h2>Step 1: Database Connection</h2>";
if ($conn) {
    echo "<p class='success'>✓ Database connected successfully</p>";
} else {
    echo "<p class='error'>✗ Database connection failed: " . mysqli_connect_error() . "</p>";
    exit;
}

// Step 2: Check if users table exists
echo "<h2>Step 2: Users Table Check</h2>";
$result = mysqli_query($conn, "SHOW TABLES LIKE 'users'");
if (mysqli_num_rows($result) > 0) {
    echo "<p class='success'>✓ Users table exists</p>";
} else {
    echo "<p class='error'>✗ Users table does not exist</p>";
    exit;
}

// Step 3: Check user count
echo "<h2>Step 3: User Count</h2>";
$result = mysqli_query($conn, "SELECT COUNT(*) as count FROM users");
$row = mysqli_fetch_assoc($result);
echo "<p class='info'>Total users in database: " . $row['count'] . "</p>";

// Step 4: List all users
echo "<h2>Step 4: All Users</h2>";
$result = mysqli_query($conn, "SELECT id, name, email, password FROM users ORDER BY id");
if (mysqli_num_rows($result) > 0) {
    echo "<table border='1' cellpadding='5'>";
    echo "<tr><th>ID</th><th>Name</th><th>Email</th><th>Password Hash</th></tr>";
    while ($user = mysqli_fetch_assoc($result)) {
        echo "<tr>";
        echo "<td>" . $user['id'] . "</td>";
        echo "<td>" . htmlspecialchars($user['name']) . "</td>";
        echo "<td>" . htmlspecialchars($user['email']) . "</td>";
        echo "<td>" . substr($user['password'], 0, 20) . "...</td>";
        echo "</tr>";
    }
    echo "</table>";
} else {
    echo "<p class='error'>✗ No users found in database</p>";
}

// Step 5: Test admin login
echo "<h2>Step 5: Test Admin Login</h2>";
$admin_email = 'admin@resort.com';
$admin_password = 'admin123';

$query = "SELECT * FROM users WHERE email = ?";
$stmt = mysqli_prepare($conn, $query);
mysqli_stmt_bind_param($stmt, "s", $admin_email);
mysqli_stmt_execute($stmt);
$result = mysqli_stmt_get_result($stmt);
$user = mysqli_fetch_assoc($result);

if ($user) {
    echo "<p class='success'>✓ Admin user found</p>";
    echo "<p class='info'>User data: " . json_encode($user) . "</p>";

    if (password_verify($admin_password, $user['password'])) {
        echo "<p class='success'>✓ Admin password verification successful</p>";

        // Test session
        session_start();
        $_SESSION['user_id'] = $user['id'];
        $_SESSION['user_name'] = $user['name'];
        $_SESSION['user_email'] = $user['email'];

        echo "<p class='success'>✓ Session variables set</p>";
        echo "<p class='info'>Session user_id: " . $_SESSION['user_id'] . "</p>";
        echo "<p class='info'>Session user_email: " . $_SESSION['user_email'] . "</p>";

    } else {
        echo "<p class='error'>✗ Admin password verification failed</p>";
        echo "<p class='info'>Stored hash: " . $user['password'] . "</p>";
        echo "<p class='info'>Test password: " . $admin_password . "</p>";
        echo "<p class='info'>Generated hash for test password: " . password_hash($admin_password, PASSWORD_DEFAULT) . "</p>";
    }
} else {
    echo "<p class='error'>✗ Admin user not found</p>";
}

// Step 6: Test form submission simulation
echo "<h2>Step 6: Test Login Form Simulation</h2>";
if ($_SERVER['REQUEST_METHOD'] === 'POST' && isset($_POST['test_email'])) {
    $test_email = sanitize($_POST['test_email']);
    $test_password = $_POST['test_password'];

    echo "<p class='info'>Testing login for: $test_email</p>";

    $query = "SELECT * FROM users WHERE email = ?";
    $stmt = mysqli_prepare($conn, $query);
    mysqli_stmt_bind_param($stmt, "s", $test_email);
    mysqli_stmt_execute($stmt);
    $result = mysqli_stmt_get_result($stmt);
    $user = mysqli_fetch_assoc($result);

    if ($user) {
        echo "<p class='success'>✓ User found</p>";
        if (password_verify($test_password, $user['password'])) {
            echo "<p class='success'>✓ Password correct - login should work!</p>";
        } else {
            echo "<p class='error'>✗ Password incorrect</p>";
        }
    } else {
        echo "<p class='error'>✗ User not found</p>";
    }
}

// Test form
echo "<h2>Test Login Form</h2>";
echo "<form method='POST'>";
echo "Email: <input type='email' name='test_email' required><br>";
echo "Password: <input type='password' name='test_password' required><br>";
echo "<input type='submit' value='Test Login'>";
echo "</form>";

echo "<hr>";
echo "<p><a href='login.php'>Back to Login</a></p>";
echo "<p><a href='register.php'>Register New User</a></p>";
?>
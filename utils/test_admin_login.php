<?php
// Test admin login functionality
require_once 'config.php';

// Test 1: Check if admin user exists in database
$query = "SELECT * FROM users WHERE email = 'admin@resort.com'";
$result = mysqli_query($conn, $query);
$admin_user = mysqli_fetch_assoc($result);

if ($admin_user) {
    echo "✓ Admin user exists in database<br>";
    echo "Admin name: " . $admin_user['name'] . "<br>";
    echo "Admin email: " . $admin_user['email'] . "<br>";
} else {
    echo "✗ Admin user not found in database<br>";
}

// Test 2: Test password verification
$test_password = 'admin123';
if (password_verify($test_password, $admin_user['password'])) {
    echo "✓ Password verification works<br>";
} else {
    echo "✗ Password verification failed<br>";
}

// Test 3: Simulate login session
$_SESSION['user_id'] = $admin_user['id'];
$_SESSION['user_name'] = $admin_user['name'];
$_SESSION['user_email'] = $admin_user['email'];

echo "✓ Session variables set<br>";
echo "Session user_email: " . $_SESSION['user_email'] . "<br>";

// Test 4: Test is_logged_in function
if (is_logged_in()) {
    echo "✓ is_logged_in() returns true<br>";
} else {
    echo "✗ is_logged_in() returns false<br>";
}

// Test 5: Test admin check
if ($_SESSION['user_email'] === 'admin@resort.com') {
    echo "✓ Admin email check passes<br>";
} else {
    echo "✗ Admin email check fails<br>";
}

echo "<br>Test completed!";
?>
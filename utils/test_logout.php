<?php
// Test logout functionality
session_name('user_session');
session_start();

echo "<h1>Logout Test</h1>";

// Simulate being logged in
$_SESSION['user_id'] = 1;
$_SESSION['user_name'] = 'Test User';
$_SESSION['user_email'] = 'test@example.com';
$_SESSION['user_role'] = 'user';

echo "<p>Before logout:</p>";
echo "<ul>";
echo "<li>user_id: " . ($_SESSION['user_id'] ?? 'not set') . "</li>";
echo "<li>user_name: " . ($_SESSION['user_name'] ?? 'not set') . "</li>";
echo "<li>user_email: " . ($_SESSION['user_email'] ?? 'not set') . "</li>";
echo "<li>user_role: " . ($_SESSION['user_role'] ?? 'not set') . "</li>";
echo "</ul>";

// Clear session variables
unset($_SESSION['user_id']);
unset($_SESSION['user_name']);
unset($_SESSION['user_email']);
unset($_SESSION['user_role']);

echo "<p>After clearing user variables:</p>";
echo "<ul>";
echo "<li>user_id: " . ($_SESSION['user_id'] ?? 'cleared') . "</li>";
echo "<li>user_name: " . ($_SESSION['user_name'] ?? 'cleared') . "</li>";
echo "<li>user_email: " . ($_SESSION['user_email'] ?? 'cleared') . "</li>";
echo "<li>user_role: " . ($_SESSION['user_role'] ?? 'cleared') . "</li>";
echo "</ul>";

// Check if session is empty
if (empty($_SESSION)) {
    echo "<p style='color: green;'>✓ Session is empty, destroying session</p>";
    session_destroy();
    echo "<p style='color: green;'>✓ Session destroyed successfully</p>";
} else {
    echo "<p style='color: orange;'>⚠ Session still has data: " . json_encode($_SESSION) . "</p>";
}

echo "<hr>";
echo "<p><a href='login.php'>Back to Login</a></p>";
?>
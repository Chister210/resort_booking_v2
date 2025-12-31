<?php
// Set session name to match user sessions
session_name('user_session');
session_start();

// Clear only user session variables, keep admin session intact
unset($_SESSION['user_id']);
unset($_SESSION['user_name']);
unset($_SESSION['user_email']);
unset($_SESSION['user_role']);

// If no sessions remain, destroy the session
if (empty($_SESSION)) {
    session_destroy();
}

// Redirect to home page
header('Location: /resort_booking_v2/index.php');
exit();
?>


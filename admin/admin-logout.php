<?php
require_once 'admin-config.php';

// Clear only admin session variables, keep user session intact
unset($_SESSION['admin_id']);
unset($_SESSION['admin_name']);
unset($_SESSION['admin_email']);
unset($_SESSION['admin_role']);

// If no sessions remain, destroy the session
if (empty($_SESSION)) {
    session_destroy();
}

// Redirect to admin login page
header('Location: /resort_booking_v2/admin/admin-login.php');
exit();
?>

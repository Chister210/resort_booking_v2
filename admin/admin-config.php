<?php
// Admin-specific configuration
// Start admin session with unique name
if (session_status() === PHP_SESSION_NONE) {
    session_name('admin_session');
    session_start();
}

// Database configuration
if (!defined('DB_HOST')) define('DB_HOST', 'localhost');
if (!defined('DB_USER')) define('DB_USER', 'root');
if (!defined('DB_PASS')) define('DB_PASS', '');
if (!defined('DB_NAME')) define('DB_NAME', 'resort_booking_v2');

// Create connection
$conn = mysqli_connect(DB_HOST, DB_USER, DB_PASS, DB_NAME);

// Check connection
if (!$conn) {
    die("Connection failed: " . mysqli_connect_error());
}

// Set charset
mysqli_set_charset($conn, "utf8");

// Admin-specific helper functions
if (!function_exists('sanitize')) {
    function sanitize($data) {
        global $conn;
        return mysqli_real_escape_string($conn, trim($data));
    }
}

if (!function_exists('redirect')) {
    function redirect($url) {
        header("Location: $url");
        exit();
    }
}

if (!function_exists('is_logged_in')) {
    function is_logged_in() {
        return isset($_SESSION['admin_id']) && isset($_SESSION['admin_role']) && $_SESSION['admin_role'] === 'admin';
    }
}

if (!function_exists('is_admin')) {
    function is_admin() {
        return isset($_SESSION['admin_role']) && $_SESSION['admin_role'] === 'admin';
    }
}

function is_admin_logged_in() {
    return isset($_SESSION['admin_id']) && isset($_SESSION['admin_role']) && $_SESSION['admin_role'] === 'admin';
}

function get_admin_name() {
    return isset($_SESSION['admin_name']) ? $_SESSION['admin_name'] : '';
}

function get_admin_email() {
    return isset($_SESSION['admin_email']) ? $_SESSION['admin_email'] : '';
}

function get_admin_id() {
    return isset($_SESSION['admin_id']) ? $_SESSION['admin_id'] : null;
}
?>

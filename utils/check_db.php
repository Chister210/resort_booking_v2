<?php
// Database check script
echo "<h1>Database Setup Check</h1>";

// Check database connection
require_once 'config.php';

if ($conn) {
    echo "<p style='color: green;'>✓ Database connection successful</p>";

    // Check if database exists
    $db_check = mysqli_select_db($conn, DB_NAME);
    if ($db_check) {
        echo "<p style='color: green;'>✓ Database '" . DB_NAME . "' exists</p>";

        // Check tables
        $tables = ['users', 'resorts', 'rooms', 'bookings', 'payments'];
        $all_tables_exist = true;

        foreach ($tables as $table) {
            $result = mysqli_query($conn, "SHOW TABLES LIKE '$table'");
            if (mysqli_num_rows($result) > 0) {
                echo "<p style='color: green;'>✓ Table '$table' exists</p>";
            } else {
                echo "<p style='color: red;'>✗ Table '$table' does not exist</p>";
                $all_tables_exist = false;
            }
        }

        if ($all_tables_exist) {
            // Check if admin user exists
            $result = mysqli_query($conn, "SELECT COUNT(*) as count FROM users WHERE email = 'admin@resort.com'");
            $row = mysqli_fetch_assoc($result);
            if ($row['count'] > 0) {
                echo "<p style='color: green;'>✓ Admin user exists</p>";
            } else {
                echo "<p style='color: red;'>✗ Admin user does not exist</p>";
                echo "<p><a href='add_admin_only.sql'>Run this SQL to add admin user</a></p>";
            }

            // Check if there are regular users
            $result = mysqli_query($conn, "SELECT COUNT(*) as count FROM users WHERE email != 'admin@resort.com'");
            $row = mysqli_fetch_assoc($result);
            echo "<p>Regular users in database: {$row['count']}</p>";

            if ($row['count'] > 0) {
                echo "<h2>Sample Users:</h2>";
                $result = mysqli_query($conn, "SELECT name, email FROM users WHERE email != 'admin@resort.com' LIMIT 5");
                while ($user = mysqli_fetch_assoc($result)) {
                    echo "<p>{$user['name']} - {$user['email']}</p>";
                }
            }
        } else {
            echo "<p style='color: red;'>✗ Some tables are missing. Please run setup.php</p>";
        }

    } else {
        echo "<p style='color: red;'>✗ Database '" . DB_NAME . "' does not exist</p>";
        echo "<p>Please create the database first or run setup.php</p>";
    }

} else {
    echo "<p style='color: red;'>✗ Database connection failed: " . mysqli_connect_error() . "</p>";
    echo "<p>Check your database credentials in config.php</p>";
}

echo "<hr>";
echo "<h2>Quick Setup Links:</h2>";
echo "<p><a href='setup.php'>Run Full Database Setup</a></p>";
echo "<p><a href='login_diagnostic.php'>Run Login Diagnostic</a></p>";
?>
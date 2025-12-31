<?php
/**
 * Create Admin Account
 * Creates a default admin account if one doesn't exist
 * Default credentials: admin@resort.com / password
 */

require_once 'config.php';

echo "<h1>Create Admin Account</h1>";

// Check if admin already exists
$check = mysqli_query($conn, "SELECT id, name, email FROM users WHERE role = 'admin'");
$admin_exists = mysqli_num_rows($check) > 0;

if ($admin_exists) {
    echo "<p style='color: orange;'>⚠ Admin account already exists:</p>";
    echo "<table border='1' cellpadding='10' style='border-collapse: collapse;'>";
    echo "<tr><th>ID</th><th>Name</th><th>Email</th></tr>";
    while ($admin = mysqli_fetch_assoc($check)) {
        echo "<tr>";
        echo "<td>{$admin['id']}</td>";
        echo "<td>{$admin['name']}</td>";
        echo "<td>{$admin['email']}</td>";
        echo "</tr>";
    }
    echo "</table>";
    
    echo "<hr>";
    echo "<h2>Want to create a new admin?</h2>";
    echo "<p>Fill the form below:</p>";
}

// Handle form submission
if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $name = mysqli_real_escape_string($conn, $_POST['name']);
    $email = mysqli_real_escape_string($conn, $_POST['email']);
    $phone = mysqli_real_escape_string($conn, $_POST['phone']);
    $password = $_POST['password'];
    
    // Validate
    if (empty($name) || empty($email) || empty($password)) {
        echo "<p style='color: red;'>❌ All fields are required!</p>";
    } else {
        // Check if email exists
        $check_email = mysqli_query($conn, "SELECT id FROM users WHERE email = '$email'");
        if (mysqli_num_rows($check_email) > 0) {
            echo "<p style='color: red;'>❌ Email already exists!</p>";
        } else {
            // Hash password
            $hashed_password = password_hash($password, PASSWORD_DEFAULT);
            
            // Insert admin
            $query = "INSERT INTO users (name, email, phone, password, role) VALUES ('$name', '$email', '$phone', '$hashed_password', 'admin')";
            
            if (mysqli_query($conn, $query)) {
                $admin_id = mysqli_insert_id($conn);
                echo "<h2 style='color: green;'>✅ Admin Account Created Successfully!</h2>";
                echo "<div style='background: #f0f9ff; padding: 20px; border-left: 4px solid #3b82f6; margin: 20px 0;'>";
                echo "<p><strong>Admin ID:</strong> $admin_id</p>";
                echo "<p><strong>Name:</strong> $name</p>";
                echo "<p><strong>Email:</strong> $email</p>";
                echo "<p><strong>Phone:</strong> $phone</p>";
                echo "<p><strong>Password:</strong> (hidden for security)</p>";
                echo "</div>";
                
                echo "<hr>";
                echo "<h3>Login Credentials:</h3>";
                echo "<div style='background: #fef3c7; padding: 15px; border-left: 4px solid #f59e0b;'>";
                echo "<p><strong>Email:</strong> $email</p>";
                echo "<p><strong>Password:</strong> " . htmlspecialchars($password) . "</p>";
                echo "<p style='color: red; font-weight: bold;'>⚠️ Save these credentials! This password will not be shown again.</p>";
                echo "</div>";
                
                echo "<hr>";
                echo "<p><a href='admin/admin-login.php' style='background: #10b981; color: white; padding: 10px 20px; text-decoration: none; border-radius: 5px;'>Go to Admin Login</a></p>";
                
            } else {
                echo "<p style='color: red;'>❌ Error creating admin: " . mysqli_error($conn) . "</p>";
            }
        }
    }
}

// Show form
?>
<hr>
<h2>Create New Admin Account</h2>
<form method="POST" style="max-width: 500px;">
    <div style="margin-bottom: 15px;">
        <label style="display: block; margin-bottom: 5px; font-weight: bold;">Full Name:</label>
        <input type="text" name="name" required style="width: 100%; padding: 8px; border: 1px solid #ccc; border-radius: 4px;">
    </div>
    
    <div style="margin-bottom: 15px;">
        <label style="display: block; margin-bottom: 5px; font-weight: bold;">Email:</label>
        <input type="email" name="email" required style="width: 100%; padding: 8px; border: 1px solid #ccc; border-radius: 4px;">
    </div>
    
    <div style="margin-bottom: 15px;">
        <label style="display: block; margin-bottom: 5px; font-weight: bold;">Phone:</label>
        <input type="tel" name="phone" placeholder="+63 999 999 9999" style="width: 100%; padding: 8px; border: 1px solid #ccc; border-radius: 4px;">
    </div>
    
    <div style="margin-bottom: 15px;">
        <label style="display: block; margin-bottom: 5px; font-weight: bold;">Password:</label>
        <input type="password" name="password" required minlength="6" style="width: 100%; padding: 8px; border: 1px solid #ccc; border-radius: 4px;">
        <small style="color: #666;">Minimum 6 characters</small>
    </div>
    
    <button type="submit" style="background: #3b82f6; color: white; padding: 10px 20px; border: none; border-radius: 4px; cursor: pointer; font-size: 16px;">
        Create Admin Account
    </button>
</form>

<hr>
<h3>Default Admin Credentials (if using database.sql):</h3>
<div style="background: #f3f4f6; padding: 15px; border-radius: 4px;">
    <p><strong>Email:</strong> admin@resort.com</p>
    <p><strong>Password:</strong> password</p>
    <p style="color: #666; font-size: 14px;">Note: Change this password immediately after first login for security!</p>
</div>

<hr>
<p><a href="admin/admin-login.php">Admin Login</a> | <a href="utils/check_db.php">Check Database</a> | <a href="index.php">Home</a></p>



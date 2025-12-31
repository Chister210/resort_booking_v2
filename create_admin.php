<?php
/**
 * Add Admin Account
 * Creates an admin user if one doesn't exist
 */

// Check if MySQL is running
$test_conn = @mysqli_connect('localhost', 'root', '', 'resort_booking_v2');
if (!$test_conn) {
    echo "<h1 style='color: red;'>❌ MySQL is Not Running!</h1>";
    echo "<p>Please start MySQL in XAMPP Control Panel first.</p>";
    exit;
}
mysqli_close($test_conn);

require_once 'config.php';

echo "<h1>Add Admin Account</h1>";

// Check if admin already exists
$check_query = "SELECT * FROM users WHERE email = 'admin@resort.com'";
$result = mysqli_query($conn, $check_query);

if (mysqli_num_rows($result) > 0) {
    $admin = mysqli_fetch_assoc($result);
    echo "<p style='color: orange;'>⚠️ Admin account already exists!</p>";
    echo "<div style='background: #f3f4f6; padding: 15px; border-radius: 5px; margin: 20px 0;'>";
    echo "<p><strong>Admin Details:</strong></p>";
    echo "<p>📧 Email: <strong>admin@resort.com</strong></p>";
    echo "<p>🔑 Password: <strong>admin123</strong></p>";
    echo "<p>👤 Name: " . htmlspecialchars($admin['name']) . "</p>";
    echo "<p>📱 Phone: " . htmlspecialchars($admin['phone']) . "</p>";
    echo "<p>🎭 Role: " . htmlspecialchars($admin['role']) . "</p>";
    echo "</div>";
    
    // Option to update to admin role if not already
    if ($admin['role'] !== 'admin') {
        echo "<form method='POST' style='margin: 20px 0;'>";
        echo "<p style='color: red;'>This user exists but is NOT an admin. Update to admin role?</p>";
        echo "<button type='submit' name='update_role' style='background: #ef4444; color: white; padding: 10px 20px; border: none; border-radius: 5px; cursor: pointer;'>";
        echo "Update to Admin Role";
        echo "</button>";
        echo "</form>";
        
        if (isset($_POST['update_role'])) {
            $update = "UPDATE users SET role = 'admin' WHERE email = 'admin@resort.com'";
            if (mysqli_query($conn, $update)) {
                echo "<p style='color: green;'>✅ User updated to admin role!</p>";
                echo "<meta http-equiv='refresh' content='2'>";
            }
        }
    }
} else {
    // Admin doesn't exist, create it
    if (isset($_POST['create_admin'])) {
        // Password: admin123
        $hashed_password = password_hash('admin123', PASSWORD_DEFAULT);
        
        $insert_query = "INSERT INTO users (name, email, phone, password, role) VALUES (?, ?, ?, ?, 'admin')";
        $stmt = mysqli_prepare($conn, $insert_query);
        
        $name = "Admin User";
        $email = "admin@resort.com";
        $phone = "+1-555-0123";
        
        mysqli_stmt_bind_param($stmt, "ssss", $name, $email, $phone, $hashed_password);
        
        if (mysqli_stmt_execute($stmt)) {
            echo "<h2 style='color: green;'>✅ Admin Account Created Successfully!</h2>";
            echo "<div style='background: #10b981; color: white; padding: 20px; border-radius: 5px; margin: 20px 0;'>";
            echo "<h3>Admin Login Credentials:</h3>";
            echo "<p>📧 Email: <strong>admin@resort.com</strong></p>";
            echo "<p>🔑 Password: <strong>admin123</strong></p>";
            echo "</div>";
            
            echo "<div style='background: #fef3c7; padding: 15px; border-radius: 5px; margin: 20px 0;'>";
            echo "<p><strong>⚠️ Important:</strong></p>";
            echo "<ul>";
            echo "<li>Write down these credentials</li>";
            echo "<li>Change the password after first login</li>";
            echo "<li>Keep admin credentials secure</li>";
            echo "</ul>";
            echo "</div>";
            
            echo "<hr>";
            echo "<p><a href='admin/admin-login.php' style='background: #3b82f6; color: white; padding: 10px 20px; text-decoration: none; border-radius: 5px;'>Go to Admin Login</a></p>";
            
        } else {
            echo "<p style='color: red;'>❌ Error creating admin: " . mysqli_error($conn) . "</p>";
        }
        
    } else {
        // Show create form
        echo "<p style='color: blue;'>ℹ️ No admin account found. Create one now.</p>";
        
        echo "<div style='background: #f3f4f6; padding: 20px; border-radius: 5px; margin: 20px 0;'>";
        echo "<h3>New Admin Account Details:</h3>";
        echo "<p>📧 Email: <strong>admin@resort.com</strong></p>";
        echo "<p>🔑 Password: <strong>admin123</strong></p>";
        echo "<p>👤 Name: Admin User</p>";
        echo "<p>📱 Phone: +1-555-0123</p>";
        echo "<p>🎭 Role: admin</p>";
        echo "</div>";
        
        echo "<form method='POST'>";
        echo "<button type='submit' name='create_admin' style='background: #10b981; color: white; padding: 15px 30px; border: none; border-radius: 5px; cursor: pointer; font-size: 16px;'>";
        echo "✅ Create Admin Account";
        echo "</button>";
        echo "</form>";
    }
}

echo "<hr>";
echo "<h2>Quick Links:</h2>";
echo "<p>";
echo "<a href='admin/admin-login.php'>Admin Login</a> | ";
echo "<a href='check_db.php'>Check Database</a> | ";
echo "<a href='index.php'>Home Page</a>";
echo "</p>";

// Show all users
echo "<hr>";
echo "<h2>All Users in Database:</h2>";
$all_users = mysqli_query($conn, "SELECT id, name, email, role, created_at FROM users ORDER BY id");

if (mysqli_num_rows($all_users) > 0) {
    echo "<table border='1' cellpadding='10' style='border-collapse: collapse; width: 100%;'>";
    echo "<tr style='background: #f3f4f6;'>";
    echo "<th>ID</th><th>Name</th><th>Email</th><th>Role</th><th>Created</th>";
    echo "</tr>";
    
    while ($user = mysqli_fetch_assoc($all_users)) {
        $bg_color = $user['role'] === 'admin' ? '#fef3c7' : 'white';
        echo "<tr style='background: $bg_color;'>";
        echo "<td>{$user['id']}</td>";
        echo "<td>{$user['name']}</td>";
        echo "<td>{$user['email']}</td>";
        echo "<td><strong>{$user['role']}</strong></td>";
        echo "<td>" . date('M d, Y', strtotime($user['created_at'])) . "</td>";
        echo "</tr>";
    }
    
    echo "</table>";
} else {
    echo "<p>No users found in database.</p>";
}
?>



<?php
/**
 * Import Database - Restores database from backup file
 * Run this AFTER transferring to another device
 */

// Check if MySQL is running before loading config
$test_conn = @mysqli_connect('localhost', 'root', '', 'resort_booking_v2');
if (!$test_conn) {
    echo "<h1 style='color: red;'>❌ MySQL is Not Running!</h1>";
    echo "<p>Please start MySQL in XAMPP Control Panel first.</p>";
    echo "<hr>";
    echo "<h2>How to Start MySQL:</h2>";
    echo "<ol>";
    echo "<li>Open <strong>XAMPP Control Panel</strong></li>";
    echo "<li>Find <strong>MySQL</strong> in the list</li>";
    echo "<li>Click the <strong>Start</strong> button next to MySQL</li>";
    echo "<li>Wait for the status to turn green</li>";
    echo "<li>Refresh this page</li>";
    echo "</ol>";
    exit;
}
mysqli_close($test_conn);

require_once 'config.php';

echo "<h1>Import Database Backup</h1>";

// Find all SQL backup files
$sql_files = glob(__DIR__ . '/database_backup_*.sql');

if (empty($sql_files)) {
    echo "<p style='color: red;'>No backup files found!</p>";
    echo "<p>Make sure you copied the <code>database_backup_*.sql</code> file to this folder.</p>";
    echo "<hr>";
    echo "<h2>Alternative: Use phpMyAdmin</h2>";
    echo "<ol>";
    echo "<li>Open <a href='http://localhost/phpmyadmin' target='_blank'>phpMyAdmin</a></li>";
    echo "<li>Create database <strong>resort_booking_v2</strong> if it doesn't exist</li>";
    echo "<li>Click on the database name</li>";
    echo "<li>Click <strong>Import</strong> tab</li>";
    echo "<li>Choose your .sql backup file</li>";
    echo "<li>Click <strong>Go</strong></li>";
    echo "</ol>";
    exit;
}

// Sort by newest first
rsort($sql_files);
$latest_backup = $sql_files[0];
$backup_name = basename($latest_backup);

echo "<p><strong>Found backup file:</strong> $backup_name</p>";
echo "<p><strong>File size:</strong> " . number_format(filesize($latest_backup) / 1024, 2) . " KB</p>";

// Check if form was submitted
if (isset($_POST['import'])) {
    // Read the SQL file
    $sql = file_get_contents($latest_backup);
    
    if ($sql === false) {
        die("<p style='color: red;'>Error: Could not read backup file</p>");
    }
    
    // Split into individual queries
    $queries = array_filter(array_map('trim', explode(';', $sql)));
    
    $success_count = 0;
    $error_count = 0;
    $errors = [];
    
    // Execute each query
    foreach ($queries as $query) {
        if (empty($query)) continue;
        
        if (mysqli_query($conn, $query)) {
            $success_count++;
        } else {
            $error_count++;
            $errors[] = mysqli_error($conn);
        }
    }
    
    echo "<hr>";
    if ($error_count === 0) {
        echo "<h2 style='color: green;'>✓ Database Imported Successfully!</h2>";
        echo "<p>Executed $success_count queries successfully.</p>";
        
        // Count rooms
        $result = mysqli_query($conn, "SELECT COUNT(*) as count FROM rooms");
        $row = mysqli_fetch_assoc($result);
        echo "<p><strong>Total rooms in database:</strong> {$row['count']}</p>";
        
        echo "<hr>";
        echo "<p><a href='rooms.php' style='background: #10b981; color: white; padding: 10px 20px; text-decoration: none; border-radius: 5px;'>View Rooms</a>";
        echo " <a href='check_db.php' style='background: #3b82f6; color: white; padding: 10px 20px; text-decoration: none; border-radius: 5px; margin-left: 10px;'>Check Database</a></p>";
        
    } else {
        echo "<h2 style='color: orange;'>⚠ Import Completed with Some Errors</h2>";
        echo "<p>Success: $success_count queries | Errors: $error_count queries</p>";
        
        if ($error_count < 5) {
            echo "<p><strong>Errors:</strong></p>";
            echo "<ul>";
            foreach ($errors as $error) {
                echo "<li>" . htmlspecialchars($error) . "</li>";
            }
            echo "</ul>";
        }
        
        echo "<p style='color: blue;'>Note: Some errors are normal (like 'table already exists'). Check if your data is there:</p>";
        echo "<p><a href='rooms.php'>View Rooms</a> | <a href='check_db.php'>Check Database</a></p>";
    }
    
} else {
    // Show import form
    echo "<hr>";
    echo "<h2>Ready to Import</h2>";
    echo "<p>This will import all data from the backup file into your database.</p>";
    echo "<p style='color: orange;'><strong>Warning:</strong> This may overwrite existing data.</p>";
    
    echo "<form method='POST'>";
    echo "<button type='submit' name='import' style='background: #10b981; color: white; padding: 10px 20px; border: none; border-radius: 5px; cursor: pointer; font-size: 16px;'>";
    echo "▶️ Import Database Now";
    echo "</button>";
    echo "</form>";
}
?>

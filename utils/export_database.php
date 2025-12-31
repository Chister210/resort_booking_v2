<?php
/**
 * Export Database - Creates a SQL backup file
 * Run this BEFORE transferring to another device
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
    echo "<hr>";
    echo "<h2>Alternative: Use phpMyAdmin Export</h2>";
    echo "<p>If MySQL won't start, you can still export manually:</p>";
    echo "<ol>";
    echo "<li>Fix MySQL by checking XAMPP error logs</li>";
    echo "<li>Or use a previous working database backup if available</li>";
    echo "</ol>";
    exit;
}
mysqli_close($test_conn);

require_once 'config.php';

// Set the backup file name
$backup_file = 'database_backup_' . date('Y-m-d_H-i-s') . '.sql';
$backup_path = __DIR__ . '/' . $backup_file;

// mysqldump path
$mysqldump_path = 'C:/xampp/mysql/bin/mysqldump.exe';

// Check if mysqldump exists
if (!file_exists($mysqldump_path)) {
    die("<p style='color: red;'>Error: mysqldump not found at $mysqldump_path</p>");
}

// Build the mysqldump command
$command = sprintf(
    '"%s" --user=%s --password=%s --host=%s %s > "%s" 2>&1',
    $mysqldump_path,
    DB_USER,
    DB_PASS,
    DB_HOST,
    DB_NAME,
    $backup_path
);

// Execute the command
exec($command, $output, $return_var);

if ($return_var === 0 && file_exists($backup_path)) {
    $file_size = filesize($backup_path);
    
    echo "<h1 style='color: green;'>✓ Database Exported Successfully!</h1>";
    echo "<p><strong>Backup File:</strong> $backup_file</p>";
    echo "<p><strong>File Size:</strong> " . number_format($file_size / 1024, 2) . " KB</p>";
    echo "<p><strong>Location:</strong> $backup_path</p>";
    
    echo "<hr>";
    echo "<h2>Next Steps to Transfer to Another Device:</h2>";
    echo "<ol>";
    echo "<li><strong>Copy this entire folder</strong> to the new device:<br><code>" . __DIR__ . "</code></li>";
    echo "<li><strong>On the new device</strong>, install XAMPP and start Apache + MySQL</li>";
    echo "<li><strong>Import the database</strong> by running:<br><code>http://localhost/resort_booking_v2/import_database.php</code></li>";
    echo "<li><strong>That's it!</strong> All rooms and images will be there.</li>";
    echo "</ol>";
    
    echo "<hr>";
    echo "<p><a href='$backup_file' download style='background: #10b981; color: white; padding: 10px 20px; text-decoration: none; border-radius: 5px;'>⬇️ Download Backup File</a></p>";
    
} else {
    echo "<h1 style='color: red;'>✗ Export Failed</h1>";
    echo "<p>Error details:</p>";
    echo "<pre>" . implode("\n", $output) . "</pre>";
    
    echo "<hr>";
    echo "<h2>Alternative Method: Use phpMyAdmin</h2>";
    echo "<ol>";
    echo "<li>Open <a href='http://localhost/phpmyadmin' target='_blank'>phpMyAdmin</a></li>";
    echo "<li>Click on <strong>resort_booking_v2</strong> database</li>";
    echo "<li>Click <strong>Export</strong> tab</li>";
    echo "<li>Click <strong>Go</strong> button</li>";
    echo "<li>Save the .sql file</li>";
    echo "<li>Copy the .sql file along with this project folder to the new device</li>";
    echo "</ol>";
}
?>

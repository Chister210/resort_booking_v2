<?php
// setup.php - Database setup script
require_once 'config.php';

echo "<h1>Database Setup</h1>";

// Read and execute SQL file
$sql = file_get_contents('database.sql');

if ($sql === false) {
    die("Error: Could not read database.sql file");
}

// Split into individual statements
$statements = array_filter(array_map('trim', explode(';', $sql)));

$success_count = 0;
$error_count = 0;

foreach ($statements as $statement) {
    if (!empty($statement) && !preg_match('/^--/', $statement)) {
        if (mysqli_query($conn, $statement)) {
            $success_count++;
        } else {
            echo "<p style='color: red;'>Error executing: " . mysqli_error($conn) . "</p>";
            $error_count++;
        }
    }
}

echo "<p style='color: green;'>Setup completed!</p>";
echo "<p>Successful statements: $success_count</p>";
if ($error_count > 0) {
    echo "<p style='color: red;'>Errors: $error_count</p>";
}
echo "<p><a href='index.php'>Go to Home Page</a></p>";
?>


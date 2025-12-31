<?php
/**
 * Fix Rooms Images - Add image column and populate with default images
 */
require_once 'config.php';

echo "<h1>Fix Rooms Table - Add Image Column</h1>";

// Check if image column exists
$check = mysqli_query($conn, "SHOW COLUMNS FROM rooms LIKE 'image'");
$column_exists = mysqli_num_rows($check) > 0;

if (!$column_exists) {
    echo "<p>Adding 'image' column to rooms table...</p>";
    
    $alter_query = "ALTER TABLE rooms ADD COLUMN image VARCHAR(255) DEFAULT NULL";
    if (mysqli_query($conn, $alter_query)) {
        echo "<p style='color: green;'>✓ Column 'image' added successfully</p>";
    } else {
        echo "<p style='color: red;'>✗ Error adding column: " . mysqli_error($conn) . "</p>";
        exit;
    }
} else {
    echo "<p style='color: blue;'>ℹ Column 'image' already exists</p>";
}

// Update rooms with default images based on room type
echo "<h2>Updating room images...</h2>";

$updates = [
    "UPDATE rooms SET image = 'images/standardroom1.jpg' WHERE (room_type LIKE '%Standard%' OR room_type LIKE '%Shack%') AND (image IS NULL OR image = '')",
    "UPDATE rooms SET image = 'images/deluxeroom1.jpg' WHERE room_type LIKE '%Deluxe%' AND (image IS NULL OR image = '')",
    "UPDATE rooms SET image = 'images/familysuite1.jpg' WHERE (room_type LIKE '%Suite%' OR room_type LIKE '%Family%' OR room_type LIKE '%VIP%' OR room_type LIKE '%Villa%') AND (image IS NULL OR image = '')"
];

foreach ($updates as $update) {
    if (mysqli_query($conn, $update)) {
        $affected = mysqli_affected_rows($conn);
        echo "<p style='color: green;'>✓ Updated $affected room(s)</p>";
    }
}

// Show current rooms with images
echo "<h2>Current Rooms:</h2>";
$result = mysqli_query($conn, "SELECT id, resort_id, room_type, capacity, price_per_night, image, status FROM rooms");

if (mysqli_num_rows($result) > 0) {
    echo "<table border='1' cellpadding='10' style='border-collapse: collapse;'>";
    echo "<tr><th>ID</th><th>Resort ID</th><th>Room Type</th><th>Capacity</th><th>Price</th><th>Image</th><th>Status</th></tr>";
    
    while ($room = mysqli_fetch_assoc($result)) {
        echo "<tr>";
        echo "<td>{$room['id']}</td>";
        echo "<td>{$room['resort_id']}</td>";
        echo "<td>{$room['room_type']}</td>";
        echo "<td>{$room['capacity']}</td>";
        echo "<td>\$" . number_format($room['price_per_night'], 2) . "</td>";
        echo "<td>" . ($room['image'] ? $room['image'] : '<em>No image</em>') . "</td>";
        echo "<td>{$room['status']}</td>";
        echo "</tr>";
    }
    
    echo "</table>";
} else {
    echo "<p style='color: red;'>No rooms found in database!</p>";
}

echo "<hr>";
echo "<p><a href='rooms.php'>View Rooms Page</a> | <a href='check_db.php'>Check Database</a></p>";
?>

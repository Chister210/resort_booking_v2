<?php
require_once 'config.php';

$query = 'SELECT id, room_type, image FROM rooms';
$result = mysqli_query($conn, $query);

echo '<h2>Current room images in database:</h2>';
echo '<table border="1" style="border-collapse: collapse;">';
echo '<tr><th>ID</th><th>Room Type</th><th>Image URL</th><th>Status</th></tr>';

while ($row = mysqli_fetch_assoc($result)) {
    $status = 'OK';
    if (empty($row['image'])) {
        $status = 'No image';
    } else {
        // Test if URL is accessible
        $headers = @get_headers($row['image']);
        if (!$headers || strpos($headers[0], '200') === false) {
            $status = 'URL not accessible';
        }
    }

    echo '<tr>';
    echo '<td>' . $row['id'] . '</td>';
    echo '<td>' . $row['room_type'] . '</td>';
    echo '<td><a href="' . $row['image'] . '" target="_blank">' . $row['image'] . '</a></td>';
    echo '<td>' . $status . '</td>';
    echo '</tr>';
}

echo '</table>';
?>


<?php
require_once 'config.php';

$query = "UPDATE resorts SET name = 'Bahandi sa Baybayon Resort' WHERE id = 1";
if (mysqli_query($conn, $query)) {
    echo "Resort name updated successfully to 'Bahandi sa Baybayon Resort'";
} else {
    echo "Error updating resort name: " . mysqli_error($conn);
}
?>



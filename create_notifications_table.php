<?php
require_once 'config.php';

$query = 'CREATE TABLE IF NOT EXISTS notifications (
    id INT AUTO_INCREMENT PRIMARY KEY,
    user_id INT,
    message TEXT NOT NULL,
    type VARCHAR(50) DEFAULT "info",
    is_read BOOLEAN DEFAULT FALSE,
    created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP,
    FOREIGN KEY (user_id) REFERENCES users(id) ON DELETE CASCADE
)';

if(mysqli_query($conn, $query)) {
    echo 'Notifications table created successfully';
} else {
    echo 'Error: ' . mysqli_error($conn);
}
?>


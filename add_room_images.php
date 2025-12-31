<?php
require_once 'config.php';

// Update rooms with more reliable image URLs
$room_images = [
    1 => 'https://images.unsplash.com/photo-1631049307264-da0ec9d70304?w=600&h=400&fit=crop&crop=center',
    2 => 'https://images.unsplash.com/photo-1582719478250-c89cae4dc85b?w=600&h=400&fit=crop&crop=center',
    3 => 'https://images.unsplash.com/photo-1566073771259-6a8506099945?w=600&h=400&fit=crop&crop=center',
    4 => 'https://images.unsplash.com/photo-1571003123894-1f0594d2b5d9?w=600&h=400&fit=crop&crop=center',
    5 => 'https://images.unsplash.com/photo-1520250497591-112f2f40a3f4?w=600&h=400&fit=crop&crop=center',
    6 => 'https://images.unsplash.com/photo-1590490360182-c33d57733427?w=600&h=400&fit=crop&crop=center',
    7 => 'https://images.unsplash.com/photo-1584132967334-10e028bd69f7?w=600&h=400&fit=crop&crop=center'
];

foreach ($room_images as $room_id => $image_url) {
    $query = "UPDATE rooms SET image = ? WHERE id = ?";
    $stmt = mysqli_prepare($conn, $query);
    mysqli_stmt_bind_param($stmt, "si", $image_url, $room_id);
    mysqli_stmt_execute($stmt);
}

echo 'Room images updated with reliable Unsplash URLs!';
?>


<?php
// Notification helper functions

function add_notification($user_id, $message, $type = 'info') {
    global $conn;

    $query = "INSERT INTO notifications (user_id, message, type) VALUES (?, ?, ?)";
    $stmt = $conn->prepare($query);
    $stmt->bind_param("iss", $user_id, $message, $type);
    return $stmt->execute();
}

function get_user_notifications($user_id, $limit = 10) {
    global $conn;

    $query = "SELECT * FROM notifications WHERE user_id = ? ORDER BY created_at DESC LIMIT ?";
    $stmt = $conn->prepare($query);
    $stmt->bind_param("ii", $user_id, $limit);
    $stmt->execute();
    return $stmt->get_result()->fetch_all(MYSQLI_ASSOC);
}

function get_unread_notifications_count($user_id) {
    global $conn;

    $query = "SELECT COUNT(*) as count FROM notifications WHERE user_id = ? AND is_read = FALSE";
    $stmt = $conn->prepare($query);
    $stmt->bind_param("i", $user_id);
    $stmt->execute();
    $result = $stmt->get_result()->fetch_assoc();
    return $result['count'];
}

function mark_notification_as_read($notification_id, $user_id) {
    global $conn;

    $query = "UPDATE notifications SET is_read = TRUE WHERE id = ? AND user_id = ?";
    $stmt = $conn->prepare($query);
    $stmt->bind_param("ii", $notification_id, $user_id);
    return $stmt->execute();
}

function mark_all_notifications_as_read($user_id) {
    global $conn;

    $query = "UPDATE notifications SET is_read = TRUE WHERE user_id = ?";
    $stmt = $conn->prepare($query);
    $stmt->bind_param("i", $user_id);
    return $stmt->execute();
}

// Get all admin users for notifications
function get_admin_users() {
    global $conn;

    $query = "SELECT id FROM users WHERE role = 'admin'";
    $result = $conn->query($query);
    return $result->fetch_all(MYSQLI_ASSOC);
}
?>
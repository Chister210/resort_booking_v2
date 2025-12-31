<?php
require_once 'admin-config.php';
require_once '../includes/notification_functions.php';

header('Content-Type: application/json');

// Check if admin is logged in
if (!is_admin_logged_in()) {
    echo json_encode(['success' => false, 'message' => 'Not logged in']);
    exit;
}

$user_id = get_admin_id();

// Get latest notifications (limit to 10 for dropdown)
$notifications = get_user_notifications($user_id, 10);
$unread_count = get_unread_notifications_count($user_id);

// Format notifications for JSON response
$formatted_notifications = [];
foreach ($notifications as $notification) {
    $formatted_notifications[] = [
        'id' => $notification['id'],
        'message' => htmlspecialchars($notification['message']),
        'type' => $notification['type'],
        'is_read' => (bool)$notification['is_read'],
        'created_at' => date('M j, g:i A', strtotime($notification['created_at'])),
        'timestamp' => strtotime($notification['created_at'])
    ];
}

echo json_encode([
    'success' => true,
    'unread_count' => $unread_count,
    'notifications' => $formatted_notifications,
    'is_admin' => true
]);
?>

<?php
require_once 'config.php';
require_once 'notification_functions.php';
session_start();

// Simulate a logged in user
$_SESSION['user_id'] = 1;

echo 'Testing notification retrieval...<br>';
$notifications = get_user_notifications(1, 5);
$unread_count = get_unread_notifications_count(1);
echo 'Unread count: ' . $unread_count . '<br>';
echo 'Notifications count: ' . count($notifications) . '<br>';

if (count($notifications) > 0) {
    echo '<h3>Sample notification:</h3>';
    echo '<pre>' . print_r($notifications[0], true) . '</pre>';
}
?>
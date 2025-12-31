<?php
require_once 'config.php';
require_once 'includes/notification_functions.php';

// Check if user is logged in
if (!is_logged_in()) {
    header('Location: login.php');
    exit();
}

$user_id = get_user_id();
$notifications = get_user_notifications($user_id, 50); // Get more notifications for the full page

// Handle mark as read
if ($_SERVER['REQUEST_METHOD'] === 'POST' && isset($_POST['mark_read'])) {
    $notification_id = (int)$_POST['notification_id'];
    mark_notification_as_read($notification_id, $user_id);
    header('Location: notifications.php');
    exit();
}

// Handle mark all as read
if ($_SERVER['REQUEST_METHOD'] === 'POST' && isset($_POST['mark_all_read'])) {
    mark_all_notifications_as_read($user_id);
    header('Location: notifications.php');
    exit();
}
?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>My Notifications - Resort Booking</title>
    <script src="https://cdn.tailwindcss.com"></script>
    <link href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.0.0/css/all.min.css" rel="stylesheet">
</head>
<body class="bg-gradient-to-br from-orange-50 to-orange-100 min-h-screen">
    <?php include 'includes/header.php'; ?>

    <div class="max-w-4xl mx-auto px-4 sm:px-6 lg:px-8 py-8">
        <div class="mb-8">
            <h1 class="text-3xl font-bold text-gray-900 mb-2">My Notifications</h1>
            <p class="text-gray-600">Stay updated with your booking status and important messages</p>
        </div>

        <div class="bg-white rounded-lg shadow-md">
            <div class="px-6 py-4 border-b border-gray-200 flex justify-between items-center">
                <h2 class="text-xl font-semibold text-gray-900">All Notifications</h2>
                <?php if (!empty($notifications)): ?>
                    <form method="POST" class="inline">
                        <button type="submit" name="mark_all_read" class="bg-orange-600 text-white px-4 py-2 rounded-md hover:bg-orange-700 text-sm">
                            <i class="fas fa-check-double mr-2"></i>Mark All as Read
                        </button>
                    </form>
                <?php endif; ?>
            </div>

            <div class="divide-y divide-gray-200">
                <?php if (empty($notifications)): ?>
                    <div class="p-12 text-center">
                        <i class="fas fa-bell-slash text-6xl text-gray-300 mb-4"></i>
                        <h3 class="text-xl font-semibold text-gray-600 mb-2">No notifications yet</h3>
                        <p class="text-gray-500">You'll receive notifications about your bookings and important updates here.</p>
                    </div>
                <?php else: ?>
                    <?php foreach ($notifications as $notification): ?>
                        <div class="p-6 <?php echo !$notification['is_read'] ? 'bg-orange-50' : ''; ?>">
                            <div class="flex items-start space-x-4">
                                <div class="flex-shrink-0">
                                    <div class="w-12 h-12 rounded-full flex items-center justify-center <?php
                                        echo $notification['type'] === 'success' ? 'bg-green-100 text-green-600' :
                                             ($notification['type'] === 'warning' ? 'bg-yellow-100 text-yellow-600' :
                                             ($notification['type'] === 'booking' ? 'bg-orange-100 text-orange-600' : 'bg-gray-100 text-gray-600'));
                                    ?>">
                                        <i class="fas fa-<?php
                                            echo $notification['type'] === 'success' ? 'check-circle' :
                                                 ($notification['type'] === 'warning' ? 'exclamation-triangle' :
                                                 ($notification['type'] === 'booking' ? 'calendar-plus' : 'info-circle'));
                                        ?> text-lg"></i>
                                    </div>
                                </div>
                                <div class="flex-1 min-w-0">
                                    <p class="text-gray-900 mb-2"><?php echo htmlspecialchars($notification['message']); ?></p>
                                    <div class="flex items-center justify-between">
                                        <p class="text-sm text-gray-500">
                                            <i class="fas fa-clock mr-1"></i>
                                            <?php echo date('M j, Y \a\t g:i A', strtotime($notification['created_at'])); ?>
                                        </p>
                                        <?php if (!$notification['is_read']): ?>
                                            <form method="POST" class="inline">
                                                <input type="hidden" name="notification_id" value="<?php echo $notification['id']; ?>">
                                                <button type="submit" name="mark_read" class="text-orange-600 hover:text-orange-800 text-sm">
                                                    <i class="fas fa-check mr-1"></i>Mark as Read
                                                </button>
                                            </form>
                                        <?php endif; ?>
                                    </div>
                                </div>
                            </div>
                        </div>
                    <?php endforeach; ?>
                <?php endif; ?>
            </div>
        </div>
    </div>

    <?php include 'includes/footer.php'; ?>
</body>
</html>



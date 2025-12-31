<?php
// Don't start new sessions here - use existing session context
// The including page (admin-header.php or regular header) should have already started the appropriate session

// Determine context and get user info
$is_admin_context = false;
$user_id = null;

// Check for admin session data
if (isset($_SESSION['admin_id']) && isset($_SESSION['admin_role']) && $_SESSION['admin_role'] === 'admin') {
    $is_admin_context = true;
    $user_id = $_SESSION['admin_id'];
}
// Check for user session data (including admin users logged in as regular users)
elseif (isset($_SESSION['user_id']) && isset($_SESSION['user_role'])) {
    $is_admin_context = ($_SESSION['user_role'] === 'admin');
    $user_id = $_SESSION['user_id'];
}

// Only proceed if we have a valid user
if ($user_id) {
    require_once __DIR__ . '/../config.php';
    require_once __DIR__ . '/notification_functions.php';

    $notifications = get_user_notifications($user_id, 5);
    $unread_count = get_unread_notifications_count($user_id);
} else {
    $notifications = [];
    $unread_count = 0;
}
?>

<!-- Notification Bell -->
<div class="relative">
    <button onclick="toggleNotifications()" class="notification-bell relative p-2 text-gray-600 hover:text-gray-900 focus:outline-none focus:ring-2 focus:ring-orange-500 rounded-md cursor-pointer" id="notificationButton" data-toggle="notification">
        <i class="fas fa-bell text-xl"></i>
        <?php if ($unread_count > 0): ?>
            <span class="notification-badge absolute -top-1 -right-1 bg-red-500 text-white text-xs rounded-full h-5 w-5 flex items-center justify-center">
                <?php echo $unread_count > 9 ? '9+' : $unread_count; ?>
            </span>
        <?php endif; ?>
    </button>

    <!-- Notification Dropdown -->
    <div id="notificationDropdown" class="w-80 bg-gray-50 border border-gray-300 rounded-lg shadow-xl hidden max-h-96 overflow-y-auto">
        <div class="p-4 border-b border-gray-200">
            <?php if ($unread_count > 0): ?>
                <p class="text-sm text-gray-600"><?php echo $unread_count; ?> unread</p>
            <?php endif; ?>
        </div>

        <div class="divide-y divide-gray-100 notification-list">
            <?php if (empty($notifications)): ?>
                <div class="notification-empty p-4 text-center text-gray-500">
                    <i class="fas fa-bell-slash text-2xl mb-2"></i>
                    <p>No notifications yet</p>
                </div>
            <?php else: ?>
                <?php foreach ($notifications as $notification): ?>
                    <?php if ($is_admin_context): ?>
                        <a href="admin-reservations.php" class="block p-4 hover:bg-gray-50 <?php echo !$notification['is_read'] ? 'bg-orange-50' : ''; ?> transition-colors duration-200">
                    <?php else: ?>
                        <div class="p-4 hover:bg-gray-50 <?php echo !$notification['is_read'] ? 'bg-orange-50' : ''; ?>">
                    <?php endif; ?>
                        <div class="flex items-start space-x-3">
                            <div class="flex-shrink-0">
                                <div class="w-8 h-8 rounded-full flex items-center justify-center <?php
                                    echo $notification['type'] === 'success' ? 'bg-green-100 text-green-600' :
                                         ($notification['type'] === 'warning' ? 'bg-yellow-100 text-yellow-600' :
                                         ($notification['type'] === 'booking' ? 'bg-orange-100 text-orange-600' : 'bg-gray-100 text-gray-600'));
                                ?>">
                                    <i class="fas fa-<?php
                                        echo $notification['type'] === 'success' ? 'check-circle' :
                                             ($notification['type'] === 'warning' ? 'exclamation-triangle' :
                                             ($notification['type'] === 'booking' ? 'calendar-plus' : 'info-circle'));
                                    ?> text-sm"></i>
                                </div>
                            </div>
                            <div class="flex-1 min-w-0">
                                <p class="text-sm text-gray-900"><?php echo htmlspecialchars($notification['message']); ?></p>
                                <p class="text-xs text-gray-500"><?php echo date('M j, g:i A', strtotime($notification['created_at'])); ?></p>
                            </div>
                            <?php if (!$notification['is_read']): ?>
                                <div class="flex-shrink-0">
                                    <div class="w-2 h-2 bg-orange-500 rounded-full"></div>
                                </div>
                            <?php endif; ?>
                        </div>
                    <?php if ($is_admin_context): ?>
                        </a>
                    <?php else: ?>
                        </div>
                    <?php endif; ?>
                <?php endforeach; ?>
            <?php endif; ?>
        </div>

        <?php if (!empty($notifications)): ?>
            <div class="p-4 border-t border-gray-200">
                <div class="flex space-x-2">
                    <a href="<?php echo $is_admin_context ? 'admin-notifications.php' : 'notifications.php'; ?>" class="flex-1 text-center text-sm text-orange-600 hover:text-orange-800">
                        View All
                    </a>
                    <button onclick="markAllAsRead()" class="flex-1 text-center text-sm text-gray-600 hover:text-gray-800">
                        Mark All Read
                    </button>
                </div>
            </div>
        <?php endif; ?>
    </div>
</div>

<script>
let notificationPollingInterval = null;
let lastNotificationCount = 0;
let isDropdownOpen = false;

function toggleNotifications() {
    console.log('toggleNotifications called');
    const dropdown = document.getElementById('notificationDropdown');
    const button = document.getElementById('notificationButton');
    console.log('dropdown element:', dropdown);
    console.log('button element:', button);
    console.log('dropdown classes before:', dropdown.className);
    
    // Position the dropdown relative to the button
    if (button && dropdown) {
        const rect = button.getBoundingClientRect();
        dropdown.style.position = 'fixed';
        dropdown.style.top = (rect.bottom + 5) + 'px';
        dropdown.style.left = (rect.left) + 'px';
        dropdown.style.zIndex = '9999';
    }
    
    dropdown.classList.toggle('hidden');
    
    console.log('dropdown classes after:', dropdown.className);
    console.log('is hidden:', dropdown.classList.contains('hidden'));
    
    if (!dropdown.classList.contains('hidden')) {
        // Start polling when dropdown opens
        startNotificationPolling();
        fetchNotifications(); // Immediate fetch
    } else {
        // Stop polling when dropdown closes
        stopNotificationPolling();
    }
}

function startNotificationPolling() {
    if (notificationPollingInterval) return; // Already polling

    // Poll every 10 seconds
    notificationPollingInterval = setInterval(fetchNotifications, 10000);
}

function stopNotificationPolling() {
    if (notificationPollingInterval) {
        clearInterval(notificationPollingInterval);
        notificationPollingInterval = null;
    }
}

function fetchNotifications() {
    const endpoint = '<?php echo $is_admin_context ? "admin/get_notifications.php" : "get_notifications.php"; ?>';

    fetch(endpoint)
    .then(response => response.json())
    .then(data => {
        if (data.success) {
            updateNotificationBadge(data.unread_count);
            updateNotificationList(data.notifications, data.is_admin);

            // Play notification sound for new notifications (optional)
            if (data.unread_count > lastNotificationCount && lastNotificationCount > 0) {
                playNotificationSound();
            }

            lastNotificationCount = data.unread_count;
        }
    })
    .catch(error => {
        console.error('Error fetching notifications:', error);
    });
}

function updateNotificationBadge(count) {
    const badge = document.querySelector('.notification-badge');
    const bellIcon = document.querySelector('.notification-bell');

    if (count > 0) {
        badge.textContent = count > 9 ? '9+' : count;
        badge.style.display = 'flex';

        // Add pulse animation for new notifications
        if (count > lastNotificationCount) {
            bellIcon.classList.add('animate-pulse');
            setTimeout(() => {
                bellIcon.classList.remove('animate-pulse');
            }, 2000);
        }
    } else {
        badge.style.display = 'none';
        bellIcon.classList.remove('animate-pulse');
    }
}

function updateNotificationList(notifications, isAdmin) {
    const container = document.querySelector('.notification-list');
    const emptyState = document.querySelector('.notification-empty');

    if (!container || !emptyState) return;

    if (notifications.length === 0) {
        container.style.display = 'none';
        emptyState.style.display = 'block';
        return;
    }

    container.style.display = 'block';
    emptyState.style.display = 'none';

    // Clear existing notifications
    container.innerHTML = '';

    // Add new notifications
    notifications.forEach(notification => {
        const notificationElement = createNotificationElement(notification, isAdmin);
        container.appendChild(notificationElement);
    });
}

function createNotificationElement(notification, isAdmin) {
    const div = document.createElement('div');

    const linkClass = isAdmin ? 'block p-4 hover:bg-gray-50 transition-colors duration-200' : 'block p-4 hover:bg-gray-50';
    const linkHref = isAdmin ? 'admin-reservations.php' : '#';

    div.innerHTML = `
        ${isAdmin ? `<a href="${linkHref}" class="${linkClass} ${!notification.is_read ? 'bg-orange-50' : ''}">` : `<div class="p-4 hover:bg-gray-50 ${!notification.is_read ? 'bg-orange-50' : ''}">`}
            <div class="flex items-start space-x-3">
                <div class="flex-shrink-0">
                    <div class="w-8 h-8 rounded-full flex items-center justify-center ${getNotificationIconClass(notification.type)}">
                        <i class="fas fa-${getNotificationIcon(notification.type)} text-sm"></i>
                    </div>
                </div>
                <div class="flex-1 min-w-0">
                    <p class="text-sm text-gray-900">${notification.message}</p>
                    <p class="text-xs text-gray-500">${notification.created_at}</p>
                </div>
                ${!notification.is_read ? '<div class="flex-shrink-0"><div class="w-2 h-2 bg-orange-500 rounded-full"></div></div>' : ''}
            </div>
        ${isAdmin ? '</a>' : '</div>'}
    `;

    return div.firstElementChild;
}

function getNotificationIconClass(type) {
    switch (type) {
        case 'success': return 'bg-green-100 text-green-600';
        case 'warning': return 'bg-yellow-100 text-yellow-600';
        case 'booking': return 'bg-orange-100 text-orange-600';
        default: return 'bg-gray-100 text-gray-600';
    }
}

function getNotificationIcon(type) {
    switch (type) {
        case 'success': return 'check-circle';
        case 'warning': return 'exclamation-triangle';
        case 'booking': return 'calendar-plus';
        default: return 'info-circle';
    }
}

function playNotificationSound() {
    // Create a subtle notification sound (optional)
    try {
        const audioContext = new (window.AudioContext || window.webkitAudioContext)();
        const oscillator = audioContext.createOscillator();
        const gainNode = audioContext.createGain();

        oscillator.connect(gainNode);
        gainNode.connect(audioContext.destination);

        oscillator.frequency.setValueAtTime(800, audioContext.currentTime);
        oscillator.frequency.setValueAtTime(600, audioContext.currentTime + 0.1);

        gainNode.gain.setValueAtTime(0.1, audioContext.currentTime);
        gainNode.gain.exponentialRampToValueAtTime(0.01, audioContext.currentTime + 0.3);

        oscillator.start(audioContext.currentTime);
        oscillator.stop(audioContext.currentTime + 0.3);
    } catch (e) {
        // Silently fail if Web Audio API is not supported
    }
}

function markAllAsRead() {
    const endpoint = '<?php echo $is_admin_context ? "admin/mark_notifications_read.php" : "mark_notifications_read.php"; ?>';

    fetch(endpoint, {
        method: 'POST',
        headers: {
            'Content-Type': 'application/x-www-form-urlencoded',
        },
        body: 'action=mark_all_read'
    })
    .then(response => response.json())
    .then(data => {
        if (data.success) {
            fetchNotifications(); // Refresh immediately
        }
    });
}

// Initialize notification count on page load
document.addEventListener('DOMContentLoaded', function() {
    // Get initial count
    const badge = document.querySelector('.notification-badge');
    lastNotificationCount = badge && badge.textContent ? parseInt(badge.textContent.replace('+', '')) || 0 : 0;

    // Start polling when page loads (but only if dropdown becomes visible)
    // This will be activated when dropdown is opened
});

// Close dropdown when clicking outside
document.addEventListener('click', function(event) {
    const notificationDropdown = document.getElementById('notificationDropdown');
    const button = event.target.closest('button');

    if (!button || !button.hasAttribute('data-toggle') || button.getAttribute('data-toggle') !== 'notification') {
        if (notificationDropdown && !notificationDropdown.classList.contains('hidden')) {
            console.log('Closing dropdown due to outside click');
            notificationDropdown.classList.add('hidden');
            stopNotificationPolling();
        }
    }
});
</script>

<?php
// Check if user is admin
require_once 'admin-config.php';

if (!is_logged_in() || !is_admin()) {
    redirect('admin-login.php');
}

$page_title = 'Guest Details';
include 'admin-header.php';

// Get user ID from URL
$user_id = isset($_GET['id']) ? (int)$_GET['id'] : 0;

if (!$user_id) {
    echo '<div class="max-w-4xl mx-auto px-4 py-8 text-center"><h1 class="text-2xl font-bold text-red-600">Invalid user ID</h1></div>';
    include '../includes/footer.php';
    exit;
}

// Get user details
$query = "SELECT * FROM users WHERE id = ?";
$stmt = mysqli_prepare($conn, $query);
mysqli_stmt_bind_param($stmt, "i", $user_id);
mysqli_stmt_execute($stmt);
$result = mysqli_stmt_get_result($stmt);
$user = mysqli_fetch_assoc($result);

if (!$user) {
    echo '<div class="max-w-4xl mx-auto px-4 py-8 text-center"><h1 class="text-2xl font-bold text-red-600">User not found</h1></div>';
    include '../includes/footer.php';
    exit;
}

// Get user's booking statistics
$stats_query = "SELECT
    COUNT(*) as total_bookings,
    SUM(CASE WHEN status = 'confirmed' THEN 1 ELSE 0 END) as confirmed_bookings,
    SUM(CASE WHEN status = 'pending' THEN 1 ELSE 0 END) as pending_bookings,
    SUM(CASE WHEN status = 'cancelled' THEN 1 ELSE 0 END) as cancelled_bookings,
    SUM(total_amount) as total_spent
    FROM bookings WHERE user_id = ?";

$stats_stmt = mysqli_prepare($conn, $stats_query);
mysqli_stmt_bind_param($stats_stmt, "i", $user_id);
mysqli_stmt_execute($stats_stmt);
$stats_result = mysqli_stmt_get_result($stats_stmt);
$stats = mysqli_fetch_assoc($stats_result);
?>

<div class="max-w-4xl mx-auto px-4 py-8">
    <div class="mb-8">
        <div class="flex items-center justify-between">
            <div>
                <h1 class="text-3xl font-bold text-gray-900">Guest Details</h1>
                <p class="text-gray-600 mt-2">View guest profile and booking history</p>
            </div>
            <a href="/resort_booking_v2/admin/admin-guests.php" class="bg-gray-600 text-white px-4 py-2 rounded-lg hover:bg-gray-700 transition-colors">
                <i class="fas fa-arrow-left mr-2"></i>Back to Guests
            </a>
        </div>
    </div>

    <div class="grid grid-cols-1 lg:grid-cols-3 gap-8">
        <!-- Guest Information -->
        <div class="lg:col-span-2">
            <div class="bg-white rounded-lg shadow-md p-6 mb-6">
                <h2 class="text-xl font-semibold text-gray-900 mb-6">Guest Information</h2>

                <div class="grid grid-cols-1 md:grid-cols-2 gap-6">
                    <div>
                        <label class="block text-sm font-medium text-gray-700 mb-2">User ID</label>
                        <p class="text-lg font-semibold text-gray-900">#<?php echo str_pad($user['id'], 4, '0', STR_PAD_LEFT); ?></p>
                    </div>

                    <div>
                        <label class="block text-sm font-medium text-gray-700 mb-2">Role</label>
                        <span class="px-3 py-1 rounded-full text-sm font-medium
                            <?php echo $user['role'] === 'admin' ? 'bg-purple-100 text-purple-800' : 'bg-orange-100 text-orange-800'; ?>">
                            <i class="fas fa-<?php echo $user['role'] === 'admin' ? 'crown' : 'user'; ?> mr-1"></i>
                            <?php echo ucfirst($user['role']); ?>
                        </span>
                    </div>

                    <div>
                        <label class="block text-sm font-medium text-gray-700 mb-2">Full Name</label>
                        <p class="text-gray-900"><?php echo htmlspecialchars($user['name']); ?></p>
                    </div>

                    <div>
                        <label class="block text-sm font-medium text-gray-700 mb-2">Username</label>
                        <p class="text-gray-900"><?php echo htmlspecialchars($user['username'] ?? 'Not set'); ?></p>
                    </div>

                    <div>
                        <label class="block text-sm font-medium text-gray-700 mb-2">Email</label>
                        <p class="text-gray-900"><?php echo htmlspecialchars($user['email']); ?></p>
                    </div>

                    <div>
                        <label class="block text-sm font-medium text-gray-700 mb-2">Phone</label>
                        <p class="text-gray-900"><?php echo htmlspecialchars($user['phone'] ?? 'Not provided'); ?></p>
                    </div>

                    <div>
                        <label class="block text-sm font-medium text-gray-700 mb-2">Member Since</label>
                        <p class="text-gray-900"><?php echo date('M j, Y', strtotime($user['created_at'])); ?></p>
                    </div>

                    <div>
                        <label class="block text-sm font-medium text-gray-700 mb-2">Last Updated</label>
                        <p class="text-gray-900"><?php echo date('M j, Y', strtotime($user['updated_at'] ?? $user['created_at'])); ?></p>
                    </div>
                </div>
            </div>

            <!-- Booking Statistics -->
            <div class="bg-white rounded-lg shadow-md p-6">
                <h2 class="text-xl font-semibold text-gray-900 mb-6">Booking Statistics</h2>

                <div class="grid grid-cols-2 md:grid-cols-4 gap-4">
                    <div class="text-center p-4 bg-orange-50 rounded-lg">
                        <div class="text-2xl font-bold text-orange-600"><?php echo $stats['total_bookings'] ?? 0; ?></div>
                        <div class="text-sm text-orange-800">Total Bookings</div>
                    </div>

                    <div class="text-center p-4 bg-green-50 rounded-lg">
                        <div class="text-2xl font-bold text-green-600"><?php echo $stats['confirmed_bookings'] ?? 0; ?></div>
                        <div class="text-sm text-green-800">Confirmed</div>
                    </div>

                    <div class="text-center p-4 bg-yellow-50 rounded-lg">
                        <div class="text-2xl font-bold text-yellow-600"><?php echo $stats['pending_bookings'] ?? 0; ?></div>
                        <div class="text-sm text-yellow-800">Pending</div>
                    </div>

                    <div class="text-center p-4 bg-red-50 rounded-lg">
                        <div class="text-2xl font-bold text-red-600"><?php echo $stats['cancelled_bookings'] ?? 0; ?></div>
                        <div class="text-sm text-red-800">Cancelled</div>
                    </div>
                </div>

                <div class="mt-6 pt-6 border-t border-gray-200">
                    <div class="text-center">
                        <div class="text-3xl font-bold text-green-600">₱<?php echo number_format($stats['total_spent'] ?? 0); ?></div>
                        <div class="text-sm text-gray-600">Total Amount Spent</div>
                    </div>
                </div>
            </div>
        </div>

        <!-- Recent Bookings -->
        <div class="lg:col-span-1">
            <div class="bg-white rounded-lg shadow-md p-6">
                <h2 class="text-xl font-semibold text-gray-900 mb-6">Recent Bookings</h2>

                <?php
                $bookings_query = "SELECT b.*, r.room_type, res.name as resort_name, res.location
                                  FROM bookings b
                                  JOIN rooms r ON b.room_id = r.id
                                  JOIN resorts res ON b.resort_id = res.id
                                  WHERE b.user_id = ?
                                  ORDER BY b.created_at DESC LIMIT 5";

                $bookings_stmt = mysqli_prepare($conn, $bookings_query);
                mysqli_stmt_bind_param($bookings_stmt, "i", $user_id);
                mysqli_stmt_execute($bookings_stmt);
                $bookings_result = mysqli_stmt_get_result($bookings_stmt);
                ?>

                <?php if (mysqli_num_rows($bookings_result) > 0): ?>
                    <div class="space-y-4">
                        <?php while ($booking = mysqli_fetch_assoc($bookings_result)): ?>
                            <div class="border border-gray-200 rounded-lg p-4">
                                <div class="flex items-center justify-between mb-2">
                                    <span class="text-sm font-medium text-gray-900"><?php echo htmlspecialchars($booking['resort_name']); ?></span>
                                    <span class="px-2 py-1 rounded-full text-xs font-medium
                                        <?php
                                        switch($booking['status']) {
                                            case 'confirmed': echo 'bg-green-100 text-green-800'; break;
                                            case 'pending': echo 'bg-yellow-100 text-yellow-800'; break;
                                            case 'cancelled': echo 'bg-red-100 text-red-800'; break;
                                            default: echo 'bg-gray-100 text-gray-800';
                                        }
                                        ?>">
                                        <?php echo ucfirst($booking['status']); ?>
                                    </span>
                                </div>

                                <p class="text-sm text-gray-600 mb-2"><?php echo htmlspecialchars($booking['room_type']); ?> • <?php echo htmlspecialchars($booking['location']); ?></p>

                                <div class="text-xs text-gray-500">
                                    <?php echo date('M j', strtotime($booking['check_in'])); ?> - <?php echo date('M j, Y', strtotime($booking['check_out'])); ?>
                                </div>

                                <div class="text-sm font-semibold text-green-600 mt-1">
                                    ₱<?php echo number_format($booking['total_amount']); ?>
                                </div>
                            </div>
                        <?php endwhile; ?>
                    </div>
                <?php else: ?>
                    <div class="text-center py-8">
                        <i class="fas fa-calendar-times text-3xl text-gray-300 mb-4"></i>
                        <p class="text-gray-500 text-sm">No bookings found.</p>
                    </div>
                <?php endif; ?>

                <?php if (($stats['total_bookings'] ?? 0) > 5): ?>
                    <div class="mt-4 text-center">
                        <a href="/resort_booking_v2/admin/admin-reservations.php?user_id=<?php echo $user_id; ?>" class="text-orange-600 hover:text-orange-800 text-sm font-medium">
                            View all bookings →
                        </a>
                    </div>
                <?php endif; ?>
            </div>
        </div>
    </div>
</div>

<?php include '../includes/footer.php'; ?>


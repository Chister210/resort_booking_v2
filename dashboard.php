<?php
require_once 'config.php';

// Check if user is logged in
if (!is_logged_in()) {
    redirect('login.php');
}

$page_title = 'My Dashboard';
include 'includes/header.php';

$user_id = get_user_id();

// Get user statistics
$query = "SELECT
    COUNT(*) as total_bookings,
    COUNT(CASE WHEN status = 'confirmed' THEN 1 END) as confirmed_bookings,
    COUNT(CASE WHEN status = 'pending' THEN 1 END) as pending_bookings,
    COUNT(CASE WHEN status = 'cancelled' THEN 1 END) as cancelled_bookings
    FROM bookings WHERE user_id = ?";

$stmt = mysqli_prepare($conn, $query);
mysqli_stmt_bind_param($stmt, "i", $user_id);
mysqli_stmt_execute($stmt);
$stats_result = mysqli_stmt_get_result($stmt);
$stats = mysqli_fetch_assoc($stats_result);

// Get recent bookings
$recent_query = "SELECT b.*, r.room_type, res.name as resort_name, res.location
                 FROM bookings b
                 JOIN rooms r ON b.room_id = r.id
                 JOIN resorts res ON b.resort_id = res.id
                 WHERE b.user_id = ?
                 ORDER BY b.created_at DESC LIMIT 3";

$recent_stmt = mysqli_prepare($conn, $recent_query);
mysqli_stmt_bind_param($recent_stmt, "i", $user_id);
mysqli_stmt_execute($recent_stmt);
$recent_result = mysqli_stmt_get_result($recent_stmt);
?>

<div class="min-h-screen bg-gradient-to-br from-orange-50 via-white to-orange-50">
    <div class="max-w-6xl mx-auto px-4 py-8">
        <div class="mb-8">
            <h1 class="text-3xl md:text-4xl font-bold text-gray-900 mb-2">Welcome back, <?php echo htmlspecialchars(get_user_name()); ?>!</h1>
            <p class="text-lg text-gray-600">Here's an overview of your bookings and account activity.</p>
        </div>

        <!-- Statistics Cards -->
        <div class="grid grid-cols-1 md:grid-cols-4 gap-6 mb-8">
            <div class="bg-white rounded-2xl shadow-xl p-6">
                <div class="flex items-center">
                    <div class="bg-orange-100 p-3 rounded-xl">
                        <i class="fas fa-calendar-alt text-2xl text-orange-600"></i>
                    </div>
                    <div class="ml-4">
                        <p class="text-sm font-medium text-gray-600">Total Bookings</p>
                        <p class="text-2xl font-bold text-gray-900"><?php echo $stats['total_bookings']; ?></p>
                    </div>
                </div>
            </div>

            <div class="bg-white rounded-2xl shadow-xl p-6">
                <div class="flex items-center">
                    <div class="bg-green-100 p-3 rounded-xl">
                        <i class="fas fa-check-circle text-2xl text-green-600"></i>
                    </div>
                    <div class="ml-4">
                        <p class="text-sm font-medium text-gray-600">Confirmed</p>
                        <p class="text-2xl font-bold text-gray-900"><?php echo $stats['confirmed_bookings']; ?></p>
                    </div>
                </div>
            </div>

            <div class="bg-white rounded-2xl shadow-xl p-6">
                <div class="flex items-center">
                    <div class="bg-yellow-100 p-3 rounded-xl">
                        <i class="fas fa-clock text-2xl text-yellow-600"></i>
                    </div>
                    <div class="ml-4">
                        <p class="text-sm font-medium text-gray-600">Pending</p>
                        <p class="text-2xl font-bold text-gray-900"><?php echo $stats['pending_bookings']; ?></p>
                    </div>
                </div>
            </div>

            <div class="bg-white rounded-2xl shadow-xl p-6">
                <div class="flex items-center">
                    <div class="bg-red-100 p-3 rounded-xl">
                        <i class="fas fa-times-circle text-2xl text-red-600"></i>
                    </div>
                    <div class="ml-4">
                        <p class="text-sm font-medium text-gray-600">Cancelled</p>
                        <p class="text-2xl font-bold text-gray-900"><?php echo $stats['cancelled_bookings']; ?></p>
                    </div>
                </div>
            </div>
        </div>

        <!-- Quick Actions -->
        <div class="grid grid-cols-1 md:grid-cols-3 gap-6 mb-8">
            <a href="resort-details.php?id=1" class="bg-gradient-to-r from-orange-600 to-orange-700 hover:from-orange-700 hover:to-orange-800 text-white rounded-2xl shadow-xl p-6 transform hover:scale-105 transition-all duration-300">
                <div class="flex items-center mb-4">
                    <i class="fas fa-plus-circle text-3xl mb-2"></i>
                    <h3 class="text-xl font-bold ml-4">Make a Reservation</h3>
                </div>
                <p class="text-orange-100">Book your next resort stay</p>
            </a>

            <a href="my-bookings.php" class="bg-white rounded-2xl shadow-xl p-6 hover:shadow-2xl transition-all duration-300 transform hover:-translate-y-1">
                <div class="flex items-center mb-4">
                    <div class="bg-green-100 p-3 rounded-xl">
                        <i class="fas fa-list text-2xl text-green-600"></i>
                    </div>
                    <div class="ml-4">
                        <h3 class="text-lg font-bold text-gray-900">My Reservations</h3>
                        <p class="text-gray-600">View all your bookings</p>
                    </div>
                </div>
                <div class="text-green-600 font-semibold">View All →</div>
            </a>

            <a href="profile.php" class="bg-white rounded-2xl shadow-xl p-6 hover:shadow-2xl transition-all duration-300 transform hover:-translate-y-1">
                <div class="flex items-center mb-4">
                    <div class="bg-purple-100 p-3 rounded-xl">
                        <i class="fas fa-user-edit text-2xl text-purple-600"></i>
                    </div>
                    <div class="ml-4">
                        <h3 class="text-lg font-bold text-gray-900">Edit Profile</h3>
                        <p class="text-gray-600">Update your information</p>
                    </div>
                </div>
                <div class="text-purple-600 font-semibold">Edit Profile →</div>
            </a>
        </div>

        <!-- Recent Bookings -->
        <div class="bg-white rounded-2xl shadow-xl p-6">
            <div class="flex justify-between items-center mb-6">
                <h2 class="text-2xl font-bold text-gray-900">Recent Reservations</h2>
                <a href="my-bookings.php" class="text-orange-600 hover:text-orange-800 font-semibold">View All</a>
            </div>

            <?php if (mysqli_num_rows($recent_result) > 0): ?>
            <div class="space-y-4">
                <?php while ($booking = mysqli_fetch_assoc($recent_result)): ?>
                <div class="border border-gray-200 rounded-xl p-6 hover:border-orange-300 transition-colors">
                    <div class="flex justify-between items-start mb-4">
                        <div>
                            <h3 class="text-lg font-bold text-gray-900"><?php echo htmlspecialchars($booking['resort_name']); ?></h3>
                            <p class="text-gray-600"><?php echo htmlspecialchars($booking['location']); ?> • <?php echo htmlspecialchars($booking['room_type']); ?></p>
                        </div>
                        <span class="px-3 py-1 rounded-full text-sm font-medium <?php
                            echo $booking['status'] === 'confirmed' ? 'bg-green-100 text-green-800' :
                                 ($booking['status'] === 'pending' ? 'bg-yellow-100 text-yellow-800' : 'bg-red-100 text-red-800');
                        ?>">
                            <?php echo ucfirst($booking['status']); ?>
                        </span>
                    </div>

                    <div class="grid grid-cols-1 md:grid-cols-3 gap-4 mb-4">
                        <div class="flex items-center text-gray-600">
                            <i class="fas fa-calendar-check mr-2"></i>
                            <span><?php echo date('M j, Y', strtotime($booking['check_in'])); ?> - <?php echo date('M j, Y', strtotime($booking['check_out'])); ?></span>
                        </div>
                        <div class="flex items-center text-gray-600">
                            <i class="fas fa-users mr-2"></i>
                            <span><?php echo $booking['guests']; ?> guest<?php echo $booking['guests'] > 1 ? 's' : ''; ?></span>
                        </div>
                        <div class="flex items-center font-semibold text-gray-900">
                            <i class="fas fa-tag mr-2"></i>
                            <span>₱<?php echo number_format($booking['total_amount']); ?></span>
                        </div>
                    </div>

                    <div class="flex justify-between items-center">
                        <div class="text-sm text-gray-500">
                            Booked on <?php echo date('M j, Y', strtotime($booking['created_at'])); ?>
                        </div>
                        <a href="booking-confirmation.php?id=<?php echo $booking['id']; ?>" class="text-orange-600 hover:text-orange-800 font-semibold">View Details</a>
                    </div>
                </div>
                <?php endwhile; ?>
            </div>
            <?php else: ?>
            <div class="text-center py-12">
                <i class="fas fa-calendar-times text-6xl text-gray-300 mb-4"></i>
                <h3 class="text-xl font-semibold text-gray-600 mb-2">No reservations yet</h3>
                <p class="text-gray-500 mb-6">You haven't made any reservations yet. Start by booking your first resort stay!</p>
                <a href="resorts.php" class="inline-flex items-center bg-gradient-to-r from-orange-600 to-orange-700 hover:from-orange-700 hover:to-orange-800 text-white font-bold py-3 px-6 rounded-xl transition-all duration-300">
                    <i class="fas fa-search mr-2"></i>Browse Resorts
                </a>
            </div>
            <?php endif; ?>
        </div>
    </div>
</div>

<?php include 'includes/footer.php'; ?>



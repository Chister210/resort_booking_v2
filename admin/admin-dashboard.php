<?php
// Check if admin is logged in
require_once 'admin-config.php';

if (!is_admin_logged_in()) {
    redirect('admin-login.php');
}

$page_title = 'Admin Dashboard';
include 'admin-header.php';

// Get dashboard statistics
$query = "SELECT
    (SELECT COUNT(*) FROM users WHERE email != 'admin@dahicansurfresort.com') as total_guests,
    (SELECT COUNT(*) FROM bookings) as total_bookings,
    (SELECT COUNT(*) FROM bookings WHERE status = 'pending') as pending_bookings,
    (SELECT COUNT(*) FROM bookings WHERE status = 'confirmed') as confirmed_bookings,
    (SELECT COUNT(*) FROM rooms WHERE status = 'available') as available_rooms,
    (SELECT SUM(amount) FROM payments WHERE status = 'completed') as total_revenue";

$result = mysqli_query($conn, $query);
$stats = mysqli_fetch_assoc($result);
?>

<div class="min-h-screen bg-gradient-to-br from-orange-50 via-white to-orange-50">
    <div class="max-w-7xl mx-auto px-4 py-8">
        <div class="mb-8">
            <h1 class="text-3xl md:text-4xl font-bold text-gray-900 mb-2">Admin Dashboard</h1>
            <p class="text-lg text-gray-600">Welcome back, Administrator. Here's an overview of your Bahandi sa Baybayon Resort booking system.</p>
        </div>

        <!-- Statistics Cards -->
        <div class="grid grid-cols-1 md:grid-cols-2 lg:grid-cols-4 gap-6 mb-8">
            <div class="bg-white rounded-2xl shadow-xl p-6">
                <div class="flex items-center">
                    <div class="bg-orange-100 p-3 rounded-xl">
                        <i class="fas fa-users text-2xl text-orange-600"></i>
                    </div>
                    <div class="ml-4">
                        <p class="text-sm font-medium text-gray-600">Total Guests</p>
                        <p class="text-2xl font-bold text-gray-900"><?php echo $stats['total_guests']; ?></p>
                    </div>
                </div>
            </div>

            <div class="bg-white rounded-2xl shadow-xl p-6">
                <div class="flex items-center">
                    <div class="bg-green-100 p-3 rounded-xl">
                        <i class="fas fa-calendar-check text-2xl text-green-600"></i>
                    </div>
                    <div class="ml-4">
                        <p class="text-sm font-medium text-gray-600">Total Bookings</p>
                        <p class="text-2xl font-bold text-gray-900"><?php echo $stats['total_bookings']; ?></p>
                    </div>
                </div>
            </div>

            <div class="bg-white rounded-2xl shadow-xl p-6">
                <div class="flex items-center">
                    <div class="bg-yellow-100 p-3 rounded-xl">
                        <i class="fas fa-clock text-2xl text-yellow-600"></i>
                    </div>
                    <div class="ml-4">
                        <p class="text-sm font-medium text-gray-600">Pending Bookings</p>
                        <p class="text-2xl font-bold text-gray-900"><?php echo $stats['pending_bookings']; ?></p>
                    </div>
                </div>
            </div>

            <div class="bg-white rounded-2xl shadow-xl p-6">
                <div class="flex items-center">
                    <div class="bg-purple-100 p-3 rounded-xl">
                        <i class="fas fa-bed text-2xl text-purple-600"></i>
                    </div>
                    <div class="ml-4">
                        <p class="text-sm font-medium text-gray-600">Available Rooms</p>
                        <p class="text-2xl font-bold text-gray-900"><?php echo $stats['available_rooms']; ?></p>
                    </div>
                </div>
            </div>
        </div>

        <!-- Recent Bookings -->
        <div class="bg-white rounded-2xl shadow-xl p-6 mb-8">
            <h2 class="text-2xl font-bold text-gray-900 mb-6">Recent Bookings</h2>
            <div class="overflow-x-auto">
                <table class="w-full table-auto">
                    <thead>
                        <tr class="text-left border-b border-gray-200">
                            <th class="pb-3 font-semibold text-gray-900">Guest</th>
                            <th class="pb-3 font-semibold text-gray-900">Room</th>
                            <th class="pb-3 font-semibold text-gray-900">Check-in</th>
                            <th class="pb-3 font-semibold text-gray-900">Check-out</th>
                            <th class="pb-3 font-semibold text-gray-900">Status</th>
                            <th class="pb-3 font-semibold text-gray-900">Amount</th>
                        </tr>
                    </thead>
                    <tbody>
                        <?php
                        $recent_query = "SELECT b.*, u.name as guest_name, r.room_type, res.name as resort_name
                                       FROM bookings b
                                       JOIN users u ON b.user_id = u.id
                                       JOIN rooms r ON b.room_id = r.id
                                       JOIN resorts res ON b.resort_id = res.id
                                       ORDER BY b.created_at DESC LIMIT 5";
                        $recent_result = mysqli_query($conn, $recent_query);

                        while ($booking = mysqli_fetch_assoc($recent_result)):
                        ?>
                        <tr class="border-b border-gray-100">
                            <td class="py-3 text-gray-900"><?php echo htmlspecialchars($booking['guest_name']); ?></td>
                            <td class="py-3 text-gray-600"><?php echo htmlspecialchars($booking['room_type']); ?> at <?php echo htmlspecialchars($booking['resort_name']); ?></td>
                            <td class="py-3 text-gray-600"><?php echo date('M j, Y', strtotime($booking['check_in'])); ?></td>
                            <td class="py-3 text-gray-600"><?php echo date('M j, Y', strtotime($booking['check_out'])); ?></td>
                            <td class="py-3">
                                <span class="px-2 py-1 rounded-full text-xs font-medium <?php
                                    echo $booking['status'] === 'confirmed' ? 'bg-green-100 text-green-800' :
                                         ($booking['status'] === 'pending' ? 'bg-yellow-100 text-yellow-800' : 'bg-red-100 text-red-800');
                                ?>">
                                    <?php echo ucfirst($booking['status']); ?>
                                </span>
                            </td>
                            <td class="py-3 font-semibold text-gray-900">₱<?php echo number_format($booking['total_amount']); ?></td>
                        </tr>
                        <?php endwhile; ?>
                    </tbody>
                </table>
            </div>
        </div>

        <!-- Quick Actions -->
        <div class="grid grid-cols-1 md:grid-cols-2 lg:grid-cols-3 gap-6">
            <a href="admin-guests.php" class="bg-white rounded-2xl shadow-xl p-6 hover:shadow-2xl transition-all duration-300 transform hover:-translate-y-1">
                <div class="flex items-center mb-4">
                    <div class="bg-orange-100 p-3 rounded-xl">
                        <i class="fas fa-users text-2xl text-orange-600"></i>
                    </div>
                    <div class="ml-4">
                        <h3 class="text-lg font-bold text-gray-900">Manage Guests</h3>
                        <p class="text-gray-600">View and manage guest profiles</p>
                    </div>
                </div>
                <div class="text-orange-600 font-semibold">View Guests →</div>
            </a>

            <a href="admin-reservations.php" class="bg-white rounded-2xl shadow-xl p-6 hover:shadow-2xl transition-all duration-300 transform hover:-translate-y-1">
                <div class="flex items-center mb-4">
                    <div class="bg-green-100 p-3 rounded-xl">
                        <i class="fas fa-calendar-check text-2xl text-green-600"></i>
                    </div>
                    <div class="ml-4">
                        <h3 class="text-lg font-bold text-gray-900">Manage Reservations</h3>
                        <p class="text-gray-600">Approve and manage bookings</p>
                    </div>
                </div>
                <div class="text-green-600 font-semibold">View Reservations →</div>
            </a>

            <a href="admin-rooms.php" class="bg-white rounded-2xl shadow-xl p-6 hover:shadow-2xl transition-all duration-300 transform hover:-translate-y-1">
                <div class="flex items-center mb-4">
                    <div class="bg-purple-100 p-3 rounded-xl">
                        <i class="fas fa-bed text-2xl text-purple-600"></i>
                    </div>
                    <div class="ml-4">
                        <h3 class="text-lg font-bold text-gray-900">Room Management</h3>
                        <p class="text-gray-600">Update room availability and details</p>
                    </div>
                </div>
                <div class="text-purple-600 font-semibold">Manage Rooms →</div>
            </a>
        </div>
    </div>
</div>

<?php include '../includes/footer.php'; ?>


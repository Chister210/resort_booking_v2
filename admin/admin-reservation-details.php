<?php
// Check if user is admin
require_once 'admin-config.php';

if (!is_logged_in() || !is_admin()) {
    redirect('admin-login.php');
}

$page_title = 'Reservation Details';
include 'admin-header.php';

// Get booking ID from URL
$booking_id = isset($_GET['id']) ? (int)$_GET['id'] : 0;

if (!$booking_id) {
    echo '<div class="max-w-4xl mx-auto px-4 py-8 text-center"><h1 class="text-2xl font-bold text-red-600">Invalid booking ID</h1></div>';
    include '../includes/footer.php';
    exit;
}

// Get booking details
$query = "SELECT b.*, u.name as guest_name, u.email as guest_email, u.phone as guest_phone,
          r.room_type, r.capacity, res.name as resort_name, res.location,
          p.amount as payment_amount, p.payment_method, p.status as payment_status
          FROM bookings b
          JOIN users u ON b.user_id = u.id
          JOIN rooms r ON b.room_id = r.id
          JOIN resorts res ON b.resort_id = res.id
          LEFT JOIN payments p ON p.reservation_id = b.id
          WHERE b.id = ?";

$stmt = mysqli_prepare($conn, $query);
mysqli_stmt_bind_param($stmt, "i", $booking_id);
mysqli_stmt_execute($stmt);
$result = mysqli_stmt_get_result($stmt);
$booking = mysqli_fetch_assoc($result);

if (!$booking) {
    echo '<div class="max-w-4xl mx-auto px-4 py-8 text-center"><h1 class="text-2xl font-bold text-red-600">Booking not found</h1></div>';
    include '../includes/footer.php';
    exit;
}

// Handle status update
if ($_SERVER['REQUEST_METHOD'] === 'POST' && isset($_POST['update_status'])) {
    $status = sanitize($_POST['status']);

    $update_query = "UPDATE bookings SET status = ? WHERE id = ?";
    $update_stmt = mysqli_prepare($conn, $update_query);
    mysqli_stmt_bind_param($update_stmt, "si", $status, $booking_id);

    if (mysqli_stmt_execute($update_stmt)) {
        $_SESSION['success'] = 'Booking status updated successfully!';
        // Refresh booking data
        mysqli_stmt_execute($stmt);
        $result = mysqli_stmt_get_result($stmt);
        $booking = mysqli_fetch_assoc($result);
    } else {
        $_SESSION['error'] = 'Failed to update booking status.';
    }
}
?>

<div class="max-w-4xl mx-auto px-4 py-8">
    <div class="mb-8">
        <div class="flex items-center justify-between">
            <div>
                <h1 class="text-3xl font-bold text-gray-900">Reservation Details</h1>
                <p class="text-gray-600 mt-2">View and manage booking information</p>
            </div>
            <a href="/resort_booking_v2/admin/admin-reservations.php" class="bg-gray-600 text-white px-4 py-2 rounded-lg hover:bg-gray-700 transition-colors">
                <i class="fas fa-arrow-left mr-2"></i>Back to Reservations
            </a>
        </div>
    </div>

    <?php if (isset($_SESSION['success'])): ?>
        <div class="bg-green-100 border border-green-400 text-green-700 px-4 py-3 rounded mb-6">
            <i class="fas fa-check-circle mr-2"></i><?php echo $_SESSION['success']; unset($_SESSION['success']); ?>
        </div>
    <?php endif; ?>

    <?php if (isset($_SESSION['error'])): ?>
        <div class="bg-red-100 border border-red-400 text-red-700 px-4 py-3 rounded mb-6">
            <i class="fas fa-exclamation-circle mr-2"></i><?php echo $_SESSION['error']; unset($_SESSION['error']); ?>
        </div>
    <?php endif; ?>

    <div class="grid grid-cols-1 lg:grid-cols-3 gap-8">
        <!-- Booking Information -->
        <div class="lg:col-span-2">
            <div class="bg-white rounded-lg shadow-md p-6 mb-6">
                <h2 class="text-xl font-semibold text-gray-900 mb-6">Booking Information</h2>

                <div class="grid grid-cols-1 md:grid-cols-2 gap-6">
                    <div>
                        <label class="block text-sm font-medium text-gray-700 mb-2">Booking ID</label>
                        <p class="text-lg font-semibold text-gray-900">#<?php echo str_pad($booking['id'], 6, '0', STR_PAD_LEFT); ?></p>
                    </div>

                    <div>
                        <label class="block text-sm font-medium text-gray-700 mb-2">Status</label>
                        <span class="px-3 py-1 rounded-full text-sm font-medium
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

                    <div>
                        <label class="block text-sm font-medium text-gray-700 mb-2">Check-in</label>
                        <p class="text-lg font-semibold text-gray-900"><?php echo date('M j, Y', strtotime($booking['check_in'])); ?></p>
                        <p class="text-sm text-gray-600"><?php echo date('l', strtotime($booking['check_in'])); ?></p>
                    </div>

                    <div>
                        <label class="block text-sm font-medium text-gray-700 mb-2">Check-out</label>
                        <p class="text-lg font-semibold text-gray-900"><?php echo date('M j, Y', strtotime($booking['check_out'])); ?></p>
                        <p class="text-sm text-gray-600"><?php echo date('l', strtotime($booking['check_out'])); ?></p>
                    </div>

                    <div>
                        <label class="block text-sm font-medium text-gray-700 mb-2">Nights</label>
                        <p class="text-gray-900"><?php echo (strtotime($booking['check_out']) - strtotime($booking['check_in'])) / (60 * 60 * 24); ?> nights</p>
                    </div>

                    <div>
                        <label class="block text-sm font-medium text-gray-700 mb-2">Guests</label>
                        <p class="text-gray-900"><?php echo $booking['guests']; ?> guests</p>
                    </div>
                </div>

                <div class="mt-6">
                    <label class="block text-sm font-medium text-gray-700 mb-2">Total Amount</label>
                    <p class="text-3xl font-bold text-green-600">₱<?php echo number_format($booking['total_amount']); ?></p>
                </div>

                <?php if ($booking['special_requests']): ?>
                    <div class="mt-6">
                        <label class="block text-sm font-medium text-gray-700 mb-2">Special Requests</label>
                        <p class="text-gray-700 bg-gray-50 p-3 rounded"><?php echo htmlspecialchars($booking['special_requests']); ?></p>
                    </div>
                <?php endif; ?>
            </div>

            <!-- Guest Information -->
            <div class="bg-white rounded-lg shadow-md p-6">
                <h2 class="text-xl font-semibold text-gray-900 mb-6">Guest Information</h2>

                <div class="grid grid-cols-1 md:grid-cols-2 gap-6">
                    <div>
                        <label class="block text-sm font-medium text-gray-700 mb-2">Name</label>
                        <p class="text-gray-900"><?php echo htmlspecialchars($booking['guest_name']); ?></p>
                    </div>

                    <div>
                        <label class="block text-sm font-medium text-gray-700 mb-2">Email</label>
                        <p class="text-gray-900"><?php echo htmlspecialchars($booking['guest_email']); ?></p>
                    </div>

                    <div>
                        <label class="block text-sm font-medium text-gray-700 mb-2">Phone</label>
                        <p class="text-gray-900"><?php echo htmlspecialchars($booking['guest_phone'] ?? 'Not provided'); ?></p>
                    </div>

                    <div>
                        <label class="block text-sm font-medium text-gray-700 mb-2">Booking Date</label>
                        <p class="text-gray-900"><?php echo date('M j, Y g:i A', strtotime($booking['created_at'])); ?></p>
                    </div>
                </div>
            </div>
        </div>

        <!-- Room & Resort Information -->
        <div class="lg:col-span-1">
            <div class="bg-white rounded-lg shadow-md p-6 mb-6">
                <h2 class="text-xl font-semibold text-gray-900 mb-6">Room & Resort</h2>

                <div class="space-y-4">
                    <div>
                        <label class="block text-sm font-medium text-gray-700 mb-2">Resort</label>
                        <p class="font-semibold text-gray-900"><?php echo htmlspecialchars($booking['resort_name']); ?></p>
                        <p class="text-sm text-gray-600"><?php echo htmlspecialchars($booking['location']); ?></p>
                    </div>

                    <div>
                        <label class="block text-sm font-medium text-gray-700 mb-2">Room Type</label>
                        <p class="text-gray-900"><?php echo htmlspecialchars($booking['room_type']); ?></p>
                        <p class="text-sm text-gray-600">Capacity: <?php echo $booking['capacity']; ?> guests</p>
                    </div>
                </div>
            </div>

            <!-- Payment Information -->
            <div class="bg-white rounded-lg shadow-md p-6 mb-6">
                <h2 class="text-xl font-semibold text-gray-900 mb-6">Payment Information</h2>

                <?php if ($booking['payment_amount']): ?>
                    <div class="space-y-4">
                        <div>
                            <label class="block text-sm font-medium text-gray-700 mb-2">Amount Paid</label>
                            <p class="text-xl font-bold text-green-600">₱<?php echo number_format($booking['payment_amount']); ?></p>
                        </div>

                        <div>
                            <label class="block text-sm font-medium text-gray-700 mb-2">Payment Method</label>
                            <p class="text-gray-900"><?php echo htmlspecialchars($booking['payment_method'] ?? 'Not specified'); ?></p>
                        </div>

                        <div>
                            <label class="block text-sm font-medium text-gray-700 mb-2">Payment Status</label>
                            <span class="px-3 py-1 rounded-full text-sm font-medium
                                <?php echo $booking['payment_status'] === 'completed' ? 'bg-green-100 text-green-800' : 'bg-yellow-100 text-yellow-800'; ?>">
                                <?php echo ucfirst($booking['payment_status'] ?? 'pending'); ?>
                            </span>
                        </div>
                    </div>
                <?php else: ?>
                    <p class="text-gray-500">No payment information available.</p>
                <?php endif; ?>
            </div>

            <!-- Update Status -->
            <div class="bg-white rounded-lg shadow-md p-6">
                <h2 class="text-xl font-semibold text-gray-900 mb-6">Update Status</h2>

                <form method="POST">
                    <div class="mb-4">
                        <label for="status" class="block text-sm font-medium text-gray-700 mb-2">Booking Status</label>
                        <select id="status" name="status" class="w-full px-3 py-2 border border-gray-300 rounded-md focus:ring-2 focus:ring-orange-500 focus:border-transparent" required>
                            <option value="pending" <?php echo $booking['status'] === 'pending' ? 'selected' : ''; ?>>Pending</option>
                            <option value="confirmed" <?php echo $booking['status'] === 'confirmed' ? 'selected' : ''; ?>>Confirmed</option>
                            <option value="cancelled" <?php echo $booking['status'] === 'cancelled' ? 'selected' : ''; ?>>Cancelled</option>
                        </select>
                    </div>

                    <button type="submit" name="update_status" class="w-full bg-orange-600 text-white py-2 px-4 rounded-md hover:bg-orange-700 focus:ring-2 focus:ring-orange-500 focus:ring-offset-2 transition-colors">
                        <i class="fas fa-save mr-2"></i>Update Status
                    </button>
                </form>
            </div>
        </div>
    </div>
</div>

<?php include '../includes/footer.php'; ?>


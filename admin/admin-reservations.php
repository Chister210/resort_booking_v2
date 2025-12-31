<?php
// Check if user is admin
require_once 'admin-config.php';
require_once '../includes/notification_functions.php';

if (!is_logged_in() || !is_admin()) {
    redirect('admin-login.php');
}

// Handle reservation status updates
if ($_SERVER['REQUEST_METHOD'] === 'POST' && isset($_POST['update_status'])) {
    $booking_id = (int)$_POST['booking_id'];
    $status = sanitize($_POST['status']);

    // Get booking details before updating
    $booking_query = "SELECT b.*, u.name as guest_name FROM bookings b JOIN users u ON b.user_id = u.id WHERE b.id = ?";
    $booking_stmt = mysqli_prepare($conn, $booking_query);
    mysqli_stmt_bind_param($booking_stmt, "i", $booking_id);
    mysqli_stmt_execute($booking_stmt);
    $booking = mysqli_stmt_get_result($booking_stmt)->fetch_assoc();

    $update_query = "UPDATE bookings SET status = ? WHERE id = ?";
    $update_stmt = mysqli_prepare($conn, $update_query);
    mysqli_stmt_bind_param($update_stmt, "si", $status, $booking_id);
    mysqli_stmt_execute($update_stmt);

    // Create notification for user
    if ($booking) {
        $message = "Your booking for " . $booking['guest_name'] . " has been " . $status;
        add_notification($booking['user_id'], $message, $status === 'confirmed' ? 'success' : 'warning');
    }

    $_SESSION['success'] = 'Reservation status updated successfully!';
    redirect('/resort_booking_v2/admin/admin-reservations.php');
}

$page_title = 'Manage Reservations';
include 'admin-header.php';

// Get all reservations
$query = "SELECT b.*, u.name as guest_name, u.email as guest_email, u.phone as guest_phone,
          r.room_type, res.name as resort_name, res.location,
          p.status as payment_status, p.amount as payment_amount
          FROM bookings b
          JOIN users u ON b.user_id = u.id
          JOIN rooms r ON b.room_id = r.id
          JOIN resorts res ON b.resort_id = res.id
          LEFT JOIN payments p ON p.reservation_id = b.id
          ORDER BY b.created_at DESC";

$result = mysqli_query($conn, $query);
?>

<div class="min-h-screen bg-gradient-to-br from-orange-50 via-white to-orange-50">
    <div class="max-w-7xl mx-auto px-4 py-8">
        <div class="mb-8">
            <h1 class="text-3xl md:text-4xl font-bold text-gray-900 mb-2">Manage Reservations</h1>
            <p class="text-lg text-gray-600">View and manage all booking reservations.</p>
        </div>

        <div class="bg-white rounded-2xl shadow-xl overflow-hidden">
            <div class="p-6 border-b border-gray-200">
                <h2 class="text-xl font-bold text-gray-900">All Reservations</h2>
            </div>

            <div class="overflow-x-auto">
                <table class="w-full">
                    <thead class="bg-gray-50">
                        <tr>
                            <th class="px-6 py-4 text-left text-xs font-medium text-gray-500 uppercase tracking-wider">Guest</th>
                            <th class="px-6 py-4 text-left text-xs font-medium text-gray-500 uppercase tracking-wider">Resort & Room</th>
                            <th class="px-6 py-4 text-left text-xs font-medium text-gray-500 uppercase tracking-wider">Dates</th>
                            <th class="px-6 py-4 text-left text-xs font-medium text-gray-500 uppercase tracking-wider">Amount</th>
                            <th class="px-6 py-4 text-left text-xs font-medium text-gray-500 uppercase tracking-wider">Status</th>
                            <th class="px-6 py-4 text-left text-xs font-medium text-gray-500 uppercase tracking-wider">Actions</th>
                        </tr>
                    </thead>
                    <tbody class="bg-white divide-y divide-gray-200">
                        <?php while ($booking = mysqli_fetch_assoc($result)): ?>
                        <tr class="hover:bg-gray-50">
                            <td class="px-6 py-4 whitespace-nowrap">
                                <div class="text-sm font-medium text-gray-900"><?php echo htmlspecialchars($booking['guest_name']); ?></div>
                                <div class="text-sm text-gray-500"><?php echo htmlspecialchars($booking['guest_email']); ?></div>
                                <div class="text-sm text-gray-500"><?php echo htmlspecialchars($booking['guest_phone']); ?></div>
                            </td>
                            <td class="px-6 py-4 whitespace-nowrap">
                                <div class="text-sm font-medium text-gray-900"><?php echo htmlspecialchars($booking['resort_name']); ?></div>
                                <div class="text-sm text-gray-500"><?php echo htmlspecialchars($booking['location']); ?></div>
                                <div class="text-sm text-gray-500"><?php echo htmlspecialchars($booking['room_type']); ?> (<?php echo $booking['guests']; ?> guests)</div>
                            </td>
                            <td class="px-6 py-4 whitespace-nowrap">
                                <div class="text-sm text-gray-900">
                                    <i class="fas fa-calendar-check mr-1"></i>
                                    <?php echo date('M j', strtotime($booking['check_in'])); ?> - <?php echo date('M j, Y', strtotime($booking['check_out'])); ?>
                                </div>
                                <div class="text-sm text-gray-500"><?php echo (strtotime($booking['check_out']) - strtotime($booking['check_in'])) / (60 * 60 * 24); ?> nights</div>
                            </td>
                            <td class="px-6 py-4 whitespace-nowrap">
                                <div class="text-sm font-medium text-gray-900">₱<?php echo number_format($booking['total_amount']); ?></div>
                                <div class="text-sm text-gray-500">
                                    Payment: <span class="<?php echo $booking['payment_status'] === 'completed' ? 'text-green-600' : 'text-yellow-600'; ?>">
                                        <?php echo ucfirst($booking['payment_status'] ?: 'pending'); ?>
                                    </span>
                                </div>
                            </td>
                            <td class="px-6 py-4 whitespace-nowrap">
                                <span class="px-2 py-1 inline-flex text-xs leading-5 font-semibold rounded-full <?php
                                    echo $booking['status'] === 'confirmed' ? 'bg-green-100 text-green-800' :
                                         ($booking['status'] === 'pending' ? 'bg-yellow-100 text-yellow-800' : 'bg-red-100 text-red-800');
                                ?>">
                                    <?php echo ucfirst($booking['status']); ?>
                                </span>
                            </td>
                            <td class="px-6 py-4 whitespace-nowrap text-sm font-medium">
                                <div class="flex flex-col space-y-1">
                                    <?php if ($booking['status'] === 'pending'): ?>
                                    <form method="POST" class="inline">
                                        <input type="hidden" name="booking_id" value="<?php echo $booking['id']; ?>">
                                        <input type="hidden" name="status" value="confirmed">
                                        <button type="submit" name="update_status" class="text-green-600 hover:text-green-900 text-sm">Approve</button>
                                    </form>
                                    <?php endif; ?>
                                    <a href="admin-reservation-details.php?id=<?php echo $booking['id']; ?>" class="text-orange-600 hover:text-orange-900 text-sm">View Details</a>
                                    <?php if ($booking['status'] !== 'cancelled'): ?>
                                    <form method="POST" class="inline">
                                        <input type="hidden" name="booking_id" value="<?php echo $booking['id']; ?>">
                                        <input type="hidden" name="status" value="cancelled">
                                        <button type="submit" name="update_status" onclick="return confirm('Are you sure you want to cancel this reservation?')" class="text-red-600 hover:text-red-900 text-sm">Cancel</button>
                                    </form>
                                    <?php endif; ?>
                                </div>
                            </td>
                        </tr>
                        <?php endwhile; ?>
                    </tbody>
                </table>
            </div>

            <?php if (mysqli_num_rows($result) == 0): ?>
            <div class="text-center py-12">
                <i class="fas fa-calendar-times text-6xl text-gray-300 mb-4"></i>
                <h3 class="text-xl font-semibold text-gray-600 mb-2">No reservations found</h3>
                <p class="text-gray-500">No booking reservations have been made yet.</p>
            </div>
            <?php endif; ?>
        </div>
    </div>
</div>

<?php include '../includes/footer.php'; ?>


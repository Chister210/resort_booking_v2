<?php
// Check if user is admin
require_once 'admin-config.php';

if (!is_logged_in() || !is_admin()) {
    redirect('admin-login.php');
}

$page_title = 'Room Details';
include 'admin-header.php';

// Get room ID from URL
$room_id = isset($_GET['id']) ? (int)$_GET['id'] : 0;

if (!$room_id) {
    echo '<div class="max-w-4xl mx-auto px-4 py-8 text-center"><h1 class="text-2xl font-bold text-red-600">Invalid room ID</h1></div>';
    include '../includes/footer.php';
    exit;
}

// Get room details
$query = "SELECT r.*, res.name as resort_name, res.location
          FROM rooms r
          JOIN resorts res ON r.resort_id = res.id
          WHERE r.id = ?";

$stmt = mysqli_prepare($conn, $query);
mysqli_stmt_bind_param($stmt, "i", $room_id);
mysqli_stmt_execute($stmt);
$result = mysqli_stmt_get_result($stmt);
$room = mysqli_fetch_assoc($result);

if (!$room) {
    echo '<div class="max-w-4xl mx-auto px-4 py-8 text-center"><h1 class="text-2xl font-bold text-red-600">Room not found</h1></div>';
    include '../includes/footer.php';
    exit;
}

// Handle room update
if ($_SERVER['REQUEST_METHOD'] === 'POST' && isset($_POST['update_room'])) {
    $price_per_night = (float)$_POST['price_per_night'];
    $status = sanitize($_POST['status']);

    $update_query = "UPDATE rooms SET price_per_night = ?, status = ? WHERE id = ?";
    $update_stmt = mysqli_prepare($conn, $update_query);
    mysqli_stmt_bind_param($update_stmt, "dsi", $price_per_night, $status, $room_id);

    if (mysqli_stmt_execute($update_stmt)) {
        $_SESSION['success'] = 'Room updated successfully!';
        // Refresh room data
        mysqli_stmt_execute($stmt);
        $result = mysqli_stmt_get_result($stmt);
        $room = mysqli_fetch_assoc($result);
    } else {
        $_SESSION['error'] = 'Failed to update room.';
    }
}
?>

<div class="max-w-4xl mx-auto px-4 py-8">
    <div class="mb-8">
        <div class="flex items-center justify-between">
            <div>
                <h1 class="text-3xl font-bold text-gray-900">Room Details</h1>
                <p class="text-gray-600 mt-2">Manage room information and settings</p>
            </div>
            <a href="/resort_booking_v2/admin/admin-rooms.php" class="bg-gray-600 text-white px-4 py-2 rounded-lg hover:bg-gray-700 transition-colors">
                <i class="fas fa-arrow-left mr-2"></i>Back to Rooms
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
        <!-- Room Information -->
        <div class="lg:col-span-2">
            <div class="bg-white rounded-lg shadow-md p-6">
                <h2 class="text-xl font-semibold text-gray-900 mb-6">Room Information</h2>

                <div class="grid grid-cols-1 md:grid-cols-2 gap-6">
                    <div>
                        <label class="block text-sm font-medium text-gray-700 mb-2">Room ID</label>
                        <p class="text-lg font-semibold text-gray-900">#<?php echo str_pad($room['id'], 4, '0', STR_PAD_LEFT); ?></p>
                    </div>

                    <div>
                        <label class="block text-sm font-medium text-gray-700 mb-2">Room Type</label>
                        <p class="text-lg font-semibold text-gray-900"><?php echo htmlspecialchars($room['room_type']); ?></p>
                    </div>

                    <div>
                        <label class="block text-sm font-medium text-gray-700 mb-2">Resort</label>
                        <p class="text-gray-900"><?php echo htmlspecialchars($room['resort_name']); ?></p>
                        <p class="text-sm text-gray-600"><?php echo htmlspecialchars($room['location']); ?></p>
                    </div>

                    <div>
                        <label class="block text-sm font-medium text-gray-700 mb-2">Capacity</label>
                        <p class="text-gray-900"><?php echo $room['capacity']; ?> guests</p>
                    </div>

                    <div>
                        <label class="block text-sm font-medium text-gray-700 mb-2">Price per Night</label>
                        <p class="text-2xl font-bold text-green-600">₱<?php echo number_format($room['price_per_night'], 2); ?></p>
                    </div>

                    <div>
                        <label class="block text-sm font-medium text-gray-700 mb-2">Status</label>
                        <span class="px-3 py-1 rounded-full text-sm font-medium
                            <?php echo $room['status'] === 'available' ? 'bg-green-100 text-green-800' : 'bg-red-100 text-red-800'; ?>">
                            <?php echo ucfirst($room['status']); ?>
                        </span>
                    </div>
                </div>

                <div class="mt-6">
                    <label class="block text-sm font-medium text-gray-700 mb-2">Description</label>
                    <p class="text-gray-700"><?php echo htmlspecialchars($room['description'] ?? 'No description available.'); ?></p>
                </div>

                <div class="mt-6">
                    <label class="block text-sm font-medium text-gray-700 mb-2">Amenities</label>
                    <p class="text-gray-700"><?php echo htmlspecialchars($room['amenities'] ?? 'No amenities listed.'); ?></p>
                </div>
            </div>
        </div>

        <!-- Edit Room -->
        <div class="lg:col-span-1">
            <div class="bg-white rounded-lg shadow-md p-6">
                <h2 class="text-xl font-semibold text-gray-900 mb-6">Edit Room</h2>

                <form method="POST">
                    <div class="mb-4">
                        <label for="price_per_night" class="block text-sm font-medium text-gray-700 mb-2">Price per Night (₱)</label>
                        <input type="number" id="price_per_night" name="price_per_night" step="0.01" min="0"
                               value="<?php echo $room['price_per_night']; ?>"
                               class="w-full px-3 py-2 border border-gray-300 rounded-md focus:ring-2 focus:ring-orange-500 focus:border-transparent" required>
                    </div>

                    <div class="mb-6">
                        <label for="status" class="block text-sm font-medium text-gray-700 mb-2">Status</label>
                        <select id="status" name="status" class="w-full px-3 py-2 border border-gray-300 rounded-md focus:ring-2 focus:ring-orange-500 focus:border-transparent" required>
                            <option value="available" <?php echo $room['status'] === 'available' ? 'selected' : ''; ?>>Available</option>
                            <option value="booked" <?php echo $room['status'] === 'booked' ? 'selected' : ''; ?>>Booked</option>
                        </select>
                    </div>

                    <button type="submit" name="update_room" class="w-full bg-orange-600 text-white py-2 px-4 rounded-md hover:bg-orange-700 focus:ring-2 focus:ring-orange-500 focus:ring-offset-2 transition-colors">
                        <i class="fas fa-save mr-2"></i>Update Room
                    </button>
                </form>
            </div>
        </div>
    </div>

    <!-- Recent Bookings for this Room -->
    <div class="mt-8">
        <div class="bg-white rounded-lg shadow-md p-6">
            <h2 class="text-xl font-semibold text-gray-900 mb-6">Recent Bookings</h2>

            <?php
            $bookings_query = "SELECT b.*, u.name as guest_name, b.check_in, b.check_out, b.total_amount, b.status
                              FROM bookings b
                              JOIN users u ON b.user_id = u.id
                              WHERE b.room_id = ?
                              ORDER BY b.created_at DESC LIMIT 5";

            $bookings_stmt = mysqli_prepare($conn, $bookings_query);
            mysqli_stmt_bind_param($bookings_stmt, "i", $room_id);
            mysqli_stmt_execute($bookings_stmt);
            $bookings_result = mysqli_stmt_get_result($bookings_stmt);
            ?>

            <?php if (mysqli_num_rows($bookings_result) > 0): ?>
                <div class="overflow-x-auto">
                    <table class="w-full table-auto">
                        <thead>
                            <tr class="text-left border-b border-gray-200">
                                <th class="pb-3 font-semibold text-gray-900">Guest</th>
                                <th class="pb-3 font-semibold text-gray-900">Check-in</th>
                                <th class="pb-3 font-semibold text-gray-900">Check-out</th>
                                <th class="pb-3 font-semibold text-gray-900">Amount</th>
                                <th class="pb-3 font-semibold text-gray-900">Status</th>
                            </tr>
                        </thead>
                        <tbody>
                            <?php while ($booking = mysqli_fetch_assoc($bookings_result)): ?>
                                <tr class="border-b border-gray-100">
                                    <td class="py-3 text-gray-900"><?php echo htmlspecialchars($booking['guest_name']); ?></td>
                                    <td class="py-3 text-gray-600"><?php echo date('M j, Y', strtotime($booking['check_in'])); ?></td>
                                    <td class="py-3 text-gray-600"><?php echo date('M j, Y', strtotime($booking['check_out'])); ?></td>
                                    <td class="py-3 font-semibold text-gray-900">₱<?php echo number_format($booking['total_amount']); ?></td>
                                    <td class="py-3">
                                        <span class="px-2 py-1 rounded-full text-xs font-medium <?php
                                            echo $booking['status'] === 'confirmed' ? 'bg-green-100 text-green-800' :
                                                 ($booking['status'] === 'pending' ? 'bg-yellow-100 text-yellow-800' : 'bg-red-100 text-red-800');
                                        ?>">
                                            <?php echo ucfirst($booking['status']); ?>
                                        </span>
                                    </td>
                                </tr>
                            <?php endwhile; ?>
                        </tbody>
                    </table>
                </div>
            <?php else: ?>
                <div class="text-center py-8">
                    <i class="fas fa-calendar-times text-4xl text-gray-300 mb-4"></i>
                    <p class="text-gray-500">No bookings found for this room.</p>
                </div>
            <?php endif; ?>
        </div>
    </div>
</div>

<?php include '../includes/footer.php'; ?>


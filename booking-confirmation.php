<?php
require_once 'config.php';

// Check if user is logged in
if (!is_logged_in()) {
    redirect('login.php');
}

$page_title = 'Booking Confirmed';
include 'includes/header.php';

$id = isset($_GET['id']) ? (int)$_GET['id'] : 0;

// Get booking details
$user_id = get_user_id();
$query = "SELECT b.*, r.name as resort_name, r.location, rm.room_type
          FROM bookings b
          JOIN resorts r ON b.resort_id = r.id
          JOIN rooms rm ON b.room_id = rm.id
          WHERE b.id = ? AND b.user_id = ?";

$stmt = mysqli_prepare($conn, $query);
mysqli_stmt_bind_param($stmt, "ii", $id, $user_id);
mysqli_stmt_execute($stmt);
$result = mysqli_stmt_get_result($stmt);
$booking = mysqli_fetch_assoc($result);

if (!$booking) {
    echo '<div class="max-w-4xl mx-auto px-4 py-8 text-center"><h1 class="text-2xl font-bold text-red-600">Booking not found</h1></div>';
    include 'includes/footer.php';
    exit;
}
?>

<div class="max-w-4xl mx-auto px-4 py-8">
    <!-- Success Message -->
    <div class="bg-green-50 border border-green-200 rounded-lg p-6 mb-8">
        <div class="flex items-center">
            <i class="fas fa-check-circle text-green-500 text-2xl mr-3"></i>
            <div>
                <h2 class="text-xl font-semibold text-green-800">Booking Confirmed!</h2>
                <p class="text-green-700">Your reservation has been successfully created.</p>
            </div>
        </div>
    </div>

    <!-- Booking Details -->
    <div class="bg-white rounded-lg shadow-md p-6">
        <h3 class="text-2xl font-semibold mb-6">Booking Details</h3>

        <div class="grid grid-cols-1 md:grid-cols-2 gap-6">
            <div>
                <h4 class="font-semibold text-gray-800 mb-3">Reservation Information</h4>
                <div class="space-y-2 text-sm">
                    <div class="flex justify-between">
                        <span class="text-gray-600">Booking ID:</span>
                        <span class="font-medium">#<?php echo str_pad($booking['id'], 6, '0', STR_PAD_LEFT); ?></span>
                    </div>
                    <div class="flex justify-between">
                        <span class="text-gray-600">Status:</span>
                        <span class="font-medium text-green-600"><?php echo ucfirst($booking['status']); ?></span>
                    </div>
                    <div class="flex justify-between">
                        <span class="text-gray-600">Created:</span>
                        <span class="font-medium"><?php echo date('M j, Y g:i A', strtotime($booking['created_at'])); ?></span>
                    </div>
                </div>
            </div>

            <div>
                <h4 class="font-semibold text-gray-800 mb-3">Stay Details</h4>
                <div class="space-y-2 text-sm">
                    <div><span class="text-gray-600">Resort:</span> <span class="font-medium"><?php echo htmlspecialchars($booking['resort_name']); ?></span></div>
                    <div><span class="text-gray-600">Location:</span> <span class="font-medium"><?php echo htmlspecialchars($booking['location']); ?></span></div>
                    <div><span class="text-gray-600">Room:</span> <span class="font-medium"><?php echo htmlspecialchars($booking['room_type']); ?></span></div>
                    <div><span class="text-gray-600">Guests:</span> <span class="font-medium"><?php echo $booking['guests']; ?></span></div>
                </div>
            </div>
        </div>

        <div class="border-t mt-6 pt-6">
            <div class="grid grid-cols-1 md:grid-cols-3 gap-6">
                <div>
                    <h4 class="font-semibold text-gray-800 mb-2">Check-in</h4>
                    <p class="text-2xl font-bold text-orange-600"><?php echo date('M j', strtotime($booking['check_in'])); ?></p>
                    <p class="text-sm text-gray-600"><?php echo date('l, Y', strtotime($booking['check_in'])); ?></p>
                </div>

                <div>
                    <h4 class="font-semibold text-gray-800 mb-2">Check-out</h4>
                    <p class="text-2xl font-bold text-orange-600"><?php echo date('M j', strtotime($booking['check_out'])); ?></p>
                    <p class="text-sm text-gray-600"><?php echo date('l, Y', strtotime($booking['check_out'])); ?></p>
                </div>

                <div>
                    <h4 class="font-semibold text-gray-800 mb-2">Total Amount</h4>
                    <p class="text-2xl font-bold text-green-600">₱<?php echo number_format($booking['total_amount']); ?></p>
                    <p class="text-sm text-gray-600"><?php echo (strtotime($booking['check_out']) - strtotime($booking['check_in'])) / (60 * 60 * 24); ?> nights</p>
                </div>
            </div>
        </div>

        <?php if ($booking['special_requests']): ?>
        <div class="border-t mt-6 pt-6">
            <h4 class="font-semibold text-gray-800 mb-2">Special Requests</h4>
            <p class="text-gray-700 bg-gray-50 p-3 rounded"><?php echo htmlspecialchars($booking['special_requests']); ?></p>
        </div>
        <?php endif; ?>
    </div>

    <!-- Action Buttons -->
    <div class="flex flex-col sm:flex-row gap-4 mt-8">
        <a href="download-schedule.php?id=<?php echo $booking['id']; ?>" class="btn-primary text-center">
            <i class="fas fa-download mr-2"></i>Download Schedule
        </a>
        <?php if ($booking['status'] === 'pending'): ?>
        <a href="make-payment.php?id=<?php echo $booking['id']; ?>" class="bg-orange-600 hover:bg-orange-700 text-white px-6 py-3 rounded-lg text-center transition duration-200">
            <i class="fas fa-credit-card mr-2"></i>Complete Payment
        </a>
        <?php endif; ?>
        <a href="my-bookings.php" class="btn-secondary text-center">
            <i class="fas fa-list mr-2"></i>View All My Bookings
        </a>
        <a href="index.php" class="btn-secondary text-center">
            <i class="fas fa-home mr-2"></i>Back to Home
        </a>
    </div>

    <!-- Important Notes -->
    <div class="bg-orange-50 border border-orange-200 rounded-lg p-6 mt-8">
        <h4 class="font-semibold text-orange-800 mb-3"><i class="fas fa-info-circle mr-2"></i>Important Information</h4>
        <ul class="text-orange-700 text-sm space-y-1">
            <li>• Please arrive at check-in time (2:00 PM) on your arrival date</li>
            <li>• Check-out time is 12:00 PM on your departure date</li>
            <li>• Bring a valid ID and booking confirmation when checking in</li>
            <?php if ($booking['status'] === 'pending'): ?>
            <li>• <strong>Payment Required:</strong> Please complete your payment to confirm your booking</li>
            <?php else: ?>
            <li>• Payment will be collected upon check-in</li>
            <?php endif; ?>
            <li>• Contact the resort directly for any changes or cancellations</li>
        </ul>
    </div>
</div>

<?php include 'includes/footer.php'; ?>



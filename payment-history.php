<?php
require_once 'config.php';

// Check if user is logged in
if (!is_logged_in()) {
    redirect('login.php');
}

$page_title = 'Payment History';
include 'includes/header.php';

$user_id = get_user_id();

// Get payment history
$query = "SELECT p.*, b.check_in, b.check_out, b.guests, b.status as booking_status,
          r.room_type, res.name as resort_name, res.location
          FROM payments p
          JOIN bookings b ON p.reservation_id = b.id
          JOIN rooms r ON b.room_id = r.id
          JOIN resorts res ON b.resort_id = res.id
          WHERE b.user_id = ?
          ORDER BY p.created_at DESC";

$stmt = mysqli_prepare($conn, $query);
mysqli_stmt_bind_param($stmt, "i", $user_id);
mysqli_stmt_execute($stmt);
$result = mysqli_stmt_get_result($stmt);
?>

<div class="min-h-screen bg-gradient-to-br from-orange-50 via-white to-orange-50">
    <div class="max-w-6xl mx-auto px-4 py-8">
        <div class="mb-8">
            <h1 class="text-3xl md:text-4xl font-bold text-gray-900 mb-2">Payment History</h1>
            <p class="text-lg text-gray-600">View all your payment transactions and booking details.</p>
        </div>

        <div class="bg-white rounded-2xl shadow-xl overflow-hidden">
            <div class="p-6 border-b border-gray-200">
                <h2 class="text-xl font-bold text-gray-900">Transaction History</h2>
            </div>

            <?php if (mysqli_num_rows($result) > 0): ?>
            <div class="divide-y divide-gray-200">
                <?php while ($payment = mysqli_fetch_assoc($result)): ?>
                <div class="p-6 hover:bg-gray-50 transition-colors">
                    <div class="flex justify-between items-start mb-4">
                        <div class="flex-1">
                            <h3 class="text-lg font-bold text-gray-900 mb-1"><?php echo htmlspecialchars($payment['resort_name']); ?></h3>
                            <p class="text-gray-600 mb-2"><?php echo htmlspecialchars($payment['location']); ?> • <?php echo htmlspecialchars($payment['room_type']); ?> • <?php echo $payment['guests']; ?> guest<?php echo $payment['guests'] > 1 ? 's' : ''; ?></p>
                            <div class="flex items-center space-x-4 text-sm text-gray-500">
                                <span><i class="fas fa-calendar-check mr-1"></i><?php echo date('M j, Y', strtotime($payment['check_in'])); ?> - <?php echo date('M j, Y', strtotime($payment['check_out'])); ?></span>
                                <span><i class="fas fa-clock mr-1"></i><?php echo date('M j, Y', strtotime($payment['created_at'])); ?></span>
                            </div>
                        </div>
                        <div class="text-right">
                            <div class="text-2xl font-bold text-gray-900 mb-1">₱<?php echo number_format($payment['amount']); ?></div>
                            <span class="px-3 py-1 rounded-full text-sm font-medium <?php
                                echo $payment['status'] === 'completed' ? 'bg-green-100 text-green-800' :
                                     ($payment['status'] === 'pending' ? 'bg-yellow-100 text-yellow-800' : 'bg-red-100 text-red-800');
                            ?>">
                                <?php echo ucfirst($payment['status']); ?>
                            </span>
                            <?php if ($payment['transaction_reference']): ?>
                            <div class="text-xs text-gray-500 mt-1">Ref: <?php echo htmlspecialchars(substr($payment['transaction_reference'], 0, 12)); ?><?php echo strlen($payment['transaction_reference']) > 12 ? '...' : ''; ?></div>
                            <?php endif; ?>
                        </div>
                    </div>

                    <div class="flex justify-between items-center">
                        <div class="flex items-center space-x-4">
                            <span class="text-sm text-gray-600">
                                <i class="fas fa-credit-card mr-1"></i>
                                <?php echo ucfirst(str_replace('_', ' ', $payment['payment_method'])); ?>
                            </span>
                            <span class="text-sm text-gray-600">
                                Booking: <span class="<?php
                                    echo $payment['booking_status'] === 'confirmed' ? 'text-green-600' :
                                         ($payment['booking_status'] === 'pending' ? 'text-yellow-600' : 'text-red-600');
                                ?>"><?php echo ucfirst($payment['booking_status']); ?></span>
                            </span>
                        </div>
                        <div class="flex space-x-2">
                            <a href="booking-confirmation.php?id=<?php echo $payment['reservation_id']; ?>" class="text-orange-600 hover:text-orange-800 text-sm font-semibold">View Booking</a>
                            <a href="payment-details.php?id=<?php echo $payment['id']; ?>" class="text-purple-600 hover:text-purple-800 text-sm font-semibold">View Details</a>
                            <?php if ($payment['status'] === 'pending'): ?>
                            <a href="make-payment.php?id=<?php echo $payment['reservation_id']; ?>" class="text-green-600 hover:text-green-800 text-sm font-semibold">Complete Payment</a>
                            <?php endif; ?>
                        </div>
                    </div>
                </div>
                <?php endwhile; ?>
            </div>
            <?php else: ?>
            <div class="text-center py-12">
                <i class="fas fa-credit-card text-6xl text-gray-300 mb-4"></i>
                <h3 class="text-xl font-semibold text-gray-600 mb-2">No payment history</h3>
                <p class="text-gray-500 mb-6">You haven't made any payments yet. Your transaction history will appear here once you complete bookings.</p>
                <a href="resorts.php" class="inline-flex items-center bg-gradient-to-r from-orange-600 to-orange-700 hover:from-orange-700 hover:to-orange-800 text-white font-bold py-3 px-6 rounded-xl transition-all duration-300">
                    <i class="fas fa-search mr-2"></i>Start Booking
                </a>
            </div>
            <?php endif; ?>
        </div>

        <!-- Payment Summary -->
        <?php if (mysqli_num_rows($result) > 0): ?>
        <div class="mt-8 grid grid-cols-1 md:grid-cols-3 gap-6">
            <?php
            mysqli_data_seek($result, 0); // Reset result pointer
            $total_paid = 0;
            $pending_payments = 0;
            $completed_payments = 0;

            while ($payment = mysqli_fetch_assoc($result)) {
                $total_paid += $payment['amount'];
                if ($payment['status'] === 'completed') {
                    $completed_payments++;
                } elseif ($payment['status'] === 'pending') {
                    $pending_payments++;
                }
            }
            ?>

            <div class="bg-white rounded-2xl shadow-xl p-6">
                <div class="flex items-center">
                    <div class="bg-orange-100 p-3 rounded-xl">
                        <i class="fas fa-dollar-sign text-2xl text-orange-600"></i>
                    </div>
                    <div class="ml-4">
                        <p class="text-sm font-medium text-gray-600">Total Paid</p>
                        <p class="text-2xl font-bold text-gray-900">₱<?php echo number_format($total_paid); ?></p>
                    </div>
                </div>
            </div>

            <div class="bg-white rounded-2xl shadow-xl p-6">
                <div class="flex items-center">
                    <div class="bg-green-100 p-3 rounded-xl">
                        <i class="fas fa-check-circle text-2xl text-green-600"></i>
                    </div>
                    <div class="ml-4">
                        <p class="text-sm font-medium text-gray-600">Completed</p>
                        <p class="text-2xl font-bold text-gray-900"><?php echo $completed_payments; ?></p>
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
                        <p class="text-2xl font-bold text-gray-900"><?php echo $pending_payments; ?></p>
                    </div>
                </div>
            </div>
        </div>
        <?php endif; ?>
    </div>
</div>

<?php include 'includes/footer.php'; ?>



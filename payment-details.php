<?php
require_once 'config.php';

// Check if user is logged in
if (!is_logged_in()) {
    redirect('login.php');
}

$page_title = 'Payment Details';
include 'includes/header.php';

$payment_id = isset($_GET['id']) ? (int)$_GET['id'] : 0;
$user_id = get_user_id();

// Get payment details with booking information
$query = "SELECT p.*, b.check_in, b.check_out, b.guests, b.status as booking_status, b.special_requests,
          r.name as resort_name, r.location, r.description, rm.room_type, rm.capacity,
          u.name as user_name, u.email as user_email, u.phone as user_phone
          FROM payments p
          JOIN bookings b ON p.reservation_id = b.id
          JOIN resorts r ON b.resort_id = r.id
          JOIN rooms rm ON b.room_id = rm.id
          JOIN users u ON b.user_id = u.id
          WHERE p.id = ? AND b.user_id = ?";

$stmt = mysqli_prepare($conn, $query);
mysqli_stmt_bind_param($stmt, "ii", $payment_id, $user_id);
mysqli_stmt_execute($stmt);
$result = mysqli_stmt_get_result($stmt);
$payment = mysqli_fetch_assoc($result);

if (!$payment) {
    echo '<div class="max-w-4xl mx-auto px-4 py-8 text-center"><h1 class="text-2xl font-bold text-red-600">Payment not found</h1></div>';
    include 'includes/footer.php';
    exit;
}

// Calculate additional details
$nights = (strtotime($payment['check_out']) - strtotime($payment['check_in'])) / (60 * 60 * 24);
$subtotal = $payment['amount'];
$tax_rate = 0.12; // 12% VAT
$tax_amount = $subtotal * $tax_rate;
$total_amount = $subtotal + $tax_amount;
?>

<div class="min-h-screen bg-gradient-to-br from-orange-50 via-white to-orange-50">
    <div class="max-w-4xl mx-auto px-4 py-8">
        <div class="mb-8">
            <div class="flex items-center justify-between">
                <div>
                    <h1 class="text-3xl md:text-4xl font-bold text-gray-900 mb-2">Payment Details</h1>
                    <p class="text-lg text-gray-600">Complete transaction information</p>
                </div>
                <a href="payment-history.php" class="bg-gray-600 text-white px-4 py-2 rounded-lg hover:bg-gray-700 transition-colors">
                    <i class="fas fa-arrow-left mr-2"></i>Back to History
                </a>
            </div>
        </div>

        <!-- Payment Status Banner -->
        <div class="mb-8 <?php
            echo $payment['status'] === 'completed' ? 'bg-green-50 border-green-200' :
                 ($payment['status'] === 'pending' ? 'bg-yellow-50 border-yellow-200' : 'bg-red-50 border-red-200');
        ?> border rounded-lg p-6">
            <div class="flex items-center">
                <i class="fas <?php
                    echo $payment['status'] === 'completed' ? 'fa-check-circle text-green-500' :
                         ($payment['status'] === 'pending' ? 'fa-clock text-yellow-500' : 'fa-times-circle text-red-500');
                ?> text-3xl mr-4"></i>
                <div>
                    <h2 class="text-xl font-bold <?php
                        echo $payment['status'] === 'completed' ? 'text-green-800' :
                             ($payment['status'] === 'pending' ? 'text-yellow-800' : 'text-red-800');
                    ?>">
                        Payment <?php echo ucfirst($payment['status']); ?>
                    </h2>
                    <p class="<?php
                        echo $payment['status'] === 'completed' ? 'text-green-700' :
                             ($payment['status'] === 'pending' ? 'text-yellow-700' : 'text-red-700');
                    ?>">
                        <?php
                        if ($payment['status'] === 'completed') {
                            echo 'Your payment has been successfully processed.';
                        } elseif ($payment['status'] === 'pending') {
                            echo 'Your payment is being processed. Please allow 1-2 business days for bank transfers.';
                        } else {
                            echo 'Your payment could not be processed. Please try again or contact support.';
                        }
                        ?>
                    </p>
                </div>
            </div>
        </div>

        <div class="grid grid-cols-1 lg:grid-cols-2 gap-8">
            <!-- Transaction Information -->
            <div class="bg-white rounded-2xl shadow-xl p-6">
                <h2 class="text-xl font-bold text-gray-900 mb-6 flex items-center">
                    <i class="fas fa-receipt text-orange-600 mr-3"></i>
                    Transaction Information
                </h2>

                <div class="space-y-4">
                    <div class="bg-gray-50 rounded-lg p-4">
                        <div class="flex justify-between items-center mb-2">
                            <span class="text-sm text-gray-600">Transaction ID:</span>
                            <span class="font-mono text-sm font-semibold text-gray-900"><?php echo htmlspecialchars($payment['id']); ?></span>
                        </div>
                        <?php if ($payment['transaction_reference']): ?>
                        <div class="flex justify-between items-center mb-2">
                            <span class="text-sm text-gray-600">Reference:</span>
                            <span class="font-mono text-sm font-semibold text-gray-900"><?php echo htmlspecialchars($payment['transaction_reference']); ?></span>
                        </div>
                        <?php endif; ?>
                        <div class="flex justify-between items-center mb-2">
                            <span class="text-sm text-gray-600">Payment Method:</span>
                            <span class="text-sm font-semibold text-gray-900"><?php echo ucfirst(str_replace('_', ' ', $payment['payment_method'])); ?></span>
                        </div>
                        <div class="flex justify-between items-center">
                            <span class="text-sm text-gray-600">Date & Time:</span>
                            <span class="text-sm font-semibold text-gray-900"><?php echo date('M j, Y g:i A', strtotime($payment['created_at'])); ?></span>
                        </div>
                    </div>

                    <div class="border-t border-gray-200 pt-4">
                        <h3 class="font-semibold text-gray-900 mb-3">Payment Breakdown</h3>
                        <div class="space-y-2">
                            <div class="flex justify-between text-sm">
                                <span class="text-gray-600">Room Charges (<?php echo $nights; ?> nights):</span>
                                <span class="font-semibold">₱<?php echo number_format($subtotal, 2); ?></span>
                            </div>
                            <div class="flex justify-between text-sm">
                                <span class="text-gray-600">VAT (12%):</span>
                                <span class="font-semibold">₱<?php echo number_format($tax_amount, 2); ?></span>
                            </div>
                            <div class="border-t border-gray-300 pt-2 flex justify-between font-bold text-lg">
                                <span class="text-gray-900">Total Amount:</span>
                                <span class="text-orange-600">₱<?php echo number_format($total_amount, 2); ?></span>
                            </div>
                        </div>
                    </div>
                </div>
            </div>

            <!-- Booking Information -->
            <div class="bg-white rounded-2xl shadow-xl p-6">
                <h2 class="text-xl font-bold text-gray-900 mb-6 flex items-center">
                    <i class="fas fa-calendar-check text-green-600 mr-3"></i>
                    Booking Information
                </h2>

                <div class="space-y-4">
                    <div class="bg-gradient-to-r from-orange-50 to-orange-50 rounded-lg p-4">
                        <h3 class="font-bold text-lg text-gray-900 mb-2"><?php echo htmlspecialchars($payment['resort_name']); ?></h3>
                        <p class="text-gray-600 flex items-center text-sm">
                            <i class="fas fa-map-marker-alt mr-2 text-orange-500"></i><?php echo htmlspecialchars($payment['location']); ?>
                        </p>
                    </div>

                    <div class="grid grid-cols-2 gap-4">
                        <div class="bg-gray-50 rounded-lg p-3">
                            <div class="text-xs text-gray-500 mb-1">Check-in</div>
                            <div class="font-semibold text-gray-900"><?php echo date('M j, Y', strtotime($payment['check_in'])); ?></div>
                            <div class="text-xs text-gray-600"><?php echo date('l', strtotime($payment['check_in'])); ?></div>
                        </div>
                        <div class="bg-gray-50 rounded-lg p-3">
                            <div class="text-xs text-gray-500 mb-1">Check-out</div>
                            <div class="font-semibold text-gray-900"><?php echo date('M j, Y', strtotime($payment['check_out'])); ?></div>
                            <div class="text-xs text-gray-600"><?php echo date('l', strtotime($payment['check_out'])); ?></div>
                        </div>
                    </div>

                    <div class="bg-gray-50 rounded-lg p-4 space-y-2">
                        <div class="flex justify-between text-sm">
                            <span class="text-gray-600">Room Type:</span>
                            <span class="font-semibold"><?php echo htmlspecialchars($payment['room_type']); ?> (<?php echo $payment['capacity']; ?> guests)</span>
                        </div>
                        <div class="flex justify-between text-sm">
                            <span class="text-gray-600">Guests:</span>
                            <span class="font-semibold"><?php echo $payment['guests']; ?> guest<?php echo $payment['guests'] > 1 ? 's' : ''; ?></span>
                        </div>
                        <div class="flex justify-between text-sm">
                            <span class="text-gray-600">Nights:</span>
                            <span class="font-semibold"><?php echo $nights; ?> night<?php echo $nights > 1 ? 's' : ''; ?></span>
                        </div>
                        <div class="flex justify-between text-sm">
                            <span class="text-gray-600">Booking Status:</span>
                            <span class="px-2 py-1 rounded-full text-xs font-medium <?php
                                echo $payment['booking_status'] === 'confirmed' ? 'bg-green-100 text-green-800' :
                                     ($payment['booking_status'] === 'pending' ? 'bg-yellow-100 text-yellow-800' : 'bg-red-100 text-red-800');
                            ?>">
                                <?php echo ucfirst($payment['booking_status']); ?>
                            </span>
                        </div>
                    </div>

                    <?php if ($payment['special_requests']): ?>
                    <div class="bg-yellow-50 border border-yellow-200 rounded-lg p-4">
                        <h4 class="font-semibold text-yellow-800 mb-2">Special Requests</h4>
                        <p class="text-yellow-700 text-sm"><?php echo htmlspecialchars($payment['special_requests']); ?></p>
                    </div>
                    <?php endif; ?>
                </div>
            </div>
        </div>

        <!-- Customer Information -->
        <div class="mt-8 bg-white rounded-2xl shadow-xl p-6">
            <h2 class="text-xl font-bold text-gray-900 mb-6 flex items-center">
                <i class="fas fa-user text-purple-600 mr-3"></i>
                Customer Information
            </h2>

            <div class="grid grid-cols-1 md:grid-cols-3 gap-6">
                <div class="bg-gray-50 rounded-lg p-4">
                    <div class="text-sm text-gray-500 mb-1">Customer Name</div>
                    <div class="font-semibold text-gray-900"><?php echo htmlspecialchars($payment['user_name']); ?></div>
                </div>
                <div class="bg-gray-50 rounded-lg p-4">
                    <div class="text-sm text-gray-500 mb-1">Email Address</div>
                    <div class="font-semibold text-gray-900"><?php echo htmlspecialchars($payment['user_email']); ?></div>
                </div>
                <div class="bg-gray-50 rounded-lg p-4">
                    <div class="text-sm text-gray-500 mb-1">Phone Number</div>
                    <div class="font-semibold text-gray-900"><?php echo htmlspecialchars($payment['user_phone'] ?? 'Not provided'); ?></div>
                </div>
            </div>
        </div>

        <!-- Payment Actions -->
        <div class="mt-8 flex flex-col sm:flex-row gap-4 justify-center">
            <?php if ($payment['status'] === 'pending'): ?>
            <a href="make-payment.php?id=<?php echo $payment['reservation_id']; ?>" class="bg-gradient-to-r from-green-600 to-green-700 hover:from-green-700 hover:to-green-800 text-white font-bold py-3 px-8 rounded-xl transition-all duration-300 transform hover:scale-105 hover:shadow-lg text-center">
                <i class="fas fa-credit-card mr-2"></i>Complete Payment
            </a>
            <?php endif; ?>

            <a href="booking-confirmation.php?id=<?php echo $payment['reservation_id']; ?>" class="bg-orange-600 hover:bg-orange-700 text-white font-bold py-3 px-8 rounded-xl transition-all duration-300 transform hover:scale-105 hover:shadow-lg text-center">
                <i class="fas fa-eye mr-2"></i>View Booking Details
            </a>

            <button onclick="window.print()" class="bg-gray-600 hover:bg-gray-700 text-white font-bold py-3 px-8 rounded-xl transition-all duration-300 transform hover:scale-105 hover:shadow-lg">
                <i class="fas fa-print mr-2"></i>Print Receipt
            </button>
        </div>

        <!-- Help Section -->
        <div class="mt-8 bg-orange-50 border border-orange-200 rounded-lg p-6">
            <h3 class="font-semibold text-orange-800 mb-3 flex items-center">
                <i class="fas fa-question-circle mr-2"></i>
                Need Help?
            </h3>
            <div class="grid grid-cols-1 md:grid-cols-2 gap-4 text-sm text-orange-700">
                <div>
                    <p class="font-medium mb-1">Payment Issues</p>
                    <p>Contact our support team if you experience any payment problems.</p>
                </div>
                <div>
                    <p class="font-medium mb-1">Refund Policy</p>
                    <p>Review our refund policy for cancellation and modification terms.</p>
                </div>
            </div>
            <div class="mt-4 flex space-x-4">
                <a href="mailto:support@resortbooking.com" class="text-orange-600 hover:text-orange-800 font-semibold">
                    <i class="fas fa-envelope mr-1"></i>Email Support
                </a>
                <a href="tel:+1234567890" class="text-orange-600 hover:text-orange-800 font-semibold">
                    <i class="fas fa-phone mr-1"></i>Call Support
                </a>
            </div>
        </div>
    </div>
</div>

<style>
@media print {
    .no-print { display: none !important; }
    body { background: white !important; }
    .shadow-xl { box-shadow: none !important; }
}
</style>

<?php include 'includes/footer.php'; ?>



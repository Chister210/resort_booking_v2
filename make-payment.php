<?php
require_once 'config.php';

// Check if user is logged in
if (!is_logged_in()) {
    redirect('login.php');
}

$page_title = 'Complete Payment';
include 'includes/header.php';

$booking_id = isset($_GET['id']) ? (int)$_GET['id'] : 0;
$user_id = get_user_id();

// Get booking and payment details
$query = "SELECT b.*, r.name as resort_name, r.location, rm.room_type,
          p.id as payment_id, p.amount, p.payment_method, p.status as payment_status, p.transaction_reference
          FROM bookings b
          JOIN resorts r ON b.resort_id = r.id
          JOIN rooms rm ON b.room_id = rm.id
          LEFT JOIN payments p ON p.reservation_id = b.id
          WHERE b.id = ? AND b.user_id = ?";

$stmt = mysqli_prepare($conn, $query);
mysqli_stmt_bind_param($stmt, "ii", $booking_id, $user_id);
mysqli_stmt_execute($stmt);
$result = mysqli_stmt_get_result($stmt);
$booking = mysqli_fetch_assoc($result);

if (!$booking) {
    echo '<div class="max-w-4xl mx-auto px-4 py-8 text-center"><h1 class="text-2xl font-bold text-red-600">Booking not found</h1></div>';
    include 'includes/footer.php';
    exit;
}

if ($booking['payment_status'] === 'completed') {
    echo '<div class="max-w-4xl mx-auto px-4 py-8 text-center">
        <div class="bg-green-50 border border-green-200 rounded-lg p-6">
            <i class="fas fa-check-circle text-green-500 text-4xl mb-4"></i>
            <h1 class="text-2xl font-bold text-green-800 mb-2">Payment Already Completed</h1>
            <p class="text-green-700 mb-4">This booking has already been paid for.</p>
            <a href="booking-confirmation.php?id=' . $booking_id . '" class="bg-orange-600 text-white px-4 py-2 rounded-lg hover:bg-orange-700">View Booking Details</a>
        </div>
    </div>';
    include 'includes/footer.php';
    exit;
}

// Handle payment processing
$payment_success = false;
$payment_error = '';

if ($_SERVER['REQUEST_METHOD'] === 'POST' && isset($_POST['process_payment'])) {
    $payment_method = sanitize($_POST['payment_method']);

    // Generate transaction reference
    $transaction_ref = 'TXN' . date('Ymd') . str_pad($booking_id, 6, '0', STR_PAD_LEFT) . rand(100, 999);

    // Simulate payment processing based on method
    $payment_status = 'pending';

    if ($payment_method === 'credit_card') {
        // Simulate credit card processing
        $card_number = sanitize($_POST['card_number']);
        $expiry_month = sanitize($_POST['expiry_month']);
        $expiry_year = sanitize($_POST['expiry_year']);
        $cvv = sanitize($_POST['cvv']);
        $cardholder_name = sanitize($_POST['cardholder_name']);

        // Basic validation
        if (empty($card_number) || empty($expiry_month) || empty($expiry_year) || empty($cvv) || empty($cardholder_name)) {
            $payment_error = 'Please fill in all credit card details.';
        } elseif (strlen($card_number) < 13 || strlen($card_number) > 19) {
            $payment_error = 'Invalid card number.';
        } elseif (strlen($cvv) !== 3 && strlen($cvv) !== 4) {
            $payment_error = 'Invalid CVV.';
        } else {
            // Simulate payment success (90% success rate)
            $payment_status = (rand(1, 10) <= 9) ? 'completed' : 'failed';
        }
    } elseif ($payment_method === 'paypal') {
        // Simulate PayPal processing
        $paypal_email = sanitize($_POST['paypal_email']);
        if (empty($paypal_email) || !filter_var($paypal_email, FILTER_VALIDATE_EMAIL)) {
            $payment_error = 'Please enter a valid PayPal email address.';
        } else {
            $payment_status = (rand(1, 10) <= 9) ? 'completed' : 'failed';
        }
    } elseif ($payment_method === 'bank_transfer') {
        // Bank transfer is always pending initially
        $payment_status = 'pending';
        $transaction_ref .= '_BT'; // Bank transfer suffix
    } elseif ($payment_method === 'gcash') {
        // Simulate GCash processing
        $gcash_number = sanitize($_POST['gcash_number']);
        if (empty($gcash_number) || !preg_match('/^(\+63|0)[0-9]{10}$/', $gcash_number)) {
            $payment_error = 'Please enter a valid GCash mobile number.';
        } else {
            $payment_status = (rand(1, 10) <= 9) ? 'completed' : 'failed';
        }
    } elseif ($payment_method === 'paymaya') {
        // Simulate PayMaya processing
        $paymaya_number = sanitize($_POST['paymaya_number']);
        if (empty($paymaya_number) || !preg_match('/^(\+63|0)[0-9]{10}$/', $paymaya_number)) {
            $payment_error = 'Please enter a valid PayMaya mobile number.';
        } else {
            $payment_status = (rand(1, 10) <= 9) ? 'completed' : 'failed';
        }
    }

    if (empty($payment_error)) {
        // Update payment status
        if ($booking['payment_id']) {
            // Update existing payment
            $update_query = "UPDATE payments SET status = ?, transaction_reference = ?, payment_method = ? WHERE id = ?";
            $update_stmt = mysqli_prepare($conn, $update_query);
            mysqli_stmt_bind_param($update_stmt, "sssi", $payment_status, $transaction_ref, $payment_method, $booking['payment_id']);
            mysqli_stmt_execute($update_stmt);
        } else {
            // Create new payment record
            $insert_query = "INSERT INTO payments (reservation_id, amount, payment_method, status, transaction_reference, created_at)
                           VALUES (?, ?, ?, ?, ?, NOW())";
            $insert_stmt = mysqli_prepare($conn, $insert_query);
            mysqli_stmt_bind_param($insert_stmt, "idsss", $booking_id, $booking['total_amount'], $payment_method, $payment_status, $transaction_ref);
            mysqli_stmt_execute($insert_stmt);
        }

        if ($payment_status === 'completed') {
            // Update booking status to confirmed if payment is completed
            $confirm_query = "UPDATE bookings SET status = 'confirmed' WHERE id = ?";
            $confirm_stmt = mysqli_prepare($conn, $confirm_query);
            mysqli_stmt_bind_param($confirm_stmt, "i", $booking_id);
            mysqli_stmt_execute($confirm_stmt);

            // Create success notification
            add_notification($user_id, "Payment of ₱" . number_format($booking['total_amount']) . " for your booking at {$booking['resort_name']} has been completed successfully. Transaction ID: {$transaction_ref}", 'success');

            // Notify admins
            $admin_users = get_admin_users();
            foreach ($admin_users as $admin) {
                add_notification($admin['id'], "Payment received from user for booking ID {$booking_id}. Amount: ₱" . number_format($booking['total_amount']), 'booking');
            }

            $payment_success = true;
        } elseif ($payment_status === 'failed') {
            // Create failure notification
            add_notification($user_id, "Payment for your booking at {$booking['resort_name']} failed. Please try again or contact support.", 'warning');
            $payment_error = 'Payment failed. Please check your payment details and try again.';
        } else {
            // Create pending notification
            add_notification($user_id, "Payment initiated for your booking at {$booking['resort_name']}. Transaction ID: {$transaction_ref}. Status will be updated once payment is confirmed.", 'booking');
            $payment_success = true; // Show success for bank transfer
        }
    }
}
?>

<div class="min-h-screen bg-gradient-to-br from-orange-50 via-white to-orange-50">
    <div class="max-w-4xl mx-auto px-4 py-8">
        <div class="mb-8">
            <h1 class="text-3xl md:text-4xl font-bold text-gray-900 mb-2">Complete Payment</h1>
            <p class="text-lg text-gray-600">Secure payment for your resort booking</p>
        </div>

        <?php if ($payment_success && !isset($_POST['process_payment'])): ?>
        <div class="bg-green-50 border border-green-200 rounded-lg p-6 mb-6">
            <div class="flex items-center">
                <i class="fas fa-check-circle text-green-500 text-2xl mr-3"></i>
                <div>
                    <h2 class="text-xl font-semibold text-green-800">Payment Successful!</h2>
                    <p class="text-green-700">Your payment has been processed successfully.</p>
                </div>
            </div>
        </div>
        <?php endif; ?>

        <?php if ($payment_error): ?>
        <div class="bg-red-50 border border-red-200 rounded-lg p-6 mb-6">
            <div class="flex items-center">
                <i class="fas fa-exclamation-triangle text-red-500 text-2xl mr-3"></i>
                <div>
                    <h2 class="text-xl font-semibold text-red-800">Payment Failed</h2>
                    <p class="text-red-700"><?php echo $payment_error; ?></p>
                </div>
            </div>
        </div>
        <?php endif; ?>

        <div class="grid grid-cols-1 lg:grid-cols-2 gap-8">
            <!-- Booking Summary -->
            <div class="bg-white rounded-2xl shadow-xl p-6">
                <h2 class="text-xl font-bold text-gray-900 mb-6">Booking Summary</h2>

                <div class="space-y-4">
                    <div class="bg-gradient-to-r from-orange-50 to-orange-50 p-4 rounded-xl">
                        <h3 class="font-bold text-lg text-gray-900 mb-2"><?php echo htmlspecialchars($booking['resort_name']); ?></h3>
                        <p class="text-gray-600 flex items-center">
                            <i class="fas fa-map-marker-alt mr-2 text-orange-500"></i><?php echo htmlspecialchars($booking['location']); ?>
                        </p>
                    </div>

                    <div class="bg-gray-50 p-4 rounded-xl space-y-3">
                        <div class="flex justify-between text-sm">
                            <span class="text-gray-600">Room Type:</span>
                            <span class="font-semibold"><?php echo htmlspecialchars($booking['room_type']); ?></span>
                        </div>
                        <div class="flex justify-between text-sm">
                            <span class="text-gray-600">Check-in:</span>
                            <span class="font-semibold"><?php echo date('M j, Y', strtotime($booking['check_in'])); ?></span>
                        </div>
                        <div class="flex justify-between text-sm">
                            <span class="text-gray-600">Check-out:</span>
                            <span class="font-semibold"><?php echo date('M j, Y', strtotime($booking['check_out'])); ?></span>
                        </div>
                        <div class="flex justify-between text-sm">
                            <span class="text-gray-600">Guests:</span>
                            <span class="font-semibold"><?php echo $booking['guests']; ?></span>
                        </div>
                        <div class="flex justify-between text-sm">
                            <span class="text-gray-600">Nights:</span>
                            <span class="font-semibold"><?php echo (strtotime($booking['check_out']) - strtotime($booking['check_in'])) / (60 * 60 * 24); ?></span>
                        </div>
                    </div>

                    <div class="border-t border-gray-200 pt-4">
                        <div class="flex justify-between items-center">
                            <span class="text-lg font-semibold text-gray-900">Total Amount:</span>
                            <span class="text-2xl font-bold text-orange-600">₱<?php echo number_format($booking['total_amount']); ?></span>
                        </div>
                    </div>
                </div>
            </div>

            <!-- Payment Form -->
            <div class="bg-white rounded-2xl shadow-xl p-6">
                <h2 class="text-xl font-bold text-gray-900 mb-6">Payment Details</h2>

                <?php if ($booking['payment_status'] === 'completed'): ?>
                <div class="text-center py-8">
                    <i class="fas fa-check-circle text-green-500 text-4xl mb-4"></i>
                    <h3 class="text-lg font-semibold text-green-800 mb-2">Payment Completed</h3>
                    <p class="text-gray-600 mb-4">This booking has already been paid for.</p>
                    <?php if ($booking['transaction_reference']): ?>
                    <p class="text-sm text-gray-500">Transaction ID: <?php echo htmlspecialchars($booking['transaction_reference']); ?></p>
                    <?php endif; ?>
                </div>
                <?php else: ?>
                <form method="POST" action="" id="paymentForm">
                    <!-- Payment Method Selection -->
                    <div class="mb-6">
                        <label class="block text-sm font-semibold text-gray-700 mb-3">Payment Method</label>
                        <div class="space-y-3">
                            <label class="flex items-center p-4 border-2 border-gray-200 rounded-xl cursor-pointer hover:border-orange-300 transition-colors payment-method-option" data-method="credit_card">
                                <input type="radio" name="payment_method" value="credit_card" class="mr-3 text-orange-600 focus:ring-orange-500" required>
                                <div class="flex items-center">
                                    <i class="fas fa-credit-card text-2xl text-orange-600 mr-3"></i>
                                    <div>
                                        <span class="font-semibold text-gray-900">Credit/Debit Card</span>
                                        <p class="text-sm text-gray-600">Visa, MasterCard, American Express</p>
                                    </div>
                                </div>
                            </label>

                            <label class="flex items-center p-4 border-2 border-gray-200 rounded-xl cursor-pointer hover:border-orange-300 transition-colors payment-method-option" data-method="paypal">
                                <input type="radio" name="payment_method" value="paypal" class="mr-3 text-orange-600 focus:ring-orange-500">
                                <div class="flex items-center">
                                    <i class="fab fa-paypal text-2xl text-orange-600 mr-3"></i>
                                    <div>
                                        <span class="font-semibold text-gray-900">PayPal</span>
                                        <p class="text-sm text-gray-600">Pay with your PayPal account</p>
                                    </div>
                                </div>
                            </label>

                            <label class="flex items-center p-4 border-2 border-gray-200 rounded-xl cursor-pointer hover:border-orange-300 transition-colors payment-method-option" data-method="gcash">
                                <input type="radio" name="payment_method" value="gcash" class="mr-3 text-orange-600 focus:ring-orange-500">
                                <div class="flex items-center">
                                    <img src="images/gcash logo.png" alt="GCash" class="w-8 h-8 mr-3 rounded-lg object-contain">
                                    <div>
                                        <span class="font-semibold text-gray-900">GCash</span>
                                        <p class="text-sm text-gray-600">Pay with your GCash wallet</p>
                                    </div>
                                </div>
                            </label>

                            <label class="flex items-center p-4 border-2 border-gray-200 rounded-xl cursor-pointer hover:border-orange-300 transition-colors payment-method-option" data-method="paymaya">
                                <input type="radio" name="payment_method" value="paymaya" class="mr-3 text-orange-600 focus:ring-orange-500">
                                <div class="flex items-center">
                                    <img src="images/paymaya logo.png" alt="PayMaya" class="w-8 h-8 mr-3 rounded-lg object-contain">
                                    <div>
                                        <span class="font-semibold text-gray-900">PayMaya</span>
                                        <p class="text-sm text-gray-600">Pay with your PayMaya wallet</p>
                                    </div>
                                </div>
                            </label>

                            <label class="flex items-center p-4 border-2 border-gray-200 rounded-xl cursor-pointer hover:border-orange-300 transition-colors payment-method-option" data-method="bank_transfer">
                                <input type="radio" name="payment_method" value="bank_transfer" class="mr-3 text-orange-600 focus:ring-orange-500">
                                <div class="flex items-center">
                                    <i class="fas fa-university text-2xl text-green-600 mr-3"></i>
                                    <div>
                                        <span class="font-semibold text-gray-900">Bank Transfer</span>
                                        <p class="text-sm text-gray-600">Direct bank transfer (manual processing)</p>
                                    </div>
                                </div>
                            </label>
                        </div>
                    </div>

                    <!-- Credit Card Fields -->
                    <div id="creditCardFields" class="payment-fields hidden space-y-4">
                        <div>
                            <label for="cardholder_name" class="block text-sm font-semibold text-gray-700 mb-2">Cardholder Name</label>
                            <input type="text" id="cardholder_name" name="cardholder_name" class="w-full px-4 py-3 border-2 border-gray-200 rounded-xl focus:ring-4 focus:ring-orange-500 focus:border-transparent transition-all duration-200 text-gray-700" placeholder="John Doe">
                        </div>

                        <div>
                            <label for="card_number" class="block text-sm font-semibold text-gray-700 mb-2">Card Number</label>
                            <input type="text" id="card_number" name="card_number" class="w-full px-4 py-3 border-2 border-gray-200 rounded-xl focus:ring-4 focus:ring-orange-500 focus:border-transparent transition-all duration-200 text-gray-700" placeholder="1234 5678 9012 3456" maxlength="19">
                        </div>

                        <div class="grid grid-cols-2 gap-4">
                            <div>
                                <label for="expiry_month" class="block text-sm font-semibold text-gray-700 mb-2">Expiry Month</label>
                                <select id="expiry_month" name="expiry_month" class="w-full px-4 py-3 border-2 border-gray-200 rounded-xl focus:ring-4 focus:ring-orange-500 focus:border-transparent transition-all duration-200 text-gray-700">
                                    <option value="">MM</option>
                                    <?php for ($i = 1; $i <= 12; $i++): ?>
                                    <option value="<?php echo str_pad($i, 2, '0', STR_PAD_LEFT); ?>"><?php echo str_pad($i, 2, '0', STR_PAD_LEFT); ?></option>
                                    <?php endfor; ?>
                                </select>
                            </div>

                            <div>
                                <label for="expiry_year" class="block text-sm font-semibold text-gray-700 mb-2">Expiry Year</label>
                                <select id="expiry_year" name="expiry_year" class="w-full px-4 py-3 border-2 border-gray-200 rounded-xl focus:ring-4 focus:ring-orange-500 focus:border-transparent transition-all duration-200 text-gray-700">
                                    <option value="">YYYY</option>
                                    <?php for ($i = date('Y'); $i <= date('Y') + 10; $i++): ?>
                                    <option value="<?php echo $i; ?>"><?php echo $i; ?></option>
                                    <?php endfor; ?>
                                </select>
                            </div>
                        </div>

                        <div>
                            <label for="cvv" class="block text-sm font-semibold text-gray-700 mb-2">CVV</label>
                            <input type="text" id="cvv" name="cvv" class="w-full px-4 py-3 border-2 border-gray-200 rounded-xl focus:ring-4 focus:ring-orange-500 focus:border-transparent transition-all duration-200 text-gray-700" placeholder="123" maxlength="4">
                        </div>
                    </div>

                    <!-- PayPal Fields -->
                    <div id="paypalFields" class="payment-fields hidden space-y-4">
                        <div>
                            <label for="paypal_email" class="block text-sm font-semibold text-gray-700 mb-2">PayPal Email</label>
                            <input type="email" id="paypal_email" name="paypal_email" class="w-full px-4 py-3 border-2 border-gray-200 rounded-xl focus:ring-4 focus:ring-orange-500 focus:border-transparent transition-all duration-200 text-gray-700" placeholder="your@email.com">
                        </div>
                        <div class="bg-orange-50 border border-orange-200 rounded-xl p-4">
                            <p class="text-sm text-orange-800">You will be redirected to PayPal to complete your payment securely.</p>
                        </div>
                    </div>

                    <!-- GCash Fields -->
                    <div id="gcashFields" class="payment-fields hidden space-y-4">
                        <div>
                            <label for="gcash_number" class="block text-sm font-semibold text-gray-700 mb-2">GCash Mobile Number</label>
                            <input type="tel" id="gcash_number" name="gcash_number" class="w-full px-4 py-3 border-2 border-gray-200 rounded-xl focus:ring-4 focus:ring-orange-500 focus:border-transparent transition-all duration-200 text-gray-700" placeholder="+63 912 345 6789" pattern="(\+63|0)[0-9]{10}">
                        </div>
                        <div class="bg-orange-50 border border-orange-200 rounded-xl p-4">
                            <div class="flex items-start">
                                <i class="fas fa-info-circle text-orange-600 mt-1 mr-2"></i>
                                <div>
                                    <p class="text-sm text-orange-800 font-semibold mb-1">GCash Payment Instructions:</p>
                                    <ol class="text-sm text-orange-700 list-decimal list-inside space-y-1">
                                        <li>Enter your registered GCash mobile number</li>
                                        <li>You will receive a payment request via GCash app</li>
                                        <li>Open GCash app and approve the payment</li>
                                        <li>Payment will be confirmed automatically</li>
                                    </ol>
                                </div>
                            </div>
                        </div>
                    </div>

                    <!-- PayMaya Fields -->
                    <div id="paymayaFields" class="payment-fields hidden space-y-4">
                        <div>
                            <label for="paymaya_number" class="block text-sm font-semibold text-gray-700 mb-2">PayMaya Mobile Number</label>
                            <input type="tel" id="paymaya_number" name="paymaya_number" class="w-full px-4 py-3 border-2 border-gray-200 rounded-xl focus:ring-4 focus:ring-orange-500 focus:border-transparent transition-all duration-200 text-gray-700" placeholder="+63 912 345 6789" pattern="(\+63|0)[0-9]{10}">
                        </div>
                        <div class="bg-pink-50 border border-pink-200 rounded-xl p-4">
                            <div class="flex items-start">
                                <i class="fas fa-info-circle text-pink-600 mt-1 mr-2"></i>
                                <div>
                                    <p class="text-sm text-pink-800 font-semibold mb-1">PayMaya Payment Instructions:</p>
                                    <ol class="text-sm text-pink-700 list-decimal list-inside space-y-1">
                                        <li>Enter your registered PayMaya mobile number</li>
                                        <li>You will receive a payment request via PayMaya app</li>
                                        <li>Open PayMaya app and approve the payment</li>
                                        <li>Payment will be confirmed automatically</li>
                                    </ol>
                                </div>
                            </div>
                        </div>
                    </div>

                    <!-- Bank Transfer Fields -->
                    <div id="bankTransferFields" class="payment-fields hidden space-y-4">
                        <div class="bg-yellow-50 border border-yellow-200 rounded-xl p-4">
                            <h4 class="font-semibold text-yellow-800 mb-2">Bank Transfer Instructions</h4>
                            <div class="text-sm text-yellow-700 space-y-1">
                                <p><strong>Bank:</strong> Philippine National Bank</p>
                                <p><strong>Account Name:</strong> Resort Booking Philippines Inc.</p>
                                <p><strong>Account Number:</strong> 1234-5678-9012</p>
                                <p><strong>Reference:</strong> Booking #<?php echo str_pad($booking_id, 6, '0', STR_PAD_LEFT); ?></p>
                            </div>
                            <p class="text-xs text-yellow-600 mt-2">Please include the booking reference in your transfer description. Payment will be confirmed within 1-2 business days.</p>
                        </div>
                    </div>

                    <!-- Terms Agreement -->
                    <div class="bg-orange-50 p-4 rounded-xl mb-6">
                        <label class="flex items-start cursor-pointer">
                            <input type="checkbox" name="agree_terms" class="mt-1 mr-3 text-orange-600 focus:ring-orange-500 rounded" required>
                            <span class="text-sm text-gray-700">I agree to the <a href="terms.php" class="text-orange-600 hover:text-orange-800 font-semibold underline">Terms of Service</a> and <a href="refund.php" class="text-orange-600 hover:text-orange-800 font-semibold underline">Refund Policy</a></span>
                        </label>
                    </div>

                    <!-- Submit Button -->
                    <button type="submit" name="process_payment" class="w-full bg-gradient-to-r from-green-600 to-green-700 hover:from-green-700 hover:to-green-800 text-white font-bold py-4 px-6 rounded-xl transition-all duration-300 transform hover:scale-105 hover:shadow-lg">
                        <i class="fas fa-credit-card mr-2"></i>Complete Payment - ₱<?php echo number_format($booking['total_amount']); ?>
                    </button>
                </form>
                <?php endif; ?>
            </div>
        </div>
    </div>
</div>

<script>
// Payment method selection
document.querySelectorAll('.payment-method-option').forEach(option => {
    option.addEventListener('click', function() {
        const method = this.dataset.method;
        const radio = this.querySelector('input[type="radio"]');
        radio.checked = true;

        // Hide all payment fields
        document.querySelectorAll('.payment-fields').forEach(field => {
            field.classList.add('hidden');
        });

        // Show selected payment fields
        document.getElementById(method + 'Fields').classList.remove('hidden');
    });
});

// Format card number input
document.getElementById('card_number').addEventListener('input', function(e) {
    let value = e.target.value.replace(/\s+/g, '').replace(/[^0-9]/gi, '');
    let formattedValue = '';

    for (let i = 0; i < value.length; i++) {
        if (i > 0 && i % 4 === 0) {
            formattedValue += ' ';
        }
        formattedValue += value[i];
    }

    e.target.value = formattedValue;
});

// Form validation
document.getElementById('paymentForm').addEventListener('submit', function(e) {
    const paymentMethod = document.querySelector('input[name="payment_method"]:checked');

    if (!paymentMethod) {
        e.preventDefault();
        alert('Please select a payment method.');
        return;
    }

    if (paymentMethod.value === 'credit_card') {
        const cardNumber = document.getElementById('card_number').value.replace(/\s+/g, '');
        const cvv = document.getElementById('cvv').value;
        const cardholderName = document.getElementById('cardholder_name').value;
        const expiryMonth = document.getElementById('expiry_month').value;
        const expiryYear = document.getElementById('expiry_year').value;

        if (!cardholderName || !cardNumber || !expiryMonth || !expiryYear || !cvv) {
            e.preventDefault();
            alert('Please fill in all credit card details.');
            return;
        }

        if (cardNumber.length < 13 || cardNumber.length > 19) {
            e.preventDefault();
            alert('Please enter a valid card number.');
            return;
        }

        if (cvv.length < 3 || cvv.length > 4) {
            e.preventDefault();
            alert('Please enter a valid CVV.');
            return;
        }
    } else if (paymentMethod.value === 'paypal') {
        const paypalEmail = document.getElementById('paypal_email').value;
        if (!paypalEmail) {
            e.preventDefault();
            alert('Please enter your PayPal email address.');
            return;
        }
    } else if (paymentMethod.value === 'gcash') {
        const gcashNumber = document.getElementById('gcash_number').value;
        if (!gcashNumber) {
            e.preventDefault();
            alert('Please enter your GCash mobile number.');
            return;
        }
        if (!/^(\+63|0)[0-9]{10}$/.test(gcashNumber.replace(/\s+/g, ''))) {
            e.preventDefault();
            alert('Please enter a valid GCash mobile number (e.g., +63 912 345 6789 or 09123456789).');
            return;
        }
    } else if (paymentMethod.value === 'paymaya') {
        const paymayaNumber = document.getElementById('paymaya_number').value;
        if (!paymayaNumber) {
            e.preventDefault();
            alert('Please enter your PayMaya mobile number.');
            return;
        }
        if (!/^(\+63|0)[0-9]{10}$/.test(paymayaNumber.replace(/\s+/g, ''))) {
            e.preventDefault();
            alert('Please enter a valid PayMaya mobile number (e.g., +63 912 345 6789 or 09123456789).');
            return;
        }
    }
});
</script>

<?php include 'includes/footer.php'; ?>



<?php
require_once 'config.php';

// Check if user is logged in
if (!is_logged_in()) {
    $_SESSION['redirect_after_login'] = $_SERVER['REQUEST_URI'];
    redirect('login.php');
}

$page_title = 'Complete Your Booking';
include 'includes/header.php';

$resort_id = isset($_GET['resort_id']) ? (int)$_GET['resort_id'] : 0;
$check_in = isset($_GET['check_in']) ? sanitize($_GET['check_in']) : '';
$check_out = isset($_GET['check_out']) ? sanitize($_GET['check_out']) : '';
$guests = isset($_GET['guests']) ? (int)$_GET['guests'] : 1;

// Validate dates
if (empty($check_in) || empty($check_out) || strtotime($check_out) <= strtotime($check_in)) {
    redirect('resort-details.php?id=' . $resort_id);
}

// Get resort details
$query = "SELECT * FROM resorts WHERE id = ? AND status = 'active'";
$stmt = mysqli_prepare($conn, $query);
mysqli_stmt_bind_param($stmt, "i", $resort_id);
mysqli_stmt_execute($stmt);
$result = mysqli_stmt_get_result($stmt);
$resort = mysqli_fetch_assoc($result);

if (!$resort) {
    echo '<div class="max-w-4xl mx-auto px-4 py-8 text-center"><h1 class="text-2xl font-bold text-red-600">Resort not found</h1></div>';
    include 'includes/footer.php';
    exit;
}

// Calculate nights and total
$nights = (strtotime($check_out) - strtotime($check_in)) / (60 * 60 * 24);
$total_amount = $nights * $resort['price_per_night'];

// Get available rooms for the selected dates and guest count
$rooms_query = "SELECT r.* FROM rooms r
                WHERE r.resort_id = ?
                AND r.status = 'available'
                AND r.capacity >= ?
                AND r.id NOT IN (
                    SELECT room_id FROM bookings
                    WHERE resort_id = ?
                    AND status IN ('pending', 'confirmed')
                    AND (
                        (check_in <= ? AND check_out > ?) OR
                        (check_in < ? AND check_out >= ?) OR
                        (check_in >= ? AND check_out <= ?)
                    )
                )
                ORDER BY r.price_per_night ASC";

$rooms_stmt = mysqli_prepare($conn, $rooms_query);
mysqli_stmt_bind_param($rooms_stmt, "iiissssss",
    $resort_id, $guests, $resort_id,
    $check_in, $check_in, $check_out, $check_out, $check_in, $check_out
);
mysqli_stmt_execute($rooms_stmt);
$rooms_result = mysqli_stmt_get_result($rooms_stmt);
?>

<div class="min-h-screen bg-gradient-to-br from-orange-50 via-white to-orange-50">
    <div class="max-w-6xl mx-auto px-4 py-8">
        <div class="mb-8">
            <h1 class="text-3xl md:text-4xl font-bold text-gray-900 mb-4">Complete Your Booking</h1>
            <p class="text-lg text-gray-600">Secure your perfect resort stay with just a few clicks</p>
        </div>

        <div class="grid grid-cols-1 lg:grid-cols-3 gap-8">
            <!-- Booking Summary -->
            <div class="lg:col-span-1">
                <div class="bg-white rounded-2xl shadow-xl p-6 lg:p-8 sticky top-4">
                    <div class="flex items-center mb-6">
                        <div class="bg-gradient-to-r from-orange-600 to-orange-700 w-12 h-12 rounded-xl flex items-center justify-center mr-4">
                            <i class="fas fa-calendar-check text-white text-xl"></i>
                        </div>
                        <h2 class="text-xl lg:text-2xl font-bold text-gray-900">Booking Summary</h2>
                    </div>

                    <div class="space-y-4">
                        <div class="bg-gradient-to-r from-orange-50 to-orange-50 p-4 rounded-xl">
                            <h3 class="font-bold text-lg text-gray-900 mb-2"><?php echo htmlspecialchars($resort['name']); ?></h3>
                            <p class="text-gray-600 flex items-center">
                                <i class="fas fa-map-marker-alt mr-2 text-orange-500"></i><?php echo htmlspecialchars($resort['location']); ?>
                            </p>
                        </div>

                        <div class="bg-gray-50 p-4 rounded-xl space-y-3">
                            <div class="flex justify-between text-sm">
                                <span class="text-gray-600">Check-in:</span>
                                <span class="font-semibold"><?php echo date('M j, Y', strtotime($check_in)); ?></span>
                            </div>
                            <div class="flex justify-between text-sm">
                                <span class="text-gray-600">Check-out:</span>
                                <span class="font-semibold"><?php echo date('M j, Y', strtotime($check_out)); ?></span>
                            </div>
                            <div class="flex justify-between text-sm">
                                <span class="text-gray-600">Nights:</span>
                                <span class="font-semibold"><?php echo $nights; ?></span>
                            </div>
                            <div class="flex justify-between text-sm">
                                <span class="text-gray-600">Guests:</span>
                                <span class="font-semibold"><?php echo $guests; ?></span>
                            </div>
                            <div class="flex justify-between text-sm" id="roomPriceRow" style="display: none;">
                                <span class="text-gray-600">Room Rate:</span>
                                <span class="font-semibold" id="roomPriceDisplay">₱0/night</span>
                            </div>
                        </div>

                        <div class="border-t border-gray-200 pt-4">
                            <div class="space-y-2">
                                <div class="flex justify-between items-center text-sm" id="subtotalRow" style="display: none;">
                                    <span class="text-gray-600">Subtotal (<?php echo $nights; ?> nights):</span>
                                    <span class="font-semibold" id="subtotalDisplay">₱0</span>
                                </div>
                                <div class="flex justify-between items-center">
                                    <span class="text-lg font-semibold text-gray-900">Total:</span>
                                    <span class="text-2xl lg:text-3xl font-bold text-orange-600" id="totalDisplay">₱<?php echo number_format($total_amount); ?></span>
                                </div>
                            </div>
                        </div>
                    </div>
                </div>
            </div>

            <!-- Booking Form -->
            <div class="lg:col-span-2">
                <div class="bg-white rounded-2xl shadow-xl p-6 lg:p-8">
                    <div class="flex items-center mb-8">
                        <div class="bg-gradient-to-r from-green-600 to-green-700 w-12 h-12 rounded-xl flex items-center justify-center mr-4">
                            <i class="fas fa-user text-white text-xl"></i>
                        </div>
                        <h2 class="text-xl lg:text-2xl font-bold text-gray-900">Guest Information</h2>
                    </div>

                    <?php if (mysqli_num_rows($rooms_result) == 0): ?>
                    <div class="text-center py-12">
                        <div class="bg-red-50 rounded-2xl p-8 max-w-md mx-auto">
                            <i class="fas fa-exclamation-triangle text-5xl text-red-300 mb-6"></i>
                            <h3 class="text-2xl font-bold text-red-600 mb-4">No Available Rooms</h3>
                            <p class="text-gray-600 mb-6">Sorry, there are no rooms available for your selected dates and guest count.</p>
                            <a href="resort-details.php?id=<?php echo $resort_id; ?>" class="inline-flex items-center bg-gradient-to-r from-orange-600 to-orange-700 hover:from-orange-700 hover:to-orange-800 text-white font-bold py-3 px-6 rounded-xl transition-all duration-300 transform hover:scale-105 hover:shadow-lg">
                                <i class="fas fa-arrow-left mr-2"></i>Choose Different Dates
                            </a>
                        </div>
                    </div>
                    <?php else: ?>

                    <form id="bookingForm" action="process-booking.php" method="POST" class="space-y-6">
                        <input type="hidden" name="resort_id" value="<?php echo $resort_id; ?>">
                        <input type="hidden" name="check_in" value="<?php echo $check_in; ?>">
                        <input type="hidden" name="check_out" value="<?php echo $check_out; ?>">
                        <input type="hidden" name="guests" value="<?php echo $guests; ?>">
                        <input type="hidden" name="total_amount" value="<?php echo $total_amount; ?>">
                        <input type="hidden" name="user_id" value="<?php echo get_user_id(); ?>">

                        <!-- Room Selection -->
                        <div>
                            <label class="block text-sm font-semibold text-gray-700 mb-3">Select Room Type</label>
                            <select name="room_id" id="roomSelect" class="w-full px-4 py-3 border-2 border-gray-200 rounded-xl focus:ring-4 focus:ring-orange-500 focus:border-transparent transition-all duration-200 text-gray-700" required>
                                <option value="">Choose your room type</option>
                                <?php
                                // Reset the result pointer to use rooms again
                                mysqli_data_seek($rooms_result, 0);
                                while ($room = mysqli_fetch_assoc($rooms_result)):
                                ?>
                                <option value="<?php echo $room['id']; ?>" data-price="<?php echo $room['price_per_night']; ?>" data-capacity="<?php echo $room['capacity']; ?>">
                                    <?php echo htmlspecialchars($room['room_type']); ?> - ₱<?php echo number_format($room['price_per_night']); ?>/night (<?php echo $room['capacity']; ?> guests max)
                                </option>
                                <?php endwhile; ?>
                            </select>
                        </div>

                        <!-- Special Requests -->
                        <div>
                            <label class="block text-sm font-semibold text-gray-700 mb-3">Special Requests <span class="text-gray-500 font-normal">(Optional)</span></label>
                            <textarea name="special_requests" rows="4" class="w-full px-4 py-3 border-2 border-gray-200 rounded-xl focus:ring-4 focus:ring-orange-500 focus:border-transparent transition-all duration-200 text-gray-700 resize-none" placeholder="Any special requests or requirements..."></textarea>
                        </div>

                        <!-- Payment Method -->
                        <div>
                            <label class="block text-sm font-semibold text-gray-700 mb-3">Payment Method</label>
                            <div class="space-y-3">
                                <label class="flex items-center p-4 border-2 border-gray-200 rounded-xl cursor-pointer hover:border-orange-300 transition-colors">
                                    <input type="radio" name="payment_method" value="cash" class="mr-3 text-orange-600 focus:ring-orange-500" checked>
                                    <div class="flex items-center">
                                        <i class="fas fa-money-bill-wave text-2xl text-green-600 mr-3"></i>
                                        <div>
                                            <span class="font-semibold text-gray-900">Cash Payment</span>
                                            <p class="text-sm text-gray-600">Pay at the resort upon arrival</p>
                                        </div>
                                    </div>
                                </label>
                                <label class="flex items-center p-4 border-2 border-gray-200 rounded-xl cursor-pointer hover:border-orange-300 transition-colors">
                                    <input type="radio" name="payment_method" value="card" class="mr-3 text-orange-600 focus:ring-orange-500">
                                    <div class="flex items-center">
                                        <i class="fas fa-credit-card text-2xl text-orange-600 mr-3"></i>
                                        <div>
                                            <span class="font-semibold text-gray-900">Credit/Debit Card</span>
                                            <p class="text-sm text-gray-600">Secure online payment</p>
                                        </div>
                                    </div>
                                </label>
                                <label class="flex items-center p-4 border-2 border-gray-200 rounded-xl cursor-pointer hover:border-orange-300 transition-colors">
                                    <input type="radio" name="payment_method" value="gcash" class="mr-3 text-orange-600 focus:ring-orange-500">
                                    <div class="flex items-center">
                                        <img src="images/gcash logo.png" alt="GCash" class="w-8 h-8 mr-3 rounded-lg object-contain">
                                        <div>
                                            <span class="font-semibold text-gray-900">GCash</span>
                                            <p class="text-sm text-gray-600">Pay with your GCash wallet</p>
                                        </div>
                                    </div>
                                </label>
                                <label class="flex items-center p-4 border-2 border-gray-200 rounded-xl cursor-pointer hover:border-orange-300 transition-colors">
                                    <input type="radio" name="payment_method" value="paymaya" class="mr-3 text-orange-600 focus:ring-orange-500">
                                    <div class="flex items-center">
                                        <img src="images/paymaya logo.png" alt="PayMaya" class="w-8 h-8 mr-3 rounded-lg object-contain">
                                        <div>
                                            <span class="font-semibold text-gray-900">PayMaya</span>
                                            <p class="text-sm text-gray-600">Pay with your PayMaya wallet</p>
                                        </div>
                                    </div>
                                </label>
                            </div>
                        </div>

                        <!-- Terms Agreement -->
                        <div class="bg-orange-50 p-4 rounded-xl">
                            <label class="flex items-start cursor-pointer">
                                <input type="checkbox" name="agree_terms" class="mt-1 mr-3 text-orange-600 focus:ring-orange-500 rounded" required>
                                <span class="text-sm text-gray-700">I agree to the <a href="terms.php" class="text-orange-600 hover:text-orange-800 font-semibold underline">Terms of Service</a> and <a href="cancellation.php" class="text-orange-600 hover:text-orange-800 font-semibold underline">Cancellation Policy</a></span>
                            </label>
                        </div>

                        <!-- Submit Button -->
                        <button type="button" id="submitBooking" class="w-full bg-gradient-to-r from-green-600 to-green-700 hover:from-green-700 hover:to-green-800 text-white font-bold py-4 px-6 rounded-xl transition-all duration-300 transform hover:scale-105 hover:shadow-lg disabled:opacity-50 disabled:cursor-not-allowed">
                            <i class="fas fa-credit-card mr-2"></i>Complete Booking
                        </button>
                    </form>

                    <?php endif; ?>
                </div>
            </div>
        </div>
    </div>
</div>

<!-- Booking Success Modal -->
<div id="bookingModal" class="fixed inset-0 bg-black bg-opacity-50 hidden z-50 flex items-center justify-center p-4">
    <div class="bg-white rounded-2xl max-w-2xl w-full max-h-[90vh] overflow-y-auto">
        <div class="p-6 md:p-8">
            <!-- Modal Header -->
            <div class="text-center mb-6">
                <div class="bg-green-100 w-16 h-16 rounded-full flex items-center justify-center mx-auto mb-4">
                    <i class="fas fa-check-circle text-3xl text-green-600"></i>
                </div>
                <h2 class="text-2xl md:text-3xl font-bold text-gray-900 mb-2">Booking Successful!</h2>
                <p class="text-gray-600">Your reservation has been created and is pending approval.</p>
            </div>

            <!-- Booking Details -->
            <div id="bookingDetails" class="space-y-4">
                <!-- Details will be populated by JavaScript -->
            </div>

            <!-- Status Notice -->
            <div class="bg-orange-50 border border-orange-200 rounded-xl p-4 mt-6">
                <div class="flex items-start">
                    <i class="fas fa-info-circle text-orange-500 mt-1 mr-3"></i>
                    <div>
                        <h4 class="font-semibold text-orange-800 mb-2">Reservation Status: Pending Approval</h4>
                        <p class="text-orange-700 text-sm">Your booking is currently being reviewed by our team. You will receive a confirmation email once it's approved. This usually takes 1-2 business hours.</p>
                        <p class="text-orange-700 text-sm mt-2"><strong>Next Step:</strong> Complete your payment using the "Complete Payment" button in your booking details.</p>
                    </div>
                </div>
            </div>

            <!-- Action Buttons -->
            <div class="flex flex-col sm:flex-row gap-4 mt-8">
                <button id="viewBookingsBtn" class="flex-1 bg-gradient-to-r from-orange-600 to-orange-700 hover:from-orange-700 hover:to-orange-800 text-white font-bold py-3 px-6 rounded-xl transition-all duration-300 transform hover:scale-105 hover:shadow-lg">
                    <i class="fas fa-list mr-2"></i>View My Bookings
                </button>
                <button id="closeModalBtn" class="flex-1 bg-gray-200 hover:bg-gray-300 text-gray-800 font-bold py-3 px-6 rounded-xl transition-all duration-300">
                    <i class="fas fa-times mr-2"></i>Close
                </button>
            </div>
        </div>
    </div>
</div>

<script>
// Room selection and pricing calculation
const roomSelect = document.getElementById('roomSelect');
const totalDisplay = document.getElementById('totalDisplay');
const roomPriceRow = document.getElementById('roomPriceRow');
const roomPriceDisplay = document.getElementById('roomPriceDisplay');
const subtotalRow = document.getElementById('subtotalRow');
const subtotalDisplay = document.getElementById('subtotalDisplay');
const totalAmountInput = document.querySelector('input[name="total_amount"]');

const nights = <?php echo $nights; ?>;

roomSelect.addEventListener('change', function() {
    const selectedOption = this.options[this.selectedIndex];
    const roomPrice = parseFloat(selectedOption.getAttribute('data-price')) || 0;

    if (roomPrice > 0) {
        const subtotal = roomPrice * nights;
        const formattedPrice = '₱' + roomPrice.toLocaleString() + '/night';
        const formattedSubtotal = '₱' + subtotal.toLocaleString();
        const formattedTotal = '₱' + subtotal.toLocaleString();

        // Update displays
        roomPriceDisplay.textContent = formattedPrice;
        subtotalDisplay.textContent = formattedSubtotal;
        totalDisplay.textContent = formattedTotal;

        // Update hidden input
        totalAmountInput.value = subtotal;

        // Show pricing breakdown
        roomPriceRow.style.display = 'flex';
        subtotalRow.style.display = 'block';
    } else {
        // Hide pricing breakdown when no room selected
        roomPriceRow.style.display = 'none';
        subtotalRow.style.display = 'none';
        totalDisplay.textContent = '₱<?php echo number_format($total_amount); ?>';
        totalAmountInput.value = '<?php echo $total_amount; ?>';
    }
});

// Handle booking form submission
document.getElementById('submitBooking').addEventListener('click', function() {
    const form = document.getElementById('bookingForm');
    const formData = new FormData(form);
    const submitBtn = this;

    // Check if room is selected
    const selectedRoom = roomSelect.value;
    if (!selectedRoom) {
        alert('Please select a room type before proceeding.');
        return;
    }

    // Disable button and show loading
    submitBtn.disabled = true;
    submitBtn.innerHTML = '<i class="fas fa-spinner fa-spin mr-2"></i>Processing...';

    // Send AJAX request
    fetch('process-booking.php', {
        method: 'POST',
        body: formData,
        headers: {
            'X-Requested-With': 'XMLHttpRequest'
        },
        credentials: 'same-origin'
    })
    .then(response => response.json())
    .then(data => {
        if (data.success) {
            // Populate modal with booking details
            const detailsHtml = `
                <div class="bg-gray-50 rounded-xl p-4">
                    <h4 class="font-semibold text-gray-800 mb-3">Booking Details</h4>
                    <div class="grid grid-cols-1 md:grid-cols-2 gap-4 text-sm">
                        <div><span class="text-gray-600">Booking ID:</span> <span class="font-medium">#${String(data.booking.id).padStart(6, '0')}</span></div>
                        <div><span class="text-gray-600">Status:</span> <span class="font-medium text-orange-600">${data.booking.status}</span></div>
                        <div><span class="text-gray-600">Resort:</span> <span class="font-medium">${data.booking.resort_name}</span></div>
                        <div><span class="text-gray-600">Location:</span> <span class="font-medium">${data.booking.location}</span></div>
                        <div><span class="text-gray-600">Room:</span> <span class="font-medium">${data.booking.room_type}</span></div>
                        <div><span class="text-gray-600">Guests:</span> <span class="font-medium">${data.booking.guests}</span></div>
                        <div><span class="text-gray-600">Check-in:</span> <span class="font-medium">${data.booking.check_in}</span></div>
                        <div><span class="text-gray-600">Check-out:</span> <span class="font-medium">${data.booking.check_out}</span></div>
                        <div class="md:col-span-2"><span class="text-gray-600">Total Amount:</span> <span class="font-bold text-green-600 text-lg">₱${data.booking.total_amount}</span></div>
                    </div>
                </div>
            `;
            document.getElementById('bookingDetails').innerHTML = detailsHtml;

            // Show modal
            document.getElementById('bookingModal').classList.remove('hidden');
        } else {
            // Show error
            alert(data.message || 'An error occurred while processing your booking.');
        }
    })
    .catch(error => {
        console.error('Error:', error);
        alert('An error occurred while processing your booking. Please try again.');
    })
    .finally(() => {
        // Re-enable button
        submitBtn.disabled = false;
        submitBtn.innerHTML = '<i class="fas fa-credit-card mr-2"></i>Complete Booking';
    });
});

// Handle modal buttons
document.getElementById('viewBookingsBtn').addEventListener('click', function() {
    window.location.href = 'my-bookings.php';
});

document.getElementById('closeModalBtn').addEventListener('click', function() {
    document.getElementById('bookingModal').classList.add('hidden');
    // Redirect to home page
    window.location.href = 'index.php';
});

// Close modal when clicking outside
document.getElementById('bookingModal').addEventListener('click', function(e) {
    if (e.target === this) {
        this.classList.add('hidden');
        window.location.href = 'index.php';
    }
});
</script>

<?php include 'includes/footer.php'; ?>



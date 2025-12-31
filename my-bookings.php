<?php
require_once 'config.php';

// Check if user is logged in
if (!is_logged_in()) {
    redirect('login.php');
}

$page_title = 'My Bookings';
include 'includes/header.php';

// Handle booking cancellation
if ($_SERVER['REQUEST_METHOD'] === 'POST' && isset($_POST['cancel_booking'])) {
    $booking_id = (int)$_POST['booking_id'];
    $user_id = get_user_id();

    // Verify booking belongs to user and is cancellable
    $check_query = "SELECT status FROM bookings WHERE id = ? AND user_id = ?";
    $check_stmt = mysqli_prepare($conn, $check_query);
    mysqli_stmt_bind_param($check_stmt, "ii", $booking_id, $user_id);
    mysqli_stmt_execute($check_stmt);
    $check_result = mysqli_stmt_get_result($check_stmt);
    $booking = mysqli_fetch_assoc($check_result);

    if ($booking && $booking['status'] === 'pending') {
        // Update booking status to cancelled
        $cancel_query = "UPDATE bookings SET status = 'cancelled' WHERE id = ?";
        $cancel_stmt = mysqli_prepare($conn, $cancel_query);
        mysqli_stmt_bind_param($cancel_stmt, "i", $booking_id);

        if (mysqli_stmt_execute($cancel_stmt)) {
            $_SESSION['success'] = 'Booking cancelled successfully.';
        } else {
            $_SESSION['error'] = 'Failed to cancel booking. Please try again.';
        }
    } else {
        $_SESSION['error'] = 'Booking cannot be cancelled at this time.';
    }

    redirect('my-bookings.php');
}

// Get user's bookings
$user_id = get_user_id();
$query = "SELECT b.*, r.name as resort_name, r.location, rm.room_type
          FROM bookings b
          JOIN resorts r ON b.resort_id = r.id
          JOIN rooms rm ON b.room_id = rm.id
          WHERE b.user_id = ?
          ORDER BY b.created_at DESC";

$stmt = mysqli_prepare($conn, $query);
mysqli_stmt_bind_param($stmt, "i", $user_id);
mysqli_stmt_execute($stmt);
$result = mysqli_stmt_get_result($stmt);

// Get user statistics
$stats_query = "SELECT
    COUNT(*) as total_bookings,
    COUNT(CASE WHEN status = 'confirmed' THEN 1 END) as confirmed_bookings,
    COUNT(CASE WHEN status = 'pending' THEN 1 END) as pending_bookings,
    COUNT(CASE WHEN status = 'cancelled' THEN 1 END) as cancelled_bookings
    FROM bookings WHERE user_id = ?";

$stats_stmt = mysqli_prepare($conn, $stats_query);
mysqli_stmt_bind_param($stats_stmt, "i", $user_id);
mysqli_stmt_execute($stats_stmt);
$stats_result = mysqli_stmt_get_result($stats_stmt);
$stats = mysqli_fetch_assoc($stats_result);
?>

<div class="min-h-screen bg-gradient-to-br from-blue-50 via-white to-orange-50">
    <div class="max-w-7xl mx-auto px-4 py-8">
        <!-- Header Section -->
        <div class="bg-white rounded-2xl shadow-xl p-6 mb-8">
            <div class="flex flex-col md:flex-row md:items-center justify-between">
                <div>
                    <h1 class="text-3xl md:text-4xl font-bold text-gray-900 mb-2">
                        <i class="fas fa-calendar-check text-orange-600 mr-3"></i>My Reservations
                    </h1>
                    <p class="text-lg text-gray-600">Manage your resort bookings and reservations</p>
                </div>
                <div class="mt-4 md:mt-0">
                    <a href="resort-details.php?id=1" class="bg-gradient-to-r from-orange-600 to-orange-700 hover:from-orange-700 hover:to-orange-800 text-white font-bold py-3 px-6 rounded-xl transition-all duration-300 transform hover:scale-105 hover:shadow-lg">
                        <i class="fas fa-plus mr-2"></i>Book New Stay
                    </a>
                </div>
            </div>
        </div>

        <!-- Status Tabs -->
        <div class="bg-white rounded-2xl shadow-xl p-6 mb-8">
            <div class="flex flex-wrap gap-2 mb-6">
                <button onclick="filterBookings('all')" id="tab-all" class="px-6 py-3 rounded-xl font-semibold transition-all duration-300 bg-orange-100 text-orange-800">
                    <i class="fas fa-list mr-2"></i>All Bookings (<?php echo $stats['total_bookings']; ?>)
                </button>
                <button onclick="filterBookings('pending')" id="tab-pending" class="px-6 py-3 rounded-xl font-semibold transition-all duration-300 bg-gray-100 text-gray-600 hover:bg-yellow-100 hover:text-yellow-800">
                    <i class="fas fa-clock mr-2"></i>Pending (<?php echo $stats['pending_bookings']; ?>)
                </button>
                <button onclick="filterBookings('confirmed')" id="tab-confirmed" class="px-6 py-3 rounded-xl font-semibold transition-all duration-300 bg-gray-100 text-gray-600 hover:bg-green-100 hover:text-green-800">
                    <i class="fas fa-check-circle mr-2"></i>Confirmed (<?php echo $stats['confirmed_bookings']; ?>)
                </button>
                <button onclick="filterBookings('cancelled')" id="tab-cancelled" class="px-6 py-3 rounded-xl font-semibold transition-all duration-300 bg-gray-100 text-gray-600 hover:bg-red-100 hover:text-red-800">
                    <i class="fas fa-times-circle mr-2"></i>Cancelled (<?php echo $stats['cancelled_bookings']; ?>)
                </button>
            </div>

            <!-- Quick Stats -->
            <div class="grid grid-cols-2 md:grid-cols-4 gap-4">
                <div class="bg-gradient-to-r from-blue-50 to-blue-100 p-4 rounded-xl text-center">
                    <div class="text-2xl font-bold text-blue-600"><?php echo $stats['total_bookings']; ?></div>
                    <div class="text-sm text-blue-800">Total</div>
                </div>
                <div class="bg-gradient-to-r from-yellow-50 to-yellow-100 p-4 rounded-xl text-center">
                    <div class="text-2xl font-bold text-yellow-600"><?php echo $stats['pending_bookings']; ?></div>
                    <div class="text-sm text-yellow-800">Pending</div>
                </div>
                <div class="bg-gradient-to-r from-green-50 to-green-100 p-4 rounded-xl text-center">
                    <div class="text-2xl font-bold text-green-600"><?php echo $stats['confirmed_bookings']; ?></div>
                    <div class="text-sm text-green-800">Confirmed</div>
                </div>
                <div class="bg-gradient-to-r from-red-50 to-red-100 p-4 rounded-xl text-center">
                    <div class="text-2xl font-bold text-red-600"><?php echo $stats['cancelled_bookings']; ?></div>
                    <div class="text-sm text-red-800">Cancelled</div>
                </div>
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

        <!-- Bookings List -->
        <?php if (mysqli_num_rows($result) > 0): ?>
        <div class="space-y-6">
            <?php
            mysqli_data_seek($result, 0); // Reset result pointer
            while ($booking = mysqli_fetch_assoc($result)):
            ?>
            <div class="booking-card bg-white rounded-2xl shadow-xl overflow-hidden hover:shadow-2xl transition-all duration-300 transform hover:-translate-y-1 <?php echo 'status-' . $booking['status']; ?>">
                <!-- Status Banner -->
                <div class="h-2 bg-gradient-to-r
                    <?php
                    switch($booking['status']) {
                        case 'confirmed': echo 'from-green-500 to-green-600'; break;
                        case 'pending': echo 'from-yellow-500 to-yellow-600'; break;
                        case 'cancelled': echo 'from-red-500 to-red-600'; break;
                        default: echo 'from-gray-500 to-gray-600';
                    }
                    ?>"></div>

                <div class="p-6">
                    <div class="flex flex-col lg:flex-row lg:items-center justify-between mb-6">
                        <div class="flex items-center mb-4 lg:mb-0">
                            <?php
                            // Room type image mapping
                            $roomType = strtolower($booking['room_type']);
                            $roomImages = [
                                'deluxe room' => ['deluxeroom1.jpg', 'deluxeroom2.jpg', 'deluxeroom3.jpg'],
                                'family suite' => ['familysuite1.jpg', 'familysuite2.jpeg', 'familysuite3.jpg'],
                                'standard room' => ['standardroom1.jpg', 'standardroom2.jpg', 'standardroom3.jpg'],
                            ];
                            $imgSrc = null;
                            if (isset($roomImages[$roomType])) {
                                // Pick a random image for variety
                                $imgList = $roomImages[$roomType];
                                $imgSrc = 'images/' . $imgList[array_rand($imgList)];
                            }
                            ?>
                            <?php if ($imgSrc): ?>
                                <img src="<?php echo $imgSrc; ?>" alt="<?php echo htmlspecialchars($booking['room_type']); ?>" class="w-16 h-16 rounded-xl object-cover mr-4 border-2 border-orange-200">
                            <?php else: ?>
                                <div class="bg-gradient-to-r from-orange-500 to-orange-600 w-12 h-12 rounded-xl flex items-center justify-center mr-4">
                                    <i class="fas fa-hotel text-white text-xl"></i>
                                </div>
                            <?php endif; ?>
                            <div>
                                <h3 class="text-xl font-bold text-gray-900"><?php echo htmlspecialchars($booking['resort_name']); ?></h3>
                                <p class="text-gray-600 flex items-center">
                                    <i class="fas fa-map-marker-alt mr-2 text-orange-500"></i>
                                    <?php echo htmlspecialchars($booking['location']); ?>
                                </p>
                            </div>
                        </div>

                        <div class="flex flex-col sm:flex-row items-start sm:items-center gap-3">
                            <div class="text-right">
                                <div class="text-sm text-gray-500 mb-1">Booking ID</div>
                                <div class="font-mono font-bold text-gray-900">#<?php echo str_pad($booking['id'], 6, '0', STR_PAD_LEFT); ?></div>
                            </div>
                            <span class="px-4 py-2 rounded-full text-sm font-bold
                                <?php
                                switch($booking['status']) {
                                    case 'confirmed': echo 'bg-green-100 text-green-800'; break;
                                    case 'pending': echo 'bg-yellow-100 text-yellow-800'; break;
                                    case 'cancelled': echo 'bg-red-100 text-red-800'; break;
                                    default: echo 'bg-gray-100 text-gray-800';
                                }
                                ?>">
                                <i class="fas fa-circle mr-2 text-xs"></i><?php echo ucfirst($booking['status']); ?>
                            </span>
                        </div>
                    </div>

                    <!-- Booking Details Grid -->
                    <div class="grid grid-cols-1 md:grid-cols-2 lg:grid-cols-4 gap-6 mb-6">
                        <div class="bg-gradient-to-r from-blue-50 to-blue-100 p-4 rounded-xl">
                            <div class="flex items-center mb-2">
                                <i class="fas fa-calendar-check text-blue-600 mr-2"></i>
                                <span class="text-sm font-semibold text-blue-800">Check-in</span>
                            </div>
                            <div class="text-lg font-bold text-blue-900"><?php echo date('M j, Y', strtotime($booking['check_in'])); ?></div>
                            <div class="text-sm text-blue-600"><?php echo date('l', strtotime($booking['check_in'])); ?></div>
                        </div>

                        <div class="bg-gradient-to-r from-purple-50 to-purple-100 p-4 rounded-xl">
                            <div class="flex items-center mb-2">
                                <i class="fas fa-calendar-times text-purple-600 mr-2"></i>
                                <span class="text-sm font-semibold text-purple-800">Check-out</span>
                            </div>
                            <div class="text-lg font-bold text-purple-900"><?php echo date('M j, Y', strtotime($booking['check_out'])); ?></div>
                            <div class="text-sm text-purple-600"><?php echo date('l', strtotime($booking['check_out'])); ?></div>
                        </div>

                        <div class="bg-gradient-to-r from-green-50 to-green-100 p-4 rounded-xl">
                            <div class="flex items-center mb-2">
                                <i class="fas fa-users text-green-600 mr-2"></i>
                                <span class="text-sm font-semibold text-green-800">Guests</span>
                            </div>
                            <div class="text-lg font-bold text-green-900"><?php echo $booking['guests']; ?> Guest<?php echo $booking['guests'] > 1 ? 's' : ''; ?></div>
                            <div class="text-sm text-green-600"><?php echo htmlspecialchars($booking['room_type']); ?></div>
                        </div>

                        <div class="bg-gradient-to-r from-orange-50 to-orange-100 p-4 rounded-xl">
                            <div class="flex items-center mb-2">
                                <i class="fas fa-tag text-orange-600 mr-2"></i>
                                <span class="text-sm font-semibold text-orange-800">Total Amount</span>
                            </div>
                            <div class="text-lg font-bold text-orange-900">₱<?php echo number_format($booking['total_amount']); ?></div>
                            <div class="text-sm text-orange-600">Fully Paid</div>
                        </div>
                    </div>

                    <!-- Action Buttons -->
                    <div class="flex flex-wrap gap-3 pt-4 border-t border-gray-200">
                        <a href="booking-confirmation.php?id=<?php echo $booking['id']; ?>"
                           class="flex items-center bg-blue-600 hover:bg-blue-700 text-white px-4 py-2 rounded-lg text-sm font-medium transition-all duration-200 transform hover:scale-105">
                            <i class="fas fa-eye mr-2"></i>View Details
                        </a>

                        <a href="download-schedule.php?id=<?php echo $booking['id']; ?>"
                           class="flex items-center bg-purple-600 hover:bg-purple-700 text-white px-4 py-2 rounded-lg text-sm font-medium transition-all duration-200 transform hover:scale-105">
                            <i class="fas fa-download mr-2"></i>Download Schedule
                        </a>

                        <?php if ($booking['status'] === 'pending'): ?>
                        <a href="make-payment.php?id=<?php echo $booking['id']; ?>"
                           class="flex items-center bg-green-600 hover:bg-green-700 text-white px-4 py-2 rounded-lg text-sm font-medium transition-all duration-200 transform hover:scale-105">
                            <i class="fas fa-credit-card mr-2"></i>Complete Payment
                        </a>

                        <form method="POST" class="inline-block" onsubmit="return confirm('Are you sure you want to cancel this booking? This action cannot be undone.')">
                            <input type="hidden" name="booking_id" value="<?php echo $booking['id']; ?>">
                            <button type="submit" name="cancel_booking"
                                    class="flex items-center bg-red-100 hover:bg-red-200 text-red-700 px-4 py-2 rounded-lg text-sm font-medium transition-all duration-200">
                                <i class="fas fa-times mr-2"></i>Cancel Booking
                            </button>
                        </form>
                        <?php endif; ?>

                        <div class="ml-auto text-sm text-gray-500 flex items-center">
                            <i class="fas fa-clock mr-1"></i>
                            Booked on <?php echo date('M j, Y', strtotime($booking['created_at'])); ?>
                        </div>
                    </div>
                </div>
            </div>
            <?php endwhile; ?>
        </div>
        <?php else: ?>
        <!-- Empty State -->
        <div class="bg-white rounded-2xl shadow-xl p-12 text-center">
            <div class="max-w-md mx-auto">
                <div class="bg-gradient-to-r from-orange-100 to-orange-200 w-24 h-24 rounded-full flex items-center justify-center mx-auto mb-6">
                    <i class="fas fa-calendar-times text-4xl text-orange-600"></i>
                </div>
                <h3 class="text-2xl font-bold text-gray-900 mb-4">No Reservations Yet</h3>
                <p class="text-gray-600 mb-8 leading-relaxed">You haven't made any resort reservations yet. Start your beach adventure by booking your first stay at Bahandi sa Baybayon Resort!</p>
                <div class="space-y-4">
                    <a href="resort-details.php?id=1" class="inline-flex items-center bg-gradient-to-r from-orange-600 to-orange-700 hover:from-orange-700 hover:to-orange-800 text-white font-bold py-4 px-8 rounded-xl transition-all duration-300 transform hover:scale-105 hover:shadow-lg">
                        <i class="fas fa-surfing mr-2"></i>Book Your Surf Stay
                    </a>
                    <p class="text-sm text-gray-500">Experience world-class waves and luxury accommodations</p>
                </div>
            </div>
        </div>
        <?php endif; ?>
    </div>
</div>

<script>
// Booking filtering functionality
function filterBookings(status) {
    const cards = document.querySelectorAll('.booking-card');
    const tabs = document.querySelectorAll('[id^="tab-"]');

    // Update tab styles
    tabs.forEach(tab => {
        tab.className = 'px-6 py-3 rounded-xl font-semibold transition-all duration-300 bg-gray-100 text-gray-600 hover:bg-gray-200';
    });

    // Highlight active tab
    const activeTab = document.getElementById('tab-' + status);
    if (status === 'all') {
        activeTab.className = 'px-6 py-3 rounded-xl font-semibold transition-all duration-300 bg-orange-100 text-orange-800';
    } else {
        activeTab.className = 'px-6 py-3 rounded-xl font-semibold transition-all duration-300 bg-' + getStatusColor(status) + '-100 text-' + getStatusColor(status) + '-800';
    }

    // Filter cards
    cards.forEach(card => {
        if (status === 'all' || card.classList.contains('status-' + status)) {
            card.style.display = 'block';
            setTimeout(() => {
                card.style.opacity = '1';
                card.style.transform = 'translateY(0)';
            }, 10);
        } else {
            card.style.opacity = '0';
            card.style.transform = 'translateY(-20px)';
            setTimeout(() => {
                card.style.display = 'none';
            }, 300);
        }
    });
}

function getStatusColor(status) {
    switch(status) {
        case 'confirmed': return 'green';
        case 'pending': return 'yellow';
        case 'cancelled': return 'red';
        default: return 'gray';
    }
}

// Initialize with all bookings visible
document.addEventListener('DOMContentLoaded', function() {
    filterBookings('all');
});
</script>

<?php include 'includes/footer.php'; ?>



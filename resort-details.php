<?php
$page_title = 'Resort Details';
include 'includes/header.php';

$id = isset($_GET['id']) ? (int)$_GET['id'] : 0;
$check_in = isset($_GET['check_in']) ? sanitize($_GET['check_in']) : '';
$check_out = isset($_GET['check_out']) ? sanitize($_GET['check_out']) : '';
$guests = isset($_GET['guests']) ? (int)$_GET['guests'] : 1;

// Get resort details
$query = "SELECT * FROM resorts WHERE id = ? AND status = 'active'";
$stmt = mysqli_prepare($conn, $query);
mysqli_stmt_bind_param($stmt, "i", $id);
mysqli_stmt_execute($stmt);
$result = mysqli_stmt_get_result($stmt);
$resort = mysqli_fetch_assoc($result);

if (!$resort) {
    echo '<div class="max-w-4xl mx-auto px-4 py-8 text-center"><h1 class="text-2xl font-bold text-red-600">Resort not found</h1></div>';
    include 'includes/footer.php';
    exit;
}

// Get available rooms
$rooms_query = "SELECT * FROM rooms WHERE resort_id = ? AND status = 'available' ORDER BY price_per_night ASC";
$rooms_stmt = mysqli_prepare($conn, $rooms_query);
mysqli_stmt_bind_param($rooms_stmt, "i", $id);
mysqli_stmt_execute($rooms_stmt);
$rooms_result = mysqli_stmt_get_result($rooms_stmt);
?>

<div class="min-h-screen bg-gradient-to-br from-orange-50 via-white to-orange-50">
    <!-- Resort Header -->
    <div class="bg-white rounded-2xl shadow-xl overflow-hidden mb-8 mx-4 mt-8">
        <div class="relative h-64 lg:h-80 overflow-hidden">
            <?php if ($resort['image']): ?>
                <img src="images/<?php echo htmlspecialchars($resort['image']); ?>"
                     alt="<?php echo htmlspecialchars($resort['name']); ?>"
                     class="w-full h-full object-cover"
                     onerror="this.onerror=null; this.src='https://images.unsplash.com/photo-1571003123894-1f0594d2b5d9?w=800&h=600&fit=crop&crop=center';">
            <?php else: ?>
                <img src="https://images.unsplash.com/photo-1571003123894-1f0594d2b5d9?w=800&h=600&fit=crop&crop=center"
                     alt="<?php echo htmlspecialchars($resort['name']); ?>"
                     class="w-full h-full object-cover"
                     onerror="this.onerror=null; this.src='https://images.unsplash.com/photo-1566073771259-6a8506099945?w=800&h=600&fit=crop&crop=center';">
            <?php endif; ?>
            <div class="absolute inset-0 bg-black bg-opacity-30"></div>
            <div class="absolute bottom-6 left-6 text-white z-10">
                <h1 class="text-4xl lg:text-5xl font-bold drop-shadow-lg mb-2"><?php echo htmlspecialchars($resort['name']); ?></h1>
                <div class="flex items-center">
                    <i class="fas fa-map-marker-alt mr-2 text-white"></i>
                    <span class="text-lg font-medium"><?php echo htmlspecialchars($resort['location']); ?></span>
                </div>
            </div>
        </div>
        <div class="p-6 lg:p-8">
            <div class="grid grid-cols-1 lg:grid-cols-2 gap-8">
                <div>
                    <div class="flex items-center mb-4">
                        <div class="bg-gradient-to-r from-orange-600 to-orange-700 w-12 h-12 rounded-xl flex items-center justify-center mr-4">
                            <i class="fas fa-info-circle text-white text-xl"></i>
                        </div>
                        <h2 class="text-2xl lg:text-3xl font-bold text-gray-900"><?php echo htmlspecialchars($resort['name']); ?></h2>
                    </div>
                    <p class="text-gray-600 mb-6 flex items-center text-lg">
                        <i class="fas fa-map-marker-alt mr-3 text-orange-500 text-xl"></i><?php echo htmlspecialchars($resort['location']); ?>
                    </p>
                    <p class="text-gray-700 mb-6 leading-relaxed text-lg"><?php echo htmlspecialchars($resort['description']); ?></p>

                    <?php if ($resort['amenities']): ?>
                    <div class="mb-6">
                        <h3 class="text-xl font-bold mb-4 text-gray-900">Amenities & Features</h3>
                        <div class="flex flex-wrap gap-3">
                            <?php
                            $amenities = explode(',', $resort['amenities']);
                            foreach ($amenities as $amenity):
                            ?>
                            <span class="bg-gradient-to-r from-orange-100 to-orange-200 text-orange-800 px-4 py-2 rounded-full text-sm font-semibold shadow-sm"><?php echo trim($amenity); ?></span>
                            <?php endforeach; ?>
                        </div>
                    </div>
                    <?php endif; ?>

                    <!-- Contact Information -->
                    <div class="bg-gradient-to-r from-green-50 to-orange-50 rounded-2xl p-6 mb-6 border border-green-100">
                        <h3 class="text-xl font-bold mb-4 text-gray-900 flex items-center">
                            <i class="fas fa-address-book mr-3 text-green-600"></i>Contact Information
                        </h3>
                        <div class="space-y-3">
                            <?php if ($resort['phone']): ?>
                            <div class="flex items-center text-gray-700">
                                <i class="fas fa-phone mr-3 text-green-500 text-lg"></i>
                                <a href="tel:<?php echo htmlspecialchars($resort['phone']); ?>" class="hover:text-green-600 transition-colors font-medium">
                                    <?php echo htmlspecialchars($resort['phone']); ?>
                                </a>
                            </div>
                            <?php endif; ?>
                            <?php if ($resort['email']): ?>
                            <div class="flex items-center text-gray-700">
                                <i class="fas fa-envelope mr-3 text-orange-500 text-lg"></i>
                                <a href="mailto:<?php echo htmlspecialchars($resort['email']); ?>" class="hover:text-orange-600 transition-colors font-medium">
                                    <?php echo htmlspecialchars($resort['email']); ?>
                                </a>
                            </div>
                            <?php endif; ?>
                            <?php if ($resort['address']): ?>
                            <div class="flex items-start text-gray-700">
                                <i class="fas fa-map-marker-alt mr-3 text-red-500 text-lg mt-0.5"></i>
                                <span class="leading-relaxed"><?php echo htmlspecialchars($resort['address']); ?></span>
                            </div>
                            <?php endif; ?>
                        </div>

                        <!-- Contact Button -->
                        <div class="mt-6 pt-4 border-t border-gray-200">
                            <button onclick="openContactModal(<?php echo $resort['id']; ?>, '<?php echo addslashes(htmlspecialchars($resort['name'])); ?>')"
                                    class="w-full bg-gradient-to-r from-green-500 to-green-600 hover:from-green-600 hover:to-green-700 text-white font-semibold py-3 px-6 rounded-xl transition-all duration-300 transform hover:scale-105 hover:shadow-lg flex items-center justify-center">
                                <i class="fas fa-envelope mr-2"></i>Contact This Resort
                            </button>
                        </div>
                    </div>
                </div>

                <div class="bg-gradient-to-br from-gray-50 to-orange-50 rounded-2xl p-6 lg:p-8">
                    <div class="flex items-center mb-6">
                        <div class="bg-gradient-to-r from-green-600 to-green-700 w-12 h-12 rounded-xl flex items-center justify-center mr-4">
                            <i class="fas fa-calendar-check text-white text-xl"></i>
                        </div>
                        <h3 class="text-xl lg:text-2xl font-bold text-gray-900">Book Your Stay</h3>
                    </div>
                    <form action="booking.php" method="GET" class="space-y-6">
                        <input type="hidden" name="resort_id" value="<?php echo $resort['id']; ?>">

                        <div>
                            <label class="block text-sm font-semibold text-gray-700 mb-2">Check-in Date</label>
                            <input type="date" name="check_in" value="<?php echo $check_in; ?>" class="w-full px-4 py-3 border-2 border-gray-200 rounded-xl focus:ring-4 focus:ring-orange-500 focus:border-transparent transition-all duration-200 text-gray-700" min="<?php echo date('Y-m-d'); ?>" required>
                        </div>

                        <div>
                            <label class="block text-sm font-semibold text-gray-700 mb-2">Check-out Date</label>
                            <input type="date" name="check_out" value="<?php echo $check_out; ?>" class="w-full px-4 py-3 border-2 border-gray-200 rounded-xl focus:ring-4 focus:ring-orange-500 focus:border-transparent transition-all duration-200 text-gray-700" min="<?php echo date('Y-m-d', strtotime('+1 day')); ?>" required>
                        </div>

                        <div>
                            <label class="block text-sm font-semibold text-gray-700 mb-2">Number of Guests</label>
                            <select name="guests" class="w-full px-4 py-3 border-2 border-gray-200 rounded-xl focus:ring-4 focus:ring-orange-500 focus:border-transparent transition-all duration-200 text-gray-700" required>
                                <?php for ($i = 1; $i <= $resort['max_guests']; $i++): ?>
                                    <option value="<?php echo $i; ?>" <?php echo $guests == $i ? 'selected' : ''; ?>>
                                        <?php echo $i; ?> Guest<?php echo $i > 1 ? 's' : ''; ?>
                                    </option>
                                <?php endfor; ?>
                            </select>
                        </div>

                        <button type="submit" class="w-full bg-gradient-to-r from-green-600 to-green-700 hover:from-green-700 hover:to-green-800 text-white font-bold py-4 px-6 rounded-xl transition-all duration-300 transform hover:scale-105 hover:shadow-lg">
                            <i class="fas fa-calendar-check mr-2"></i>Check Availability & Book
                        </button>
                    </form>
                </div>
            </div>
        </div>
    </div>

    <!-- Available Rooms -->
    <div class="bg-white rounded-2xl shadow-xl p-6 lg:p-8 mx-4 mb-8">
        <div class="flex items-center mb-8">
            <div class="bg-gradient-to-r from-purple-600 to-purple-700 w-12 h-12 rounded-xl flex items-center justify-center mr-4">
                <i class="fas fa-bed text-white text-xl"></i>
            </div>
            <h3 class="text-2xl lg:text-3xl font-bold text-gray-900">Available Rooms</h3>
        </div>

        <?php if (mysqli_num_rows($rooms_result) > 0): ?>
        <div class="grid grid-cols-1 md:grid-cols-2 gap-6">
            <?php while ($room = mysqli_fetch_assoc($rooms_result)): ?>
            <?php
                $roomType = strtolower($room['room_type']);
                $roomImages = [
                    'deluxe room' => ['deluxeroom1.jpg', 'deluxeroom2.jpg', 'deluxeroom3.jpg'],
                    'family suite' => ['familysuite1.jpg', 'familysuite2.jpeg', 'familysuite3.jpg'],
                    'standard room' => ['standardroom1.jpg', 'standardroom2.jpg', 'standardroom3.jpg'],
                ];
                $imgSrc = null;
                if (isset($roomImages[$roomType])) {
                    $imgList = $roomImages[$roomType];
                    $imgSrc = 'images/' . $imgList[array_rand($imgList)];
                }
            ?>
            <div class="border-2 border-gray-100 rounded-2xl p-6 hover:border-orange-300 hover:shadow-lg transition-all duration-300 group">
                <?php if ($imgSrc): ?>
                <img src="<?php echo $imgSrc; ?>" alt="<?php echo htmlspecialchars($room['room_type']); ?>" class="w-full h-48 object-cover rounded-xl mb-4 border border-orange-100">
                <?php endif; ?>
                <div class="flex justify-between items-start mb-4">
                    <h4 class="text-xl font-bold text-gray-900 group-hover:text-orange-600 transition-colors"><?php echo htmlspecialchars($room['room_type']); ?></h4>
                    <div class="text-right">
                        <span class="text-2xl font-bold text-orange-600">₱<?php echo number_format($room['price_per_night']); ?></span>
                        <p class="text-sm text-gray-500">per night</p>
                    </div>
                </div>
                <p class="text-gray-600 mb-4 flex items-center">
                    <i class="fas fa-users mr-2 text-orange-500"></i>Sleeps up to <?php echo $room['capacity']; ?> guests
                </p>
                <div class="flex items-center text-green-600 font-semibold">
                    <i class="fas fa-check-circle mr-2"></i>Available Now
                </div>
            </div>
            <?php endwhile; ?>
        </div>
        <?php else: ?>
        <div class="text-center py-12">
            <div class="bg-gray-50 rounded-2xl p-8 max-w-md mx-auto">
                <i class="fas fa-bed text-5xl text-gray-300 mb-4"></i>
                <h4 class="text-xl font-bold text-gray-600 mb-2">No Rooms Available</h4>
                <p class="text-gray-500">Sorry, there are currently no rooms available at this resort.</p>
            </div>
        </div>
        <?php endif; ?>
    </div>
</div>

<!-- Contact Modal -->
<div id="contactModal" class="fixed inset-0 bg-black bg-opacity-50 hidden z-50 flex items-center justify-center p-4">
    <div class="bg-white rounded-2xl max-w-md w-full max-h-[90vh] overflow-y-auto">
        <div class="p-6">
            <div class="flex justify-between items-center mb-6">
                <h3 class="text-xl font-bold text-gray-900 flex items-center">
                    <i class="fas fa-envelope mr-3 text-orange-600"></i>Contact Resort
                </h3>
                <button onclick="closeContactModal()" class="text-gray-400 hover:text-gray-600 transition-colors">
                    <i class="fas fa-times text-xl"></i>
                </button>
            </div>

            <div id="contactForm">
                <form id="contactFormData" onsubmit="submitContactForm(event)">
                    <input type="hidden" id="contactResortId" name="resort_id">

                    <div class="mb-4">
                        <label for="contactName" class="block text-sm font-semibold text-gray-700 mb-2">Your Name *</label>
                        <input type="text" id="contactName" name="name" required
                               class="w-full px-4 py-3 border border-gray-300 rounded-xl focus:ring-2 focus:ring-orange-500 focus:border-transparent transition-all"
                               placeholder="Enter your full name">
                    </div>

                    <div class="mb-4">
                        <label for="contactEmail" class="block text-sm font-semibold text-gray-700 mb-2">Email Address *</label>
                        <input type="email" id="contactEmail" name="email" required
                               class="w-full px-4 py-3 border border-gray-300 rounded-xl focus:ring-2 focus:ring-orange-500 focus:border-transparent transition-all"
                               placeholder="your.email@example.com">
                    </div>

                    <div class="mb-4">
                        <label for="contactPhone" class="block text-sm font-semibold text-gray-700 mb-2">Phone Number</label>
                        <input type="tel" id="contactPhone" name="phone"
                               class="w-full px-4 py-3 border border-gray-300 rounded-xl focus:ring-2 focus:ring-orange-500 focus:border-transparent transition-all"
                               placeholder="+63 123 456 7890">
                    </div>

                    <div class="mb-6">
                        <label for="contactMessage" class="block text-sm font-semibold text-gray-700 mb-2">Message *</label>
                        <textarea id="contactMessage" name="message" rows="4" required
                                  class="w-full px-4 py-3 border border-gray-300 rounded-xl focus:ring-2 focus:ring-orange-500 focus:border-transparent transition-all resize-none"
                                  placeholder="Tell us about your inquiry..."></textarea>
                    </div>

                    <div class="flex gap-3">
                        <button type="button" onclick="closeContactModal()"
                                class="flex-1 bg-gray-200 hover:bg-gray-300 text-gray-800 font-semibold py-3 px-6 rounded-xl transition-all duration-300">
                            Cancel
                        </button>
                        <button type="submit"
                                class="flex-1 bg-gradient-to-r from-orange-500 to-orange-600 hover:from-orange-600 hover:to-orange-700 text-white font-semibold py-3 px-6 rounded-xl transition-all duration-300 transform hover:scale-105">
                            <i class="fas fa-paper-plane mr-2"></i>Send Message
                        </button>
                    </div>
                </form>
            </div>

            <!-- Success Message -->
            <div id="contactSuccess" class="hidden text-center py-8">
                <div class="bg-green-50 rounded-2xl p-6 border border-green-200">
                    <i class="fas fa-check-circle text-4xl text-green-500 mb-4"></i>
                    <h4 class="text-xl font-bold text-green-800 mb-2">Message Sent Successfully!</h4>
                    <p class="text-green-700 mb-4">Thank you for contacting us. We'll get back to you within 24 hours.</p>
                    <button onclick="closeContactModal()"
                            class="bg-green-500 hover:bg-green-600 text-white font-semibold py-2 px-6 rounded-xl transition-colors">
                        Close
                    </button>
                </div>
            </div>
        </div>
    </div>
</div>

<script>
// Contact Modal Functions
function openContactModal(resortId, resortName) {
    document.getElementById('contactResortId').value = resortId;
    document.getElementById('contactModal').classList.remove('hidden');
    document.body.style.overflow = 'hidden';
    document.getElementById('contactName').focus();
}

function closeContactModal() {
    document.getElementById('contactModal').classList.add('hidden');
    document.body.style.overflow = 'auto';
    // Reset form
    document.getElementById('contactFormData').reset();
    document.getElementById('contactForm').classList.remove('hidden');
    document.getElementById('contactSuccess').classList.add('hidden');
}

function submitContactForm(event) {
    event.preventDefault();

    const formData = new FormData(event.target);
    const submitButton = event.target.querySelector('button[type="submit"]');
    const originalText = submitButton.innerHTML;

    // Show loading state
    submitButton.innerHTML = '<i class="fas fa-spinner fa-spin mr-2"></i>Sending...';
    submitButton.disabled = true;

    fetch('process-contact.php', {
        method: 'POST',
        body: formData
    })
    .then(response => {
        if (!response.ok) {
            throw new Error(`HTTP error! status: ${response.status}`);
        }
        return response.json();
    })
    .then(data => {
        if (data.success) {
            document.getElementById('contactForm').classList.add('hidden');
            document.getElementById('contactSuccess').classList.remove('hidden');
        } else {
            alert('Error: ' + (data.message || 'Failed to send message'));
        }
    })
    .catch(error => {
        console.error('Error:', error);
        let errorMessage = 'An error occurred while sending your message. Please try again.';

        if (error.message.includes('Failed to fetch') || error.message.includes('NetworkError')) {
            errorMessage = 'Network error. Please check your internet connection and try again.';
        } else if (error.message.includes('HTTP error')) {
            errorMessage = 'Server error. Please try again later.';
        }

        alert(errorMessage);
    })
    .finally(() => {
        submitButton.innerHTML = originalText;
        submitButton.disabled = false;
    });
}

// Close modal when clicking outside
document.getElementById('contactModal').addEventListener('click', function(e) {
    if (e.target === this) {
        closeContactModal();
    }
});

// Close modal on escape key
document.addEventListener('keydown', function(e) {
    if (e.key === 'Escape' && !document.getElementById('contactModal').classList.contains('hidden')) {
        closeContactModal();
    }
});
</script>

<?php include 'includes/footer.php'; ?>



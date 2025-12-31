<?php
require_once 'config.php';

// Get filter parameters
$check_in = isset($_GET['check_in']) ? $_GET['check_in'] : '';
$check_out = isset($_GET['check_out']) ? $_GET['check_out'] : '';
$guests = isset($_GET['guests']) ? (int)$_GET['guests'] : 1;
$room_type = isset($_GET['room_type']) ? $_GET['room_type'] : '';
$max_price = isset($_GET['max_price']) ? (float)$_GET['max_price'] : 0;

// Build query for available rooms
$query = "SELECT r.*, res.name as resort_name, res.location, res.image as resort_image
          FROM rooms r
          JOIN resorts res ON r.resort_id = res.id
          WHERE r.status = 'available'";

$params = [];
$types = '';

if ($room_type) {
    $query .= " AND r.room_type = ?";
    $params[] = $room_type;
    $types .= 's';
}

if ($max_price > 0) {
    $query .= " AND r.price_per_night <= ?";
    $params[] = $max_price;
    $types .= 'd';
}

if ($check_in && $check_out) {
    // Check for booking conflicts
    $query .= " AND r.id NOT IN (
        SELECT b.room_id FROM bookings b
        WHERE b.status IN ('confirmed', 'pending')
        AND (
            (b.check_in <= ? AND b.check_out > ?) OR
            (b.check_in < ? AND b.check_out >= ?) OR
            (b.check_in >= ? AND b.check_out <= ?)
        )
    )";
    $params = array_merge($params, [$check_in, $check_in, $check_out, $check_out, $check_in, $check_out]);
    $types .= 'ssssss';
}

$query .= " ORDER BY r.price_per_night ASC";

$stmt = $conn->prepare($query);
if (!empty($params)) {
    $stmt->bind_param($types, ...$params);
}
$stmt->execute();
$rooms = $stmt->get_result()->fetch_all(MYSQLI_ASSOC);

// Get room types for filter
$room_types_query = "SELECT DISTINCT room_type FROM rooms ORDER BY room_type";
$room_types = $conn->query($room_types_query)->fetch_all(MYSQLI_ASSOC);

// Calculate number of nights if dates are provided
$nights = 0;
if ($check_in && $check_out) {
    $check_in_date = new DateTime($check_in);
    $check_out_date = new DateTime($check_out);
    $nights = $check_out_date->diff($check_in_date)->days;
}
?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Available Rooms - Resort Booking</title>
    <script src="https://cdn.tailwindcss.com"></script>
    <link href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.0.0/css/all.min.css" rel="stylesheet">
</head>
<body class="bg-gradient-to-br from-orange-50 to-orange-100 min-h-screen">
    <?php include 'includes/header.php'; ?>

    <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8 py-8">
        <div class="mb-8">
            <h1 class="text-3xl font-bold text-gray-900 mb-2">Available Rooms</h1>
            <p class="text-gray-600">Find and book your perfect accommodation</p>
        </div>

        <!-- Search Filters -->
        <div class="bg-white rounded-lg shadow-md p-6 mb-8">
            <form method="GET" class="grid grid-cols-1 md:grid-cols-2 lg:grid-cols-5 gap-4">
                <div>
                    <label for="check_in" class="block text-sm font-medium text-gray-700 mb-1">Check-in Date</label>
                    <input type="date" id="check_in" name="check_in" value="<?php echo $check_in; ?>"
                           class="w-full border border-gray-300 rounded-md px-3 py-2 focus:outline-none focus:ring-2 focus:ring-orange-500">
                </div>

                <div>
                    <label for="check_out" class="block text-sm font-medium text-gray-700 mb-1">Check-out Date</label>
                    <input type="date" id="check_out" name="check_out" value="<?php echo $check_out; ?>"
                           class="w-full border border-gray-300 rounded-md px-3 py-2 focus:outline-none focus:ring-2 focus:ring-orange-500">
                </div>

                <div>
                    <label for="guests" class="block text-sm font-medium text-gray-700 mb-1">Guests</label>
                    <select id="guests" name="guests" class="w-full border border-gray-300 rounded-md px-3 py-2 focus:outline-none focus:ring-2 focus:ring-orange-500">
                        <?php for ($i = 1; $i <= 10; $i++): ?>
                            <option value="<?php echo $i; ?>" <?php echo $guests == $i ? 'selected' : ''; ?>><?php echo $i; ?> Guest<?php echo $i > 1 ? 's' : ''; ?></option>
                        <?php endfor; ?>
                    </select>
                </div>

                <div>
                    <label for="room_type" class="block text-sm font-medium text-gray-700 mb-1">Room Type</label>
                    <select id="room_type" name="room_type" class="w-full border border-gray-300 rounded-md px-3 py-2 focus:outline-none focus:ring-2 focus:ring-orange-500">
                        <option value="">All Types</option>
                        <?php foreach ($room_types as $type): ?>
                            <option value="<?php echo $type['room_type']; ?>" <?php echo $room_type == $type['room_type'] ? 'selected' : ''; ?>>
                                <?php echo ucfirst($type['room_type']); ?>
                            </option>
                        <?php endforeach; ?>
                    </select>
                </div>

                <div class="flex items-end">
                    <button type="submit" class="w-full bg-orange-600 text-white px-4 py-2 rounded-md hover:bg-orange-700 focus:outline-none focus:ring-2 focus:ring-orange-500">
                        <i class="fas fa-search mr-2"></i>Search
                    </button>
                </div>
            </form>

            <!-- Active Filters -->
            <?php if ($check_in || $check_out || $guests > 1 || $room_type || $max_price > 0): ?>
                <div class="mt-4 pt-4 border-t border-gray-200">
                    <div class="flex flex-wrap gap-2">
                        <span class="text-sm text-gray-600">Active filters:</span>
                        <?php if ($check_in && $check_out): ?>
                            <span class="inline-flex items-center px-2 py-1 rounded-full text-xs bg-orange-100 text-orange-800">
                                <?php echo date('M d', strtotime($check_in)); ?> - <?php echo date('M d, Y', strtotime($check_out)); ?>
                                <a href="?<?php echo http_build_query(array_diff_key($_GET, ['check_in' => '', 'check_out' => ''])); ?>" class="ml-1">
                                    <i class="fas fa-times"></i>
                                </a>
                            </span>
                        <?php endif; ?>
                        <?php if ($guests > 1): ?>
                            <span class="inline-flex items-center px-2 py-1 rounded-full text-xs bg-orange-100 text-orange-800">
                                <?php echo $guests; ?> guests
                                <a href="?<?php echo http_build_query(array_diff_key($_GET, ['guests' => ''])); ?>" class="ml-1">
                                    <i class="fas fa-times"></i>
                                </a>
                            </span>
                        <?php endif; ?>
                        <?php if ($room_type): ?>
                            <span class="inline-flex items-center px-2 py-1 rounded-full text-xs bg-orange-100 text-orange-800">
                                <?php echo ucfirst($room_type); ?>
                                <a href="?<?php echo http_build_query(array_diff_key($_GET, ['room_type' => ''])); ?>" class="ml-1">
                                    <i class="fas fa-times"></i>
                                </a>
                            </span>
                        <?php endif; ?>
                        <a href="rooms.php" class="text-sm text-orange-600 hover:text-orange-800">Clear all</a>
                    </div>
                </div>
            <?php endif; ?>
        </div>

        <!-- Results Summary -->
        <div class="mb-6">
            <p class="text-gray-600">
                <?php if (empty($rooms)): ?>
                    No rooms available matching your criteria.
                <?php else: ?>
                    Found <?php echo count($rooms); ?> available room<?php echo count($rooms) > 1 ? 's' : ''; ?>
                    <?php if ($nights > 0): ?>
                        for <?php echo $nights; ?> night<?php echo $nights > 1 ? 's' : ''; ?>
                    <?php endif; ?>
                <?php endif; ?>
            </p>
        </div>

        <!-- Rooms Grid -->
        <?php if (!empty($rooms)): ?>
            <div class="grid grid-cols-1 md:grid-cols-2 lg:grid-cols-3 gap-6">
                <?php foreach ($rooms as $room): ?>
                    <div class="bg-white rounded-lg shadow-md overflow-hidden hover:shadow-lg transition-shadow duration-300">
                        <div class="relative">
                            <?php if ($room['image']): ?>
                                <img src="<?php echo htmlspecialchars($room['image']); ?>"
                                     alt="<?php echo htmlspecialchars($room['room_type']); ?>"
                                     class="w-full h-48 object-cover"
                                     onerror="this.onerror=null; this.src='images/1.jpg';">
                            <?php elseif ($room['resort_image']): ?>
                                <img src="<?php echo htmlspecialchars($room['resort_image']); ?>"
                                     alt="<?php echo htmlspecialchars($room['room_type']); ?>"
                                     class="w-full h-48 object-cover"
                                     onerror="this.onerror=null; this.src='images/1.jpg';">
                            <?php else: ?>
                                <img src="images/1.jpg" alt="Room Image" class="w-full h-48 object-cover">
                            <?php endif; ?>
                            <div class="absolute top-4 right-4">
                                <span class="bg-green-500 text-white px-2 py-1 rounded-full text-xs font-medium">
                                    Available
                                </span>
                            </div>
                        </div>

                        <div class="p-6">
                            <div class="flex items-center mb-2">
                                <i class="fas fa-map-marker-alt text-gray-400 mr-1"></i>
                                <span class="text-sm text-gray-600"><?php echo htmlspecialchars($room['resort_name']); ?></span>
                            </div>

                            <h3 class="text-xl font-semibold text-gray-900 mb-2">
                                <?php echo ucfirst($room['room_type']); ?>
                            </h3>

                            <p class="text-gray-600 text-sm mb-4 line-clamp-2">
                                Comfortable <?php echo ucfirst($room['room_type']); ?> with all essential amenities.
                            </p>

                            <div class="flex items-center justify-between mb-4">
                                <div class="flex items-center space-x-4 text-sm text-gray-600">
                                    <span><i class="fas fa-users mr-1"></i> Max <?php echo $room['capacity']; ?> guests</span>
                                    <span><i class="fas fa-bed mr-1"></i> <?php echo ucfirst($room['room_type']); ?></span>
                                </div>
                            </div>

                            <div class="flex items-center justify-between">
                                <div>
                                    <span class="text-2xl font-bold text-gray-900">$<?php echo number_format($room['price_per_night'], 2); ?></span>
                                    <span class="text-gray-600 text-sm">/night</span>
                                    <?php if ($nights > 0): ?>
                                        <div class="text-sm text-gray-600">
                                            Total: $<?php echo number_format($room['price_per_night'] * $nights, 2); ?>
                                        </div>
                                    <?php endif; ?>
                                </div>

                                <a href="booking.php?room_id=<?php echo $room['id']; ?>&check_in=<?php echo $check_in; ?>&check_out=<?php echo $check_out; ?>&guests=<?php echo $guests; ?>"
                                   class="bg-orange-600 text-white px-4 py-2 rounded-md hover:bg-orange-700 transition-colors duration-200">
                                    Book Now
                                </a>
                            </div>
                        </div>
                    </div>
                <?php endforeach; ?>
            </div>
        <?php else: ?>
            <div class="bg-white rounded-lg shadow-md p-12 text-center">
                <i class="fas fa-search text-gray-300 text-6xl mb-4"></i>
                <h3 class="text-xl font-semibold text-gray-900 mb-2">No rooms found</h3>
                <p class="text-gray-600 mb-6">Try adjusting your search criteria or check different dates.</p>
                <a href="rooms.php" class="bg-orange-600 text-white px-6 py-3 rounded-md hover:bg-orange-700">
                    <i class="fas fa-refresh mr-2"></i>Clear Filters
                </a>
            </div>
        <?php endif; ?>
    </div>

    <?php include 'includes/footer.php'; ?>
</body>
</html>



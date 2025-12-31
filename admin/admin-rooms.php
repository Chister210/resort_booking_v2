<?php
// Check if user is admin
require_once 'admin-config.php';

if (!is_logged_in() || !is_admin()) {
    redirect('admin-login.php');
}

// Handle room updates
if ($_SERVER['REQUEST_METHOD'] === 'POST' && isset($_POST['update_room'])) {
    $room_id = (int)$_POST['room_id'];
    $price_per_night = (float)$_POST['price_per_night'];
    $status = sanitize($_POST['status']);

    $update_query = "UPDATE rooms SET price_per_night = ?, status = ? WHERE id = ?";
    $update_stmt = mysqli_prepare($conn, $update_query);
    mysqli_stmt_bind_param($update_stmt, "dsi", $price_per_night, $status, $room_id);
    mysqli_stmt_execute($update_stmt);

    $_SESSION['success'] = 'Room updated successfully!';
    redirect('/resort_booking_v2/admin/admin-rooms.php');
}

$page_title = 'Room Management';
include 'admin-header.php';

// Get all rooms with resort information
$query = "SELECT r.*, res.name as resort_name, res.location
          FROM rooms r
          JOIN resorts res ON r.resort_id = res.id
          ORDER BY res.name, r.room_type";

$result = mysqli_query($conn, $query);
?>

<div class="min-h-screen bg-gradient-to-br from-orange-50 via-white to-orange-50">
    <div class="max-w-7xl mx-auto px-4 py-8">
        <div class="mb-8">
            <h1 class="text-3xl md:text-4xl font-bold text-gray-900 mb-2">Room Management</h1>
            <p class="text-lg text-gray-600">Manage room availability, pricing, and status for Bahandi sa Baybayon Resort.</p>
        </div>

        <div class="bg-white rounded-2xl shadow-xl overflow-hidden">
            <div class="p-6 border-b border-gray-200">
                <h2 class="text-xl font-bold text-gray-900">All Rooms</h2>
            </div>

            <div class="overflow-x-auto">
                <table class="w-full">
                    <thead class="bg-gray-50">
                        <tr>
                            <th class="px-6 py-4 text-left text-xs font-medium text-gray-500 uppercase tracking-wider">Resort</th>
                            <th class="px-6 py-4 text-left text-xs font-medium text-gray-500 uppercase tracking-wider">Room Type</th>
                            <th class="px-6 py-4 text-left text-xs font-medium text-gray-500 uppercase tracking-wider">Capacity</th>
                            <th class="px-6 py-4 text-left text-xs font-medium text-gray-500 uppercase tracking-wider">Price/Night</th>
                            <th class="px-6 py-4 text-left text-xs font-medium text-gray-500 uppercase tracking-wider">Status</th>
                            <th class="px-6 py-4 text-left text-xs font-medium text-gray-500 uppercase tracking-wider">Actions</th>
                        </tr>
                    </thead>
                    <tbody class="bg-white divide-y divide-gray-200">
                        <?php while ($room = mysqli_fetch_assoc($result)): ?>
                        <tr class="hover:bg-gray-50">
                            <td class="px-6 py-4 whitespace-nowrap">
                                <div class="text-sm font-medium text-gray-900"><?php echo htmlspecialchars($room['resort_name']); ?></div>
                                <div class="text-sm text-gray-500"><?php echo htmlspecialchars($room['location']); ?></div>
                            </td>
                            <td class="px-6 py-4 whitespace-nowrap">
                                <div class="text-sm font-medium text-gray-900"><?php echo htmlspecialchars($room['room_type']); ?></div>
                            </td>
                            <td class="px-6 py-4 whitespace-nowrap">
                                <div class="text-sm text-gray-900">
                                    <i class="fas fa-users mr-1"></i>
                                    <?php echo $room['capacity']; ?> guests
                                </div>
                            </td>
                            <td class="px-6 py-4 whitespace-nowrap">
                                <div class="text-sm font-medium text-gray-900">₱<?php echo number_format($room['price_per_night']); ?></div>
                            </td>
                            <td class="px-6 py-4 whitespace-nowrap">
                                <span class="px-2 py-1 inline-flex text-xs leading-5 font-semibold rounded-full <?php
                                    echo $room['status'] === 'available' ? 'bg-green-100 text-green-800' : 'bg-red-100 text-red-800';
                                ?>">
                                    <?php echo ucfirst($room['status']); ?>
                                </span>
                            </td>
                            <td class="px-6 py-4 whitespace-nowrap text-sm font-medium">
                                <button onclick="openEditModal(<?php echo $room['id']; ?>, '<?php echo addslashes($room['room_type']); ?>', <?php echo $room['price_per_night']; ?>, '<?php echo $room['status']; ?>')" class="text-orange-600 hover:text-orange-900 mr-3">Edit</button>
                                <a href="admin-room-details.php?id=<?php echo $room['id']; ?>" class="text-gray-600 hover:text-gray-900">View Details</a>
                            </td>
                        </tr>
                        <?php endwhile; ?>
                    </tbody>
                </table>
            </div>

            <?php if (mysqli_num_rows($result) == 0): ?>
            <div class="text-center py-12">
                <i class="fas fa-bed text-6xl text-gray-300 mb-4"></i>
                <h3 class="text-xl font-semibold text-gray-600 mb-2">No rooms found</h3>
                <p class="text-gray-500">No rooms have been added to the system yet.</p>
            </div>
            <?php endif; ?>
        </div>
    </div>
</div>

<!-- Edit Room Modal -->
<div id="editModal" class="fixed inset-0 bg-gray-600 bg-opacity-50 overflow-y-auto h-full w-full hidden z-50">
    <div class="relative top-20 mx-auto p-5 border w-96 shadow-lg rounded-2xl bg-white">
        <div class="mt-3">
            <div class="flex items-center justify-between mb-4">
                <h3 class="text-lg font-bold text-gray-900">Edit Room</h3>
                <button onclick="closeEditModal()" class="text-gray-400 hover:text-gray-600">
                    <i class="fas fa-times"></i>
                </button>
            </div>
            <form method="POST" id="editForm">
                <input type="hidden" name="room_id" id="edit_room_id">
                <div class="mb-4">
                    <label class="block text-sm font-medium text-gray-700 mb-2">Room Type</label>
                    <input type="text" id="edit_room_type" class="w-full px-3 py-2 border border-gray-300 rounded-md bg-gray-100" readonly>
                </div>
                <div class="mb-4">
                    <label class="block text-sm font-medium text-gray-700 mb-2">Price per Night (₱)</label>
                    <input type="number" name="price_per_night" id="edit_price" step="0.01" min="0" class="w-full px-3 py-2 border border-gray-300 rounded-md focus:ring-2 focus:ring-orange-500 focus:border-transparent" required>
                </div>
                <div class="mb-6">
                    <label class="block text-sm font-medium text-gray-700 mb-2">Status</label>
                    <select name="status" id="edit_status" class="w-full px-3 py-2 border border-gray-300 rounded-md focus:ring-2 focus:ring-orange-500 focus:border-transparent" required>
                        <option value="available">Available</option>
                        <option value="booked">Booked</option>
                    </select>
                </div>
                <div class="flex justify-end space-x-3">
                    <button type="button" onclick="closeEditModal()" class="px-4 py-2 bg-gray-300 text-gray-700 rounded-md hover:bg-gray-400">Cancel</button>
                    <button type="submit" name="update_room" class="px-4 py-2 bg-orange-600 text-white rounded-md hover:bg-orange-700">Update Room</button>
                </div>
            </form>
        </div>
    </div>
</div>

<script>
function openEditModal(roomId, roomType, price, status) {
    document.getElementById('edit_room_id').value = roomId;
    document.getElementById('edit_room_type').value = roomType;
    document.getElementById('edit_price').value = price;
    document.getElementById('edit_status').value = status;
    document.getElementById('editModal').classList.remove('hidden');
}

function closeEditModal() {
    document.getElementById('editModal').classList.add('hidden');
}
</script>

<?php include '../includes/footer.php'; ?>


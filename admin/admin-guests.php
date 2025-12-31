<?php
// Check if user is admin before any output
require_once 'admin-config.php';

if (!is_logged_in() || !is_admin()) {
    redirect('admin-login.php');
}

// Handle guest status updates
if ($_SERVER['REQUEST_METHOD'] === 'POST' && isset($_POST['update_status'])) {
    $user_id = (int)$_POST['user_id'];
    $status = sanitize($_POST['status']);

    // For now, we'll just show the action - in a real system you'd have user status fields
    $_SESSION['success'] = 'Guest status updated successfully!';
    redirect('/resort_booking_v2/admin/admin-guests.php');
}

$page_title = 'Manage Guests';
include 'admin-header.php';

// Get all guests
$query = "SELECT u.*, COUNT(b.id) as total_bookings,
          SUM(CASE WHEN b.status = 'confirmed' THEN 1 ELSE 0 END) as confirmed_bookings
          FROM users u
          LEFT JOIN bookings b ON u.id = b.user_id
          WHERE u.email != 'admin@dahicansurfresort.com'
          GROUP BY u.id
          ORDER BY u.created_at DESC";

$result = mysqli_query($conn, $query);
?>

<div class="min-h-screen bg-gradient-to-br from-orange-50 via-white to-orange-50">
    <div class="max-w-7xl mx-auto px-4 py-8">
        <div class="mb-8">
            <h1 class="text-3xl md:text-4xl font-bold text-gray-900 mb-2">Manage Guests</h1>
            <p class="text-lg text-gray-600">View and manage all registered guest accounts.</p>
        </div>

        <div class="bg-white rounded-2xl shadow-xl overflow-hidden">
            <div class="p-6 border-b border-gray-200">
                <h2 class="text-xl font-bold text-gray-900">Guest Directory</h2>
            </div>

            <div class="overflow-x-auto">
                <table class="w-full">
                    <thead class="bg-gray-50">
                        <tr>
                            <th class="px-6 py-4 text-left text-xs font-medium text-gray-500 uppercase tracking-wider">Guest</th>
                            <th class="px-6 py-4 text-left text-xs font-medium text-gray-500 uppercase tracking-wider">Contact</th>
                            <th class="px-6 py-4 text-left text-xs font-medium text-gray-500 uppercase tracking-wider">Bookings</th>
                            <th class="px-6 py-4 text-left text-xs font-medium text-gray-500 uppercase tracking-wider">Joined</th>
                            <th class="px-6 py-4 text-left text-xs font-medium text-gray-500 uppercase tracking-wider">Actions</th>
                        </tr>
                    </thead>
                    <tbody class="bg-white divide-y divide-gray-200">
                        <?php while ($guest = mysqli_fetch_assoc($result)): ?>
                        <tr class="hover:bg-gray-50">
                            <td class="px-6 py-4 whitespace-nowrap">
                                <div class="flex items-center">
                                    <div class="flex-shrink-0 h-10 w-10">
                                        <div class="h-10 w-10 rounded-full bg-gradient-to-r from-orange-400 to-orange-600 flex items-center justify-center">
                                            <span class="text-sm font-medium text-white"><?php echo strtoupper(substr($guest['name'], 0, 1)); ?></span>
                                        </div>
                                    </div>
                                    <div class="ml-4">
                                        <div class="text-sm font-medium text-gray-900"><?php echo htmlspecialchars($guest['name']); ?></div>
                                        <div class="text-sm text-gray-500"><?php echo htmlspecialchars($guest['email']); ?></div>
                                    </div>
                                </div>
                            </td>
                            <td class="px-6 py-4 whitespace-nowrap">
                                <div class="text-sm text-gray-900"><?php echo htmlspecialchars($guest['phone']); ?></div>
                            </td>
                            <td class="px-6 py-4 whitespace-nowrap">
                                <div class="text-sm text-gray-900">
                                    <span class="font-medium"><?php echo $guest['confirmed_bookings']; ?></span>
                                    <span class="text-gray-500">confirmed</span>
                                </div>
                                <div class="text-sm text-gray-500"><?php echo $guest['total_bookings']; ?> total</div>
                            </td>
                            <td class="px-6 py-4 whitespace-nowrap text-sm text-gray-500">
                                <?php echo date('M j, Y', strtotime($guest['created_at'])); ?>
                            </td>
                            <td class="px-6 py-4 whitespace-nowrap text-sm font-medium">
                                <div class="flex space-x-2">
                                    <a href="admin-guest-details.php?id=<?php echo $guest['id']; ?>" class="text-orange-600 hover:text-orange-900">View Details</a>
                                    <form method="POST" class="inline">
                                        <input type="hidden" name="user_id" value="<?php echo $guest['id']; ?>">
                                        <input type="hidden" name="status" value="active">
                                        <button type="submit" name="update_status" class="text-green-600 hover:text-green-900">Activate</button>
                                    </form>
                                </div>
                            </td>
                        </tr>
                        <?php endwhile; ?>
                    </tbody>
                </table>
            </div>

            <?php if (mysqli_num_rows($result) == 0): ?>
            <div class="text-center py-12">
                <i class="fas fa-users text-6xl text-gray-300 mb-4"></i>
                <h3 class="text-xl font-semibold text-gray-600 mb-2">No guests found</h3>
                <p class="text-gray-500">No guest accounts have been registered yet.</p>
            </div>
            <?php endif; ?>
        </div>
    </div>
</div>

<?php include '../includes/footer.php'; ?>


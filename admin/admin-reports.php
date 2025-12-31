<?php
require_once 'admin-config.php';

// Check if admin is logged in
if (!is_admin_logged_in()) {
    redirect('admin-login.php');
}

// Function to generate reports data
function generateReports($start_date, $end_date) {
    global $conn;

    $reports = [];

    // Fetch booking statistics
    $booking_query = "SELECT COUNT(*) as total_bookings,
                             SUM(total_amount) as total_revenue,
                             AVG(total_amount) as avg_booking_value
                      FROM bookings
                      WHERE check_in >= ? AND check_in <= ?
                      AND status = 'confirmed'";
    $stmt = $conn->prepare($booking_query);
    $stmt->bind_param("ss", $start_date, $end_date);
    $stmt->execute();
    $reports['booking_stats'] = $stmt->get_result()->fetch_assoc();

    // Fetch payment statistics
    $payment_query = "SELECT COUNT(*) as total_payments,
                             SUM(amount) as total_payments_amount,
                             COUNT(CASE WHEN p.status = 'completed' THEN 1 END) as completed_payments,
                             COUNT(CASE WHEN p.status = 'failed' THEN 1 END) as failed_payments
                      FROM payments p
                      JOIN bookings b ON p.reservation_id = b.id
                      WHERE b.check_in >= ? AND b.check_in <= ?";
    $stmt = $conn->prepare($payment_query);
    $stmt->bind_param("ss", $start_date, $end_date);
    $stmt->execute();
    $reports['payment_stats'] = $stmt->get_result()->fetch_assoc();

    // Fetch monthly revenue trend (last 12 months)
    $monthly_revenue_query = "SELECT DATE_FORMAT(check_in, '%Y-%m') as month,
                                     SUM(total_amount) as revenue,
                                     COUNT(*) as bookings
                              FROM bookings
                              WHERE check_in >= DATE_SUB(CURDATE(), INTERVAL 12 MONTH)
                              AND status = 'confirmed'
                              GROUP BY DATE_FORMAT(check_in, '%Y-%m')
                              ORDER BY month";
    $reports['monthly_revenue'] = $conn->query($monthly_revenue_query)->fetch_all(MYSQLI_ASSOC);

    // Fetch top resorts by bookings
    $top_resorts_query = "SELECT r.name, COUNT(b.id) as booking_count, SUM(b.total_amount) as revenue
                          FROM resorts r
                          LEFT JOIN bookings b ON r.id = b.resort_id
                          WHERE b.check_in >= ? AND b.check_in <= ?
                          AND b.status = 'confirmed'
                          GROUP BY r.id
                          ORDER BY booking_count DESC
                          LIMIT 10";
    $stmt = $conn->prepare($top_resorts_query);
    $stmt->bind_param("ss", $start_date, $end_date);
    $stmt->execute();
    $reports['top_resorts'] = $stmt->get_result()->fetch_all(MYSQLI_ASSOC);

    // Fetch user registration statistics
    $user_stats_query = "SELECT COUNT(*) as total_users,
                                COUNT(CASE WHEN role = 'admin' THEN 1 END) as admin_users,
                                COUNT(CASE WHEN role = 'user' THEN 1 END) as regular_users,
                                COUNT(CASE WHEN created_at >= ? THEN 1 END) as new_users
                         FROM users";
    $stmt = $conn->prepare($user_stats_query);
    $stmt->bind_param("s", $start_date);
    $stmt->execute();
    $reports['user_stats'] = $stmt->get_result()->fetch_assoc();

    return $reports;
}

// Get date range for reports (default to current month)
$start_date = isset($_GET['start_date']) ? $_GET['start_date'] : date('Y-m-01');
$end_date = isset($_GET['end_date']) ? $_GET['end_date'] : date('Y-m-t');

// Generate reports using the function
$reports = generateReports($start_date, $end_date);

// Extract data for easier access
$booking_stats = $reports['booking_stats'];
$payment_stats = $reports['payment_stats'];
$monthly_revenue = $reports['monthly_revenue'];
$top_resorts = $reports['top_resorts'];
$user_stats = $reports['user_stats'];
?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Reports & Analytics - Bahandi sa Baybayon Resort Admin</title>
    <script src="https://cdn.tailwindcss.com"></script>
    <link href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.0.0/css/all.min.css" rel="stylesheet">
    <script src="https://cdn.jsdelivr.net/npm/chart.js"></script>
</head>
<body class="bg-gradient-to-br from-orange-50 to-orange-100 min-h-screen">
    <?php include 'admin-header.php'; ?>

    <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8 py-8">
        <div class="mb-8">
            <h1 class="text-3xl font-bold text-gray-900 mb-2">Reports & Analytics</h1>
            <p class="text-gray-600">Comprehensive insights into your resort booking business</p>
        </div>

        <!-- Date Range Filter -->
        <div class="bg-white rounded-lg shadow-md p-6 mb-8">
            <form method="GET" class="flex flex-col sm:flex-row gap-4">
                <div>
                    <label for="start_date" class="block text-sm font-medium text-gray-700 mb-1">Start Date</label>
                    <input type="date" id="start_date" name="start_date" value="<?php echo $start_date; ?>"
                           class="border border-gray-300 rounded-md px-3 py-2 focus:outline-none focus:ring-2 focus:ring-orange-500">
                </div>
                <div>
                    <label for="end_date" class="block text-sm font-medium text-gray-700 mb-1">End Date</label>
                    <input type="date" id="end_date" name="end_date" value="<?php echo $end_date; ?>"
                           class="border border-gray-300 rounded-md px-3 py-2 focus:outline-none focus:ring-2 focus:ring-orange-500">
                </div>
                <div class="flex items-end">
                    <button type="submit" class="bg-orange-600 text-white px-4 py-2 rounded-md hover:bg-orange-700 focus:outline-none focus:ring-2 focus:ring-orange-500">
                        <i class="fas fa-search mr-2"></i>Generate Report
                    </button>
                </div>
            </form>
        </div>

        <!-- Key Metrics -->
        <div class="grid grid-cols-1 md:grid-cols-2 lg:grid-cols-4 gap-6 mb-8">
            <div class="bg-white rounded-lg shadow-md p-6">
                <div class="flex items-center">
                    <div class="p-3 bg-orange-100 rounded-full">
                        <i class="fas fa-calendar-check text-orange-600 text-xl"></i>
                    </div>
                    <div class="ml-4">
                        <p class="text-sm font-medium text-gray-600">Total Bookings</p>
                        <p class="text-2xl font-bold text-gray-900"><?php echo $booking_stats['total_bookings'] ?? 0; ?></p>
                    </div>
                </div>
            </div>

            <div class="bg-white rounded-lg shadow-md p-6">
                <div class="flex items-center">
                    <div class="p-3 bg-green-100 rounded-full">
                        <i class="fas fa-dollar-sign text-green-600 text-xl"></i>
                    </div>
                    <div class="ml-4">
                        <p class="text-sm font-medium text-gray-600">Total Revenue</p>
                        <p class="text-2xl font-bold text-gray-900">₱<?php echo number_format($booking_stats['total_revenue'] ?? 0, 2); ?></p>
                    </div>
                </div>
            </div>

            <div class="bg-white rounded-lg shadow-md p-6">
                <div class="flex items-center">
                    <div class="p-3 bg-purple-100 rounded-full">
                        <i class="fas fa-chart-line text-purple-600 text-xl"></i>
                    </div>
                    <div class="ml-4">
                        <p class="text-sm font-medium text-gray-600">Avg Booking Value</p>
                        <p class="text-2xl font-bold text-gray-900">₱<?php echo number_format($booking_stats['avg_booking_value'] ?? 0, 2); ?></p>
                    </div>
                </div>
            </div>

            <div class="bg-white rounded-lg shadow-md p-6">
                <div class="flex items-center">
                    <div class="p-3 bg-yellow-100 rounded-full">
                        <i class="fas fa-users text-yellow-600 text-xl"></i>
                    </div>
                    <div class="ml-4">
                        <p class="text-sm font-medium text-gray-600">New Users</p>
                        <p class="text-2xl font-bold text-gray-900"><?php echo $user_stats['new_users'] ?? 0; ?></p>
                    </div>
                </div>
            </div>
        </div>

        <!-- Charts Row -->
        <div class="grid grid-cols-1 lg:grid-cols-2 gap-8 mb-8">
            <!-- Monthly Revenue Chart -->
            <div class="bg-white rounded-lg shadow-md p-6">
                <h3 class="text-lg font-semibold text-gray-900 mb-4">Revenue Trend (Last 12 Months)</h3>
                <canvas id="revenueChart" width="400" height="300"></canvas>
            </div>

            <!-- Payment Status Chart -->
            <div class="bg-white rounded-lg shadow-md p-6">
                <h3 class="text-lg font-semibold text-gray-900 mb-4">Payment Status Distribution</h3>
                <canvas id="paymentChart" width="400" height="300"></canvas>
            </div>
        </div>

        <!-- Top Resorts Table -->
        <div class="bg-white rounded-lg shadow-md overflow-hidden mb-8">
            <div class="px-6 py-4 border-b border-gray-200">
                <h2 class="text-xl font-semibold text-gray-900">Top Performing Resorts</h2>
            </div>

            <div class="overflow-x-auto">
                <table class="min-w-full divide-y divide-gray-200">
                    <thead class="bg-gray-50">
                        <tr>
                            <th class="px-6 py-3 text-left text-xs font-medium text-gray-500 uppercase tracking-wider">Resort Name</th>
                            <th class="px-6 py-3 text-left text-xs font-medium text-gray-500 uppercase tracking-wider">Bookings</th>
                            <th class="px-6 py-3 text-left text-xs font-medium text-gray-500 uppercase tracking-wider">Revenue</th>
                            <th class="px-6 py-3 text-left text-xs font-medium text-gray-500 uppercase tracking-wider">Avg per Booking</th>
                        </tr>
                    </thead>
                    <tbody class="bg-white divide-y divide-gray-200">
                        <?php foreach ($top_resorts as $resort): ?>
                            <tr>
                                <td class="px-6 py-4 whitespace-nowrap text-sm font-medium text-gray-900">
                                    <?php echo htmlspecialchars($resort['name']); ?>
                                </td>
                                <td class="px-6 py-4 whitespace-nowrap text-sm text-gray-900">
                                    <?php echo $resort['booking_count']; ?>
                                </td>
                                <td class="px-6 py-4 whitespace-nowrap text-sm text-gray-900">
                                    ₱<?php echo number_format($resort['revenue'], 2); ?>
                                </td>
                                <td class="px-6 py-4 whitespace-nowrap text-sm text-gray-900">
                                    ₱<?php echo $resort['booking_count'] > 0 ? number_format($resort['revenue'] / $resort['booking_count'], 2) : '0.00'; ?>
                                </td>
                            </tr>
                        <?php endforeach; ?>
                    </tbody>
                </table>
            </div>

            <?php if (empty($top_resorts)): ?>
                <div class="px-6 py-12 text-center">
                    <i class="fas fa-chart-bar text-gray-300 text-4xl mb-4"></i>
                    <p class="text-gray-500">No booking data available for the selected period</p>
                </div>
            <?php endif; ?>
        </div>

        <!-- User Statistics -->
        <div class="bg-white rounded-lg shadow-md p-6">
            <h2 class="text-xl font-semibold text-gray-900 mb-4">User Statistics</h2>
            <div class="grid grid-cols-1 md:grid-cols-3 gap-6">
                <div class="text-center">
                    <div class="text-3xl font-bold text-orange-600"><?php echo $user_stats['total_users'] ?? 0; ?></div>
                    <div class="text-sm text-gray-600">Total Users</div>
                </div>
                <div class="text-center">
                    <div class="text-3xl font-bold text-green-600"><?php echo $user_stats['regular_users'] ?? 0; ?></div>
                    <div class="text-sm text-gray-600">Regular Users</div>
                </div>
                <div class="text-center">
                    <div class="text-3xl font-bold text-purple-600"><?php echo $user_stats['admin_users'] ?? 0; ?></div>
                    <div class="text-sm text-gray-600">Admin Users</div>
                </div>
            </div>
        </div>
    </div>

    <script>
        // Monthly Revenue Chart
        const revenueCtx = document.getElementById('revenueChart').getContext('2d');
        const revenueData = <?php echo json_encode($monthly_revenue); ?>;

        new Chart(revenueCtx, {
            type: 'line',
            data: {
                labels: revenueData.map(item => {
                    const date = new Date(item.month + '-01');
                    return date.toLocaleDateString('en-US', { month: 'short', year: 'numeric' });
                }),
                datasets: [{
                    label: 'Revenue (₱)',
                    data: revenueData.map(item => parseFloat(item.revenue)),
                    borderColor: 'rgb(59, 130, 246)',
                    backgroundColor: 'rgba(59, 130, 246, 0.1)',
                    tension: 0.4,
                    fill: true
                }]
            },
            options: {
                responsive: true,
                plugins: {
                    legend: {
                        display: false
                    }
                },
                scales: {
                    y: {
                        beginAtZero: true,
                        ticks: {
                            callback: function(value) {
                                return '₱' + value.toLocaleString();
                            }
                        }
                    }
                }
            }
        });

        // Payment Status Chart
        const paymentCtx = document.getElementById('paymentChart').getContext('2d');
        const completedPayments = <?php echo $payment_stats['completed_payments'] ?? 0; ?>;
        const failedPayments = <?php echo $payment_stats['failed_payments'] ?? 0; ?>;
        const pendingPayments = <?php echo ($payment_stats['total_payments'] ?? 0) - ($payment_stats['completed_payments'] ?? 0) - ($payment_stats['failed_payments'] ?? 0); ?>;

        new Chart(paymentCtx, {
            type: 'doughnut',
            data: {
                labels: ['Completed', 'Pending', 'Failed'],
                datasets: [{
                    data: [completedPayments, pendingPayments, failedPayments],
                    backgroundColor: [
                        'rgb(34, 197, 94)',
                        'rgb(251, 191, 36)',
                        'rgb(239, 68, 68)'
                    ],
                    borderWidth: 0
                }]
            },
            options: {
                responsive: true,
                plugins: {
                    legend: {
                        position: 'bottom'
                    }
                }
            }
        });
    </script>

    <?php include '../includes/footer.php'; ?>
</body>
</html>


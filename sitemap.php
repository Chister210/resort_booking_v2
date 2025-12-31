<?php
$page_title = "Sitemap - ResortBooking";
require_once 'includes/header.php';
?>

<div class="min-h-screen bg-gray-50">
    <!-- Page Header -->
    <div class="bg-gradient-to-r from-orange-600 to-orange-800 text-white py-16">
        <div class="max-w-4xl mx-auto px-4 text-center">
            <h1 class="text-4xl md:text-5xl font-bold mb-4">Sitemap</h1>
            <p class="text-xl text-orange-100">Navigate through all pages on our website</p>
        </div>
    </div>

    <!-- Content -->
    <div class="max-w-4xl mx-auto px-4 py-12">
        <div class="bg-white rounded-lg shadow-lg p-8 md:p-12">
            <div class="grid grid-cols-1 md:grid-cols-2 lg:grid-cols-3 gap-8">
                <!-- Main Pages -->
                <div>
                    <h3 class="text-xl font-bold text-gray-900 mb-4">Main Pages</h3>
                    <ul class="space-y-2">
                        <li><a href="index.php" class="text-orange-600 hover:text-orange-800 transition-colors">Home</a></li>
                        <li><a href="resorts.php" class="text-orange-600 hover:text-orange-800 transition-colors">Browse Resorts</a></li>
                        <li><a href="rooms.php" class="text-orange-600 hover:text-orange-800 transition-colors">Rooms</a></li>
                        <li><a href="about.php" class="text-orange-600 hover:text-orange-800 transition-colors">About Us</a></li>
                        <li><a href="contact.php" class="text-orange-600 hover:text-orange-800 transition-colors">Contact</a></li>
                    </ul>
                </div>

                <!-- Account Pages -->
                <div>
                    <h3 class="text-xl font-bold text-gray-900 mb-4">Account</h3>
                    <ul class="space-y-2">
                        <li><a href="login.php" class="text-orange-600 hover:text-orange-800 transition-colors">Login</a></li>
                        <li><a href="register.php" class="text-orange-600 hover:text-orange-800 transition-colors">Register</a></li>
                        <li><a href="dashboard.php" class="text-orange-600 hover:text-orange-800 transition-colors">Dashboard</a></li>
                        <li><a href="my-bookings.php" class="text-orange-600 hover:text-orange-800 transition-colors">My Bookings</a></li>
                        <li><a href="profile.php" class="text-orange-600 hover:text-orange-800 transition-colors">Profile</a></li>
                        <li><a href="notifications.php" class="text-orange-600 hover:text-orange-800 transition-colors">Notifications</a></li>
                    </ul>
                </div>

                <!-- Support & Legal -->
                <div>
                    <h3 class="text-xl font-bold text-gray-900 mb-4">Support & Legal</h3>
                    <ul class="space-y-2">
                        <li><a href="faq.php" class="text-orange-600 hover:text-orange-800 transition-colors">FAQ</a></li>
                        <li><a href="help.php" class="text-orange-600 hover:text-orange-800 transition-colors">Help Center</a></li>
                        <li><a href="support.php" class="text-orange-600 hover:text-orange-800 transition-colors">Support</a></li>
                        <li><a href="privacy-policy.php" class="text-orange-600 hover:text-orange-800 transition-colors">Privacy Policy</a></li>
                        <li><a href="terms-conditions.php" class="text-orange-600 hover:text-orange-800 transition-colors">Terms & Conditions</a></li>
                    </ul>
                </div>

                <!-- Payments -->
                <div>
                    <h3 class="text-xl font-bold text-gray-900 mb-4">Payments</h3>
                    <ul class="space-y-2">
                        <li><a href="payment-history.php" class="text-orange-600 hover:text-orange-800 transition-colors">Payment History</a></li>
                        <li><a href="make-payment.php" class="text-orange-600 hover:text-orange-800 transition-colors">Make Payment</a></li>
                    </ul>
                </div>

                <!-- Admin Panel -->
                <div>
                    <h3 class="text-xl font-bold text-gray-900 mb-4">Admin Panel</h3>
                    <ul class="space-y-2">
                        <li><a href="admin/admin-dashboard.php" class="text-orange-600 hover:text-orange-800 transition-colors">Admin Dashboard</a></li>
                        <li><a href="admin/admin-guests.php" class="text-orange-600 hover:text-orange-800 transition-colors">Manage Guests</a></li>
                        <li><a href="admin/admin-reservations.php" class="text-orange-600 hover:text-orange-800 transition-colors">Manage Reservations</a></li>
                        <li><a href="admin/admin-rooms.php" class="text-orange-600 hover:text-orange-800 transition-colors">Room Management</a></li>
                        <li><a href="admin/admin-payments.php" class="text-orange-600 hover:text-orange-800 transition-colors">Payment Management</a></li>
                        <li><a href="admin/admin-reports.php" class="text-orange-600 hover:text-orange-800 transition-colors">Reports & Analytics</a></li>
                        <li><a href="admin/admin-settings.php" class="text-orange-600 hover:text-orange-800 transition-colors">System Settings</a></li>
                    </ul>
                </div>

                <!-- Social Media -->
                <div>
                    <h3 class="text-xl font-bold text-gray-900 mb-4">Follow Us</h3>
                    <ul class="space-y-2">
                        <li><a href="https://facebook.com/resortbooking" target="_blank" class="text-orange-600 hover:text-orange-800 transition-colors">Facebook</a></li>
                        <li><a href="https://instagram.com/resortbooking" target="_blank" class="text-orange-600 hover:text-orange-800 transition-colors">Instagram</a></li>
                        <li><a href="https://twitter.com/resortbooking" target="_blank" class="text-orange-600 hover:text-orange-800 transition-colors">Twitter</a></li>
                        <li><a href="https://youtube.com/resortbooking" target="_blank" class="text-orange-600 hover:text-orange-800 transition-colors">YouTube</a></li>
                    </ul>
                </div>
            </div>

            <!-- Quick Search -->
            <div class="mt-12 pt-8 border-t border-gray-200">
                <h3 class="text-xl font-bold text-gray-900 mb-4">Quick Search</h3>
                <div class="flex flex-wrap gap-2">
                    <a href="resorts.php?location=boracay" class="bg-orange-100 text-orange-800 px-3 py-1 rounded-full text-sm hover:bg-orange-200 transition-colors">Boracay Resorts</a>
                    <a href="resorts.php?location=palawan" class="bg-orange-100 text-orange-800 px-3 py-1 rounded-full text-sm hover:bg-orange-200 transition-colors">Palawan Resorts</a>
                    <a href="resorts.php?location=cebu" class="bg-orange-100 text-orange-800 px-3 py-1 rounded-full text-sm hover:bg-orange-200 transition-colors">Cebu Resorts</a>
                    <a href="resorts.php?location=bohol" class="bg-orange-100 text-orange-800 px-3 py-1 rounded-full text-sm hover:bg-orange-200 transition-colors">Bohol Resorts</a>
                    <a href="resorts.php?type=luxury" class="bg-green-100 text-green-800 px-3 py-1 rounded-full text-sm hover:bg-green-200 transition-colors">Luxury Resorts</a>
                    <a href="resorts.php?type=budget" class="bg-yellow-100 text-yellow-800 px-3 py-1 rounded-full text-sm hover:bg-yellow-200 transition-colors">Budget Resorts</a>
                </div>
            </div>
        </div>
    </div>
</div>

<?php require_once 'includes/footer.php'; ?>



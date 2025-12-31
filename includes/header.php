<?php
require_once dirname(__FILE__) . '/../config.php';
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title><?php echo isset($page_title) ? $page_title : 'Bahandi sa Baybayon Resort - Treasure of the Shore'; ?></title>
    <script src="https://cdn.tailwindcss.com"></script>
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.0.0/css/all.min.css">
    <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/swiper@11/swiper-bundle.min.css">
    <script src="https://cdn.jsdelivr.net/npm/swiper@11/swiper-bundle.min.js"></script>
    <style>
        .btn-primary { @apply bg-orange-600 hover:bg-orange-700 text-white font-medium py-2 px-4 rounded-lg transition duration-200; }
        .btn-secondary { @apply bg-gray-200 hover:bg-gray-300 text-gray-800 font-medium py-2 px-4 rounded-lg transition duration-200; }

        /* Custom animations for hero section */
        @keyframes fadeIn {
            from {
                opacity: 0;
                transform: translateY(30px);
            }
            to {
                opacity: 1;
                transform: translateY(0);
            }
        }

        .animate-fade-in {
            animation: fadeIn 1s ease-out forwards;
            opacity: 0;
        }

        .animation-delay-300 {
            animation-delay: 0.3s;
        }

        .animation-delay-600 {
            animation-delay: 0.6s;
        }

        /* Swiper custom styles */
        .swiper-slide {
            transition: all 0.3s ease;
        }

        .heroBackgroundSwiper .swiper-slide {
            background-size: cover;
            background-position: center;
        }
    </style>
</head>
<body class="bg-gray-50">
    <!-- Navigation -->
    <nav class="bg-white shadow-lg border-b sticky top-0 z-50">
        <div class="max-w-6xl mx-auto px-4">
            <div class="flex justify-between items-center py-4">
                <div class="flex items-center space-x-4">
                    <a href="index.php" class="text-2xl font-bold text-orange-600 hover:text-orange-700 transition-colors">
                        <i class="fas fa-water mr-2"></i>Bahandi sa Baybayon
                    </a>
                </div>

                <!-- Desktop Menu -->
                <div class="hidden md:flex items-center space-x-6">
                    <?php if (!is_admin()): ?>
                        <a href="index.php" class="text-gray-700 hover:text-orange-600 transition-colors font-medium">Home</a>
                        <a href="resort-details.php?id=1" class="text-gray-700 hover:text-orange-600 transition-colors font-medium">Reservations</a>
                        <a href="payment-history.php" class="text-gray-700 hover:text-orange-600 transition-colors font-medium">Payment</a>
                        <a href="about.php" class="text-gray-700 hover:text-orange-600 transition-colors font-medium">About Us</a>
                        <a href="contact.php" class="text-gray-700 hover:text-orange-600 transition-colors font-medium">Contact Us</a>
                    <?php endif; ?>

                    <?php if (is_logged_in() && is_admin()): ?>
                        <!-- Admin Menu -->
                        <div class="relative">
                            <button onclick="toggleAdminDropdown()" class="flex items-center space-x-2 text-gray-700 hover:text-orange-600 transition-colors font-medium">
                                <i class="fas fa-cog"></i>
                                <span>Admin</span>
                                <i class="fas fa-chevron-down text-sm"></i>
                            </button>
                            <div id="adminDropdown" class="absolute right-0 mt-2 w-56 bg-white rounded-lg shadow-xl border hidden z-50 transform opacity-0 scale-95 transition-all duration-200">
                                <a href="/resort_booking_v2/admin/admin-dashboard.php" class="block px-4 py-3 text-gray-700 hover:bg-orange-50 hover:text-orange-700 rounded-t-lg transition-colors">
                                    <i class="fas fa-tachometer-alt mr-2"></i>Dashboard
                                </a>
                                <a href="/resort_booking_v2/admin/admin-guests.php" class="block px-4 py-3 text-gray-700 hover:bg-orange-50 hover:text-orange-700 transition-colors">
                                    <i class="fas fa-users mr-2"></i>Manage Guests
                                </a>
                                <a href="/resort_booking_v2/admin/admin-reservations.php" class="block px-4 py-3 text-gray-700 hover:bg-orange-50 hover:text-orange-700 transition-colors">
                                    <i class="fas fa-calendar-check mr-2"></i>Manage Reservations
                                </a>
                                <a href="/resort_booking_v2/admin/admin-rooms.php" class="block px-4 py-3 text-gray-700 hover:bg-orange-50 hover:text-orange-700 transition-colors">
                                    <i class="fas fa-bed mr-2"></i>Room Management
                                </a>
                                <a href="/resort_booking_v2/admin/admin-payments.php" class="block px-4 py-3 text-gray-700 hover:bg-orange-50 hover:text-orange-700 transition-colors">
                                    <i class="fas fa-credit-card mr-2"></i>Payment Management
                                </a>
                                <a href="/resort_booking_v2/admin/admin-reports.php" class="block px-4 py-3 text-gray-700 hover:bg-orange-50 hover:text-orange-700 transition-colors">
                                    <i class="fas fa-chart-bar mr-2"></i>Reports & Analytics
                                </a>
                                <a href="/resort_booking_v2/admin/admin-settings.php" class="block px-4 py-3 text-gray-700 hover:bg-orange-50 hover:text-orange-700 rounded-b-lg transition-colors">
                                    <i class="fas fa-cog mr-2"></i>System Settings
                                </a>
                            </div>
                        </div>
                    <?php endif; ?>

                    <?php if (is_logged_in()): ?>
                        <!-- Notifications -->
                        <?php include __DIR__ . '/notification_dropdown.php'; ?>

                        <!-- User Menu -->
                        <div class="relative">
                            <button onclick="toggleDropdown()" class="flex items-center space-x-2 text-gray-700 hover:text-orange-600 transition-colors font-medium">
                                <i class="fas fa-user"></i>
                                <span><?php echo get_user_name(); ?></span>
                                <i class="fas fa-chevron-down text-sm"></i>
                            </button>
                            <div id="userDropdown" class="absolute right-0 mt-2 w-48 bg-white rounded-lg shadow-xl border hidden z-50 transform opacity-0 scale-95 transition-all duration-200">
                                <a href="dashboard.php" class="block px-4 py-3 text-gray-700 hover:bg-orange-50 hover:text-orange-700 rounded-t-lg transition-colors">
                                    <i class="fas fa-tachometer-alt mr-2"></i>Dashboard
                                </a>
                                <a href="my-bookings.php" class="block px-4 py-3 text-gray-700 hover:bg-orange-50 hover:text-orange-700 transition-colors">
                                    <i class="fas fa-calendar-check mr-2"></i>My Bookings
                                </a>
                                <a href="payment-history.php" class="block px-4 py-3 text-gray-700 hover:bg-orange-50 hover:text-orange-700 transition-colors">
                                    <i class="fas fa-credit-card mr-2"></i>Payment History
                                </a>
                                <a href="profile.php" class="block px-4 py-3 text-gray-700 hover:bg-orange-50 hover:text-orange-700 transition-colors">
                                    <i class="fas fa-user-edit mr-2"></i>Profile
                                </a>
                                <a href="notifications.php" class="block px-4 py-3 text-gray-700 hover:bg-orange-50 hover:text-orange-700 transition-colors">
                                    <i class="fas fa-bell mr-2"></i>Notifications
                                </a>
                                <hr class="my-1 border-gray-200">
                                <a href="<?php echo is_admin() ? '/resort_booking_v2/admin/admin-logout.php' : '/resort_booking_v2/logout.php'; ?>" class="block px-4 py-3 text-red-600 hover:bg-red-50 rounded-b-lg transition-colors">
                                    <i class="fas fa-sign-out-alt mr-2"></i>Logout
                                </a>
                            </div>
                        </div>
                    <?php else: ?>
                        <a href="login.php" class="bg-orange-600 hover:bg-orange-700 text-white font-medium py-2 px-4 rounded-lg transition-all duration-200 transform hover:scale-105">Login</a>
                        <a href="register.php" class="bg-gray-200 hover:bg-gray-300 text-gray-800 font-medium py-2 px-4 rounded-lg transition-all duration-200">Sign Up</a>
                    <?php endif; ?>
                </div>

                <!-- Mobile Menu Button -->
                <div class="md:hidden">
                    <button onclick="toggleMobileMenu()" class="text-gray-700 hover:text-orange-600 transition-colors">
                        <i class="fas fa-bars text-xl"></i>
                    </button>
                </div>
            </div>

            <!-- Mobile Menu -->
            <div id="mobileMenu" class="md:hidden hidden bg-white border-t border-gray-200 py-4">
                <div class="flex flex-col space-y-3">
                    <?php if (!is_admin()): ?>
                        <a href="index.php" class="text-gray-700 hover:text-orange-600 transition-colors font-medium py-2">Home</a>
                        <a href="resort-details.php?id=1" class="text-gray-700 hover:text-orange-600 transition-colors font-medium py-2">Reservations</a>
                        <a href="payment-history.php" class="text-gray-700 hover:text-orange-600 transition-colors font-medium py-2">Payment</a>
                        <a href="about.php" class="text-gray-700 hover:text-orange-600 transition-colors font-medium py-2">About Us</a>
                        <a href="contact.php" class="text-gray-700 hover:text-orange-600 transition-colors font-medium py-2">Contact Us</a>
                    <?php endif; ?>

                    <?php if (is_logged_in() && is_admin()): ?>
                        <div class="border-t border-gray-200 pt-3 space-y-2">
                            <div class="text-sm font-semibold text-gray-600 mb-2">Admin Panel</div>
                            <a href="/resort_booking_v2/admin/admin-dashboard.php" class="block text-gray-700 hover:text-orange-600 transition-colors py-2">
                                <i class="fas fa-tachometer-alt mr-2"></i>Dashboard
                            </a>
                            <a href="/resort_booking_v2/admin/admin-guests.php" class="block text-gray-700 hover:text-orange-600 transition-colors py-2">
                                <i class="fas fa-users mr-2"></i>Manage Guests
                            </a>
                            <a href="/resort_booking_v2/admin/admin-reservations.php" class="block text-gray-700 hover:text-orange-600 transition-colors py-2">
                                <i class="fas fa-calendar-check mr-2"></i>Manage Reservations
                            </a>
                            <a href="/resort_booking_v2/admin/admin-rooms.php" class="block text-gray-700 hover:text-orange-600 transition-colors py-2">
                                <i class="fas fa-bed mr-2"></i>Room Management
                            </a>
                            <a href="/resort_booking_v2/admin/admin-payments.php" class="block text-gray-700 hover:text-orange-600 transition-colors py-2">
                                <i class="fas fa-credit-card mr-2"></i>Payment Management
                            </a>
                            <a href="/resort_booking_v2/admin/admin-reports.php" class="block text-gray-700 hover:text-orange-600 transition-colors py-2">
                                <i class="fas fa-chart-bar mr-2"></i>Reports & Analytics
                            </a>
                            <a href="/resort_booking_v2/admin/admin-settings.php" class="block text-gray-700 hover:text-orange-600 transition-colors py-2">
                                <i class="fas fa-cog mr-2"></i>System Settings
                            </a>
                        </div>
                    <?php endif; ?>

                    <?php if (is_logged_in()): ?>
                        <div class="border-t border-gray-200 pt-3">
                            <div class="flex items-center space-x-2 py-2">
                                <i class="fas fa-user text-orange-600"></i>
                                <span class="font-medium"><?php echo get_user_name(); ?></span>
                            </div>
                            <a href="dashboard.php" class="block text-gray-700 hover:text-orange-600 transition-colors py-2">
                                <i class="fas fa-tachometer-alt mr-2"></i>Dashboard
                            </a>
                            <a href="my-bookings.php" class="block text-gray-700 hover:text-orange-600 transition-colors py-2">
                                <i class="fas fa-calendar-check mr-2"></i>My Bookings
                            </a>
                            <a href="payment-history.php" class="block text-gray-700 hover:text-orange-600 transition-colors py-2">
                                <i class="fas fa-credit-card mr-2"></i>Payment History
                            </a>
                            <a href="profile.php" class="block text-gray-700 hover:text-orange-600 transition-colors py-2">
                                <i class="fas fa-user-edit mr-2"></i>Profile
                            </a>
                            <a href="notifications.php" class="block text-gray-700 hover:text-orange-600 transition-colors py-2">
                                <i class="fas fa-bell mr-2"></i>Notifications
                            </a>
                            <a href="<?php echo is_admin() ? '/resort_booking_v2/admin/admin-logout.php' : '/resort_booking_v2/logout.php'; ?>" class="block text-red-600 hover:text-red-700 transition-colors py-2">
                                <i class="fas fa-sign-out-alt mr-2"></i>Logout
                            </a>
                        </div>
                    <?php else: ?>
                        <div class="border-t border-gray-200 pt-3 space-y-3">
                            <a href="login.php" class="block bg-orange-600 hover:bg-orange-700 text-white font-medium py-2 px-4 rounded-lg text-center transition-colors">Login</a>
                            <a href="register.php" class="block bg-gray-200 hover:bg-gray-300 text-gray-800 font-medium py-2 px-4 rounded-lg text-center transition-colors">Sign Up</a>
                        </div>
                    <?php endif; ?>
                </div>
            </div>
        </div>
    </nav>

    <script>
        function toggleDropdown() {
            const dropdown = document.getElementById('userDropdown');
            dropdown.classList.toggle('hidden');
            if (!dropdown.classList.contains('hidden')) {
                dropdown.classList.remove('opacity-0', 'scale-95');
                dropdown.classList.add('opacity-100', 'scale-100');
            } else {
                dropdown.classList.add('opacity-0', 'scale-95');
                dropdown.classList.remove('opacity-100', 'scale-100');
            }
        }

        function toggleAdminDropdown() {
            const dropdown = document.getElementById('adminDropdown');
            dropdown.classList.toggle('hidden');
            if (!dropdown.classList.contains('hidden')) {
                dropdown.classList.remove('opacity-0', 'scale-95');
                dropdown.classList.add('opacity-100', 'scale-100');
            } else {
                dropdown.classList.add('opacity-0', 'scale-95');
                dropdown.classList.remove('opacity-100', 'scale-100');
            }
        }

        function toggleMobileMenu() {
            const mobileMenu = document.getElementById('mobileMenu');
            mobileMenu.classList.toggle('hidden');
        }

        // Close dropdown when clicking outside
        document.addEventListener('click', function(event) {
            const userDropdown = document.getElementById('userDropdown');
            const adminDropdown = document.getElementById('adminDropdown');
            const button = event.target.closest('button');

            if (!button || !button.onclick || typeof button.onclick !== 'function' ||
                (button.onclick.toString().indexOf('toggleDropdown') === -1 &&
                 button.onclick.toString().indexOf('toggleAdminDropdown') === -1)) {
                if (userDropdown) {
                    userDropdown.classList.add('hidden');
                    userDropdown.classList.add('opacity-0', 'scale-95');
                    userDropdown.classList.remove('opacity-100', 'scale-100');
                }
                if (adminDropdown) {
                    adminDropdown.classList.add('hidden');
                    adminDropdown.classList.add('opacity-0', 'scale-95');
                    adminDropdown.classList.remove('opacity-100', 'scale-100');
                }
            }
        });

        // Close mobile menu when clicking outside or on a link
        document.addEventListener('click', function(event) {
            const mobileMenu = document.getElementById('mobileMenu');
            const mobileButton = event.target.closest('button');

            if (mobileMenu && !mobileMenu.classList.contains('hidden')) {
                if (!mobileButton || !mobileButton.onclick || typeof mobileButton.onclick !== 'function' || mobileButton.onclick.toString().indexOf('toggleMobileMenu') === -1) {
                    if (event.target.tagName === 'A' || !mobileMenu.contains(event.target)) {
                        mobileMenu.classList.add('hidden');
                    }
                }
            }
        });
    </script>

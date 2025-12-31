<?php
require_once 'admin-config.php';
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title><?php echo isset($page_title) ? $page_title : 'Admin Panel - Bahandi sa Baybayon Resort'; ?></title>
    <script src="https://cdn.tailwindcss.com"></script>
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.0.0/css/all.min.css">
    <style>
        .btn-primary { @apply bg-orange-600 hover:bg-orange-700 text-white font-medium py-2 px-4 rounded-lg transition duration-200; }
        .btn-secondary { @apply bg-gray-200 hover:bg-gray-300 text-gray-800 font-medium py-2 px-4 rounded-lg transition duration-200; }
    </style>
</head>
<body class="bg-gray-50">
    <!-- Admin Navigation -->
    <nav class="bg-orange-600 shadow-lg border-b sticky top-0 z-50">
        <div class="max-w-6xl mx-auto px-4">
            <div class="flex justify-between items-center py-4">
                <div class="flex items-center space-x-4">
                    <a href="admin-dashboard.php" class="text-2xl font-bold text-white hover:text-orange-100 transition-colors">
                        <i class="fas fa-water mr-2"></i>Bahandi sa Baybayon Resort Admin
                    </a>
                </div>

                <!-- Admin Menu -->
                <div class="hidden md:flex items-center space-x-6">
                    <a href="admin-dashboard.php" class="text-white hover:text-orange-100 transition-colors font-medium">Dashboard</a>
                    <a href="admin-guests.php" class="text-white hover:text-orange-100 transition-colors font-medium">Guests</a>
                    <a href="admin-reservations.php" class="text-white hover:text-orange-100 transition-colors font-medium">Reservations</a>
                    <a href="admin-rooms.php" class="text-white hover:text-orange-100 transition-colors font-medium">Rooms</a>
                    <a href="admin-payments.php" class="text-white hover:text-orange-100 transition-colors font-medium">Payments</a>
                    <a href="admin-reports.php" class="text-white hover:text-orange-100 transition-colors font-medium">Reports</a>
                    <a href="admin-settings.php" class="text-white hover:text-orange-100 transition-colors font-medium">Settings</a>

                    <?php if (is_admin_logged_in()): ?>
                        <!-- Notifications -->
                        <?php include '../includes/notification_dropdown.php'; ?>

                        <!-- Admin User Menu -->
                        <div class="relative">
                            <button onclick="toggleAdminDropdown()" class="flex items-center space-x-2 text-white hover:text-orange-100 transition-colors font-medium">
                                <i class="fas fa-user-shield"></i>
                                <span><?php echo get_admin_name(); ?></span>
                                <i class="fas fa-chevron-down text-sm"></i>
                            </button>
                            <div id="adminDropdown" class="absolute right-0 mt-2 w-48 bg-white rounded-lg shadow-xl border hidden z-50 transform opacity-0 scale-95 transition-all duration-200">
                                <a href="admin-profile.php" class="block px-4 py-3 text-gray-700 hover:bg-orange-50 hover:text-orange-700 rounded-t-lg transition-colors">
                                    <i class="fas fa-user-edit mr-2"></i>Profile
                                </a>
                                <hr class="my-1 border-gray-200">
                                <a href="admin-logout.php" class="block px-4 py-3 text-red-600 hover:bg-red-50 rounded-b-lg transition-colors">
                                    <i class="fas fa-sign-out-alt mr-2"></i>Logout
                                </a>
                            </div>
                        </div>
                    <?php endif; ?>
                </div>

                <!-- Mobile Menu Button -->
                <div class="md:hidden">
                    <button onclick="toggleMobileMenu()" class="text-white hover:text-orange-100 transition-colors">
                        <i class="fas fa-bars text-xl"></i>
                    </button>
                </div>
            </div>

            <!-- Mobile Menu -->
            <div id="mobileMenu" class="md:hidden hidden bg-orange-700 border-t border-orange-500 py-4">
                <div class="flex flex-col space-y-3">
                    <a href="admin-dashboard.php" class="block text-white hover:text-orange-100 transition-colors py-2">Dashboard</a>
                    <a href="admin-guests.php" class="block text-white hover:text-orange-100 transition-colors py-2">Guests</a>
                    <a href="admin-reservations.php" class="block text-white hover:text-orange-100 transition-colors py-2">Reservations</a>
                    <a href="admin-rooms.php" class="block text-white hover:text-orange-100 transition-colors py-2">Rooms</a>
                    <a href="admin-payments.php" class="block text-white hover:text-orange-100 transition-colors py-2">Payments</a>
                    <a href="admin-reports.php" class="block text-white hover:text-orange-100 transition-colors py-2">Reports</a>
                    <a href="admin-settings.php" class="block text-white hover:text-orange-100 transition-colors py-2">Settings</a>

                    <?php if (is_admin_logged_in()): ?>
                        <div class="border-t border-orange-500 pt-3">
                            <div class="flex items-center space-x-2 py-2">
                                <i class="fas fa-user-shield text-orange-100"></i>
                                <span class="font-medium text-white"><?php echo get_admin_name(); ?></span>
                            </div>
                            <a href="admin-profile.php" class="block text-white hover:text-orange-100 transition-colors py-2">
                                <i class="fas fa-user-edit mr-2"></i>Profile
                            </a>
                            <a href="admin-logout.php" class="block text-red-600 hover:text-red-700 transition-colors py-2">
                                <i class="fas fa-sign-out-alt mr-2"></i>Logout
                            </a>
                        </div>
                    <?php endif; ?>
                </div>
            </div>
        </div>
    </nav>

    <script>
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
            const adminDropdown = document.getElementById('adminDropdown');
            const button = event.target.closest('button');

            if (!button || !button.onclick || typeof button.onclick !== 'function' ||
                (button.onclick.toString().indexOf('toggleAdminDropdown') === -1)) {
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

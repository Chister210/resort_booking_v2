    <!-- Footer -->
    <footer class="bg-gradient-to-r from-gray-800 via-gray-900 to-black text-white mt-16">
        <div class="max-w-6xl mx-auto px-4 py-12 lg:py-16">
            <div class="grid grid-cols-1 md:grid-cols-2 <?php echo is_admin() ? 'lg:grid-cols-3' : 'lg:grid-cols-4'; ?> gap-8 lg:gap-12">
                <!-- Company Info -->
                <div>
                    <div class="flex items-center mb-4">
                        <i class="fas fa-water text-2xl text-orange-400 mr-3"></i>
                        <h3 class="text-xl font-bold">Bahandi sa Baybayon Resort</h3>
                    </div>
                    <p class="text-gray-300 leading-relaxed mb-6">World-class surfing destination in Davao Oriental. Experience perfect waves, luxury accommodations, and unforgettable surf adventures in the Philippines.</p>
                    <div class="text-sm text-gray-400">
                        <p><i class="fas fa-envelope mr-2"></i>info@dahicansurfresort.com</p>
                        <p><i class="fas fa-phone mr-2"></i>+63 917 123 4567</p>
                    </div>
                </div>

                <?php if (!is_admin()): ?>
                <!-- Quick Links -->
                <div>
                    <h4 class="text-lg font-bold mb-6">Quick Links</h4>
                    <ul class="space-y-3">
                        <li><a href="index.php" class="text-gray-300 hover:text-white transition-colors flex items-center"><i class="fas fa-chevron-right mr-2 text-orange-400"></i>Home</a></li>
                        <li><a href="resort-details.php?id=1" class="text-gray-300 hover:text-white transition-colors flex items-center"><i class="fas fa-chevron-right mr-2 text-orange-400"></i>Rooms</a></li>
                        <li><a href="resort-details.php?id=1" class="text-gray-300 hover:text-white transition-colors flex items-center"><i class="fas fa-chevron-right mr-2 text-orange-400"></i>Reservations</a></li>
                        <li><a href="payment-history.php" class="text-gray-300 hover:text-white transition-colors flex items-center"><i class="fas fa-chevron-right mr-2 text-orange-400"></i>Payment</a></li>
                    </ul>
                </div>

                <!-- Guest Services -->
                <div>
                    <h4 class="text-lg font-bold mb-6">Guest Services</h4>
                    <ul class="space-y-3">
                        <li><a href="about.php" class="text-gray-300 hover:text-white transition-colors flex items-center"><i class="fas fa-chevron-right mr-2 text-orange-400"></i>About Us</a></li>
                        <li><a href="contact.php" class="text-gray-300 hover:text-white transition-colors flex items-center"><i class="fas fa-chevron-right mr-2 text-orange-400"></i>Contact Us</a></li>
                        <li><a href="faq.php" class="text-gray-300 hover:text-white transition-colors flex items-center"><i class="fas fa-chevron-right mr-2 text-orange-400"></i>FAQ</a></li>
                        <li><a href="surf-lessons.php" class="text-gray-300 hover:text-white transition-colors flex items-center"><i class="fas fa-chevron-right mr-2 text-orange-400"></i>Surf Lessons</a></li>
                    </ul>
                </div>

                <!-- Legal & Social -->
                <div>
                    <h4 class="text-lg font-bold mb-6">Legal & Connect</h4>
                    <ul class="space-y-3 mb-6">
                        <li><a href="privacy-policy.php" class="text-gray-300 hover:text-white transition-colors flex items-center"><i class="fas fa-shield-alt mr-2 text-orange-400"></i>Privacy Policy</a></li>
                        <li><a href="terms-conditions.php" class="text-gray-300 hover:text-white transition-colors flex items-center"><i class="fas fa-file-contract mr-2 text-orange-400"></i>Terms & Conditions</a></li>
                    </ul>
                    <div class="flex space-x-4">
                        <a href="https://facebook.com/dahicansurfresort" target="_blank" class="text-gray-400 hover:text-orange-400 transition-colors" title="Follow us on Facebook">
                            <i class="fab fa-facebook-f text-xl"></i>
                        </a>
                        <a href="https://instagram.com/dahicansurfresort" target="_blank" class="text-gray-400 hover:text-orange-400 transition-colors" title="Follow us on Instagram">
                            <i class="fab fa-instagram text-xl"></i>
                        </a>
                        <a href="https://twitter.com/dahicansurf" target="_blank" class="text-gray-400 hover:text-orange-400 transition-colors" title="Follow us on Twitter">
                            <i class="fab fa-twitter text-xl"></i>
                        </a>
                        <a href="https://youtube.com/dahicansurfresort" target="_blank" class="text-gray-400 hover:text-orange-400 transition-colors" title="Subscribe to our YouTube channel">
                            <i class="fab fa-youtube text-xl"></i>
                        </a>
                    </div>
                </div>
                <?php else: ?>
                <!-- Admin Footer - Simplified -->
                <div>
                    <h4 class="text-lg font-bold mb-6">Admin Panel</h4>
                    <ul class="space-y-3">
                        <li><a href="/resort_booking_v2/admin/admin-dashboard.php" class="text-gray-300 hover:text-white transition-colors flex items-center"><i class="fas fa-tachometer-alt mr-2 text-orange-400"></i>Dashboard</a></li>
                        <li><a href="/resort_booking_v2/admin/admin-guests.php" class="text-gray-300 hover:text-white transition-colors flex items-center"><i class="fas fa-users mr-2 text-orange-400"></i>Manage Guests</a></li>
                        <li><a href="/resort_booking_v2/admin/admin-reservations.php" class="text-gray-300 hover:text-white transition-colors flex items-center"><i class="fas fa-calendar-check mr-2 text-orange-400"></i>Reservations</a></li>
                        <li><a href="/resort_booking_v2/admin/admin-rooms.php" class="text-gray-300 hover:text-white transition-colors flex items-center"><i class="fas fa-bed mr-2 text-orange-400"></i>Room Management</a></li>
                    </ul>
                </div>

                <div>
                    <h4 class="text-lg font-bold mb-6">Management</h4>
                    <ul class="space-y-3">
                        <li><a href="/resort_booking_v2/admin/admin-payments.php" class="text-gray-300 hover:text-white transition-colors flex items-center"><i class="fas fa-credit-card mr-2 text-orange-400"></i>Payments</a></li>
                        <li><a href="/resort_booking_v2/admin/admin-reports.php" class="text-gray-300 hover:text-white transition-colors flex items-center"><i class="fas fa-chart-bar mr-2 text-orange-400"></i>Reports</a></li>
                        <li><a href="/resort_booking_v2/admin/admin-settings.php" class="text-gray-300 hover:text-white transition-colors flex items-center"><i class="fas fa-cog mr-2 text-orange-400"></i>Settings</a></li>
                        <li><a href="/resort_booking_v2/admin/admin-logout.php" class="text-gray-300 hover:text-white transition-colors flex items-center"><i class="fas fa-sign-out-alt mr-2 text-orange-400"></i>Logout</a></li>
                    </ul>
                </div>
                <?php endif; ?>
            </div>

            <div class="border-t border-gray-700 mt-12 pt-8 text-center">
                <p class="text-gray-400">&copy; 2025 Bahandi sa Baybayon Resort. All rights reserved. Made with <i class="fas fa-heart text-red-500 mx-1"></i> for amazing beach experiences.</p>
                <?php if (!is_admin()): ?>
                <div class="mt-4 flex justify-center space-x-6 text-sm text-gray-500">
                    <a href="privacy-policy.php" class="hover:text-gray-300 transition-colors">Privacy Policy</a>
                    <span>|</span>
                    <a href="terms-conditions.php" class="hover:text-gray-300 transition-colors">Terms & Conditions</a>
                    <span>|</span>
                    <a href="faq.php" class="hover:text-gray-300 transition-colors">FAQ</a>
                    <span>|</span>
                    <a href="sitemap.php" class="hover:text-gray-300 transition-colors">Sitemap</a>
                </div>
                <?php endif; ?>
            </div>
        </div>
    </footer>
</body>
</html>

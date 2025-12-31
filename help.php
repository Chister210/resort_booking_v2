<?php
$page_title = "Help Center - ResortBooking";
require_once 'includes/header.php';
?>

<div class="min-h-screen bg-gray-50">
    <!-- Page Header -->
    <div class="bg-gradient-to-r from-orange-600 to-orange-800 text-white py-16">
        <div class="max-w-4xl mx-auto px-4 text-center">
            <h1 class="text-4xl md:text-5xl font-bold mb-4">Help Center</h1>
            <p class="text-xl text-orange-100">Find guides, tutorials, and resources to make the most of your booking experience</p>
        </div>
    </div>

    <!-- Content -->
    <div class="max-w-6xl mx-auto px-4 py-12">
        <!-- Search Bar -->
        <div class="bg-white rounded-lg shadow-lg p-6 mb-8">
            <div class="max-w-2xl mx-auto">
                <h2 class="text-2xl font-bold text-gray-900 mb-4 text-center">Search Help Articles</h2>
                <div class="relative">
                    <input type="text" id="helpSearch" placeholder="Search for help topics..." class="w-full px-4 py-3 pl-12 border border-gray-300 rounded-lg focus:ring-2 focus:ring-orange-500 focus:border-transparent text-lg">
                    <i class="fas fa-search absolute left-4 top-4 text-gray-400"></i>
                </div>
            </div>
        </div>

        <!-- Quick Actions -->
        <div class="grid grid-cols-1 md:grid-cols-3 gap-6 mb-12">
            <div class="bg-white rounded-lg shadow-lg p-6 text-center hover:shadow-xl transition-shadow">
                <div class="bg-orange-100 w-16 h-16 rounded-full flex items-center justify-center mx-auto mb-4">
                    <i class="fas fa-calendar-check text-orange-600 text-2xl"></i>
                </div>
                <h3 class="text-xl font-bold text-gray-900 mb-2">Track My Booking</h3>
                <p class="text-gray-600 mb-4">Check your reservation status and details</p>
                <a href="my-bookings.php" class="bg-orange-600 hover:bg-orange-700 text-white px-6 py-2 rounded-lg inline-block transition-colors">View Bookings</a>
            </div>

            <div class="bg-white rounded-lg shadow-lg p-6 text-center hover:shadow-xl transition-shadow">
                <div class="bg-green-100 w-16 h-16 rounded-full flex items-center justify-center mx-auto mb-4">
                    <i class="fas fa-credit-card text-green-600 text-2xl"></i>
                </div>
                <h3 class="text-xl font-bold text-gray-900 mb-2">Payment Issues</h3>
                <p class="text-gray-600 mb-4">Problems with payments or refunds</p>
                <a href="payment-history.php" class="bg-green-600 hover:bg-green-700 text-white px-6 py-2 rounded-lg inline-block transition-colors">Payment Help</a>
            </div>

            <div class="bg-white rounded-lg shadow-lg p-6 text-center hover:shadow-xl transition-shadow">
                <div class="bg-purple-100 w-16 h-16 rounded-full flex items-center justify-center mx-auto mb-4">
                    <i class="fas fa-headset text-purple-600 text-2xl"></i>
                </div>
                <h3 class="text-xl font-bold text-gray-900 mb-2">Contact Support</h3>
                <p class="text-gray-600 mb-4">Get help from our support team</p>
                <a href="support.php" class="bg-purple-600 hover:bg-purple-700 text-white px-6 py-2 rounded-lg inline-block transition-colors">Get Support</a>
            </div>
        </div>

        <!-- Help Categories -->
        <div class="grid grid-cols-1 lg:grid-cols-2 gap-8">
            <!-- Getting Started -->
            <div class="bg-white rounded-lg shadow-lg p-6">
                <h3 class="text-2xl font-bold text-gray-900 mb-6 flex items-center">
                    <i class="fas fa-rocket text-orange-600 mr-3"></i>
                    Getting Started
                </h3>
                <div class="space-y-4">
                    <div class="border-l-4 border-orange-500 pl-4">
                        <h4 class="font-semibold text-gray-900">Creating Your Account</h4>
                        <p class="text-gray-600 text-sm">Learn how to register and set up your ResortBooking account for a personalized experience.</p>
                        <a href="#account-setup" class="text-orange-600 hover:text-orange-800 text-sm mt-1 inline-block">Read guide →</a>
                    </div>

                    <div class="border-l-4 border-green-500 pl-4">
                        <h4 class="font-semibold text-gray-900">Making Your First Booking</h4>
                        <p class="text-gray-600 text-sm">Step-by-step guide to finding and booking your perfect resort stay.</p>
                        <a href="#first-booking" class="text-orange-600 hover:text-orange-800 text-sm mt-1 inline-block">Read guide →</a>
                    </div>

                    <div class="border-l-4 border-purple-500 pl-4">
                        <h4 class="font-semibold text-gray-900">Understanding Pricing</h4>
                        <p class="text-gray-600 text-sm">Learn about rates, fees, taxes, and what affects your total booking cost.</p>
                        <a href="#pricing-guide" class="text-orange-600 hover:text-orange-800 text-sm mt-1 inline-block">Read guide →</a>
                    </div>
                </div>
            </div>

            <!-- Account Management -->
            <div class="bg-white rounded-lg shadow-lg p-6">
                <h3 class="text-2xl font-bold text-gray-900 mb-6 flex items-center">
                    <i class="fas fa-user-cog text-green-600 mr-3"></i>
                    Account Management
                </h3>
                <div class="space-y-4">
                    <div class="border-l-4 border-green-500 pl-4">
                        <h4 class="font-semibold text-gray-900">Managing Your Profile</h4>
                        <p class="text-gray-600 text-sm">Update personal information, preferences, and account settings.</p>
                        <a href="profile.php" class="text-orange-600 hover:text-orange-800 text-sm mt-1 inline-block">Go to Profile →</a>
                    </div>

                    <div class="border-l-4 border-orange-500 pl-4">
                        <h4 class="font-semibold text-gray-900">Password & Security</h4>
                        <p class="text-gray-600 text-sm">Change passwords, enable two-factor authentication, and secure your account.</p>
                        <a href="#security" class="text-orange-600 hover:text-orange-800 text-sm mt-1 inline-block">Security tips →</a>
                    </div>

                    <div class="border-l-4 border-orange-500 pl-4">
                        <h4 class="font-semibold text-gray-900">Notification Preferences</h4>
                        <p class="text-gray-600 text-sm">Control email notifications, booking updates, and promotional messages.</p>
                        <a href="notifications.php" class="text-orange-600 hover:text-orange-800 text-sm mt-1 inline-block">Manage notifications →</a>
                    </div>
                </div>
            </div>

            <!-- Booking Management -->
            <div class="bg-white rounded-lg shadow-lg p-6">
                <h3 class="text-2xl font-bold text-gray-900 mb-6 flex items-center">
                    <i class="fas fa-calendar-alt text-purple-600 mr-3"></i>
                    Booking Management
                </h3>
                <div class="space-y-4">
                    <div class="border-l-4 border-purple-500 pl-4">
                        <h4 class="font-semibold text-gray-900">Viewing Your Bookings</h4>
                        <p class="text-gray-600 text-sm">Access all your current and past reservations in one place.</p>
                        <a href="my-bookings.php" class="text-orange-600 hover:text-orange-800 text-sm mt-1 inline-block">View bookings →</a>
                    </div>

                    <div class="border-l-4 border-red-500 pl-4">
                        <h4 class="font-semibold text-gray-900">Modifying Reservations</h4>
                        <p class="text-gray-600 text-sm">Change dates, rooms, or cancel bookings with our easy modification tools.</p>
                        <a href="#modify-booking" class="text-orange-600 hover:text-orange-800 text-sm mt-1 inline-block">Modification guide →</a>
                    </div>

                    <div class="border-l-4 border-yellow-500 pl-4">
                        <h4 class="font-semibold text-gray-900">Check-in & Check-out</h4>
                        <p class="text-gray-600 text-sm">What to expect during arrival and departure at your resort.</p>
                        <a href="#check-in-out" class="text-orange-600 hover:text-orange-800 text-sm mt-1 inline-block">Check-in guide →</a>
                    </div>
                </div>
            </div>

            <!-- Troubleshooting -->
            <div class="bg-white rounded-lg shadow-lg p-6">
                <h3 class="text-2xl font-bold text-gray-900 mb-6 flex items-center">
                    <i class="fas fa-tools text-red-600 mr-3"></i>
                    Troubleshooting
                </h3>
                <div class="space-y-4">
                    <div class="border-l-4 border-red-500 pl-4">
                        <h4 class="font-semibold text-gray-900">Login Problems</h4>
                        <p class="text-gray-600 text-sm">Can't access your account? Reset passwords and troubleshoot login issues.</p>
                        <a href="#login-help" class="text-orange-600 hover:text-orange-800 text-sm mt-1 inline-block">Login help →</a>
                    </div>

                    <div class="border-l-4 border-orange-500 pl-4">
                        <h4 class="font-semibold text-gray-900">Payment Errors</h4>
                        <p class="text-gray-600 text-sm">Resolve payment declined messages and transaction issues.</p>
                        <a href="#payment-errors" class="text-orange-600 hover:text-orange-800 text-sm mt-1 inline-block">Payment help →</a>
                    </div>

                    <div class="border-l-4 border-gray-500 pl-4">
                        <h4 class="font-semibold text-gray-900">Technical Issues</h4>
                        <p class="text-gray-600 text-sm">Website bugs, mobile app problems, and browser compatibility.</p>
                        <a href="#technical-support" class="text-orange-600 hover:text-orange-800 text-sm mt-1 inline-block">Tech support →</a>
                    </div>
                </div>
            </div>
        </div>

        <!-- Popular Articles -->
        <div class="bg-white rounded-lg shadow-lg p-8 mt-8">
            <h3 class="text-2xl font-bold text-gray-900 mb-6 text-center">Popular Help Articles</h3>
            <div class="grid grid-cols-1 md:grid-cols-2 lg:grid-cols-3 gap-6">
                <article class="border border-gray-200 rounded-lg p-4 hover:shadow-md transition-shadow">
                    <h4 class="font-semibold text-gray-900 mb-2">How to Cancel a Booking</h4>
                    <p class="text-gray-600 text-sm mb-3">Step-by-step guide to canceling your reservation and understanding refund policies.</p>
                    <a href="#cancel-booking" class="text-orange-600 hover:text-orange-800 text-sm font-medium">Read more →</a>
                </article>

                <article class="border border-gray-200 rounded-lg p-4 hover:shadow-md transition-shadow">
                    <h4 class="font-semibold text-gray-900 mb-2">Understanding Resort Ratings</h4>
                    <p class="text-gray-600 text-sm mb-3">Learn what our star ratings mean and how to choose the right resort for your needs.</p>
                    <a href="#resort-ratings" class="text-orange-600 hover:text-orange-800 text-sm font-medium">Read more →</a>
                </article>

                <article class="border border-gray-200 rounded-lg p-4 hover:shadow-md transition-shadow">
                    <h4 class="font-semibold text-gray-900 mb-2">Group Bookings & Special Requests</h4>
                    <p class="text-gray-600 text-sm mb-3">Information about booking for groups and making special accommodation requests.</p>
                    <a href="#group-bookings" class="text-orange-600 hover:text-orange-800 text-sm font-medium">Read more →</a>
                </article>

                <article class="border border-gray-200 rounded-lg p-4 hover:shadow-md transition-shadow">
                    <h4 class="font-semibold text-gray-900 mb-2">Travel Insurance Recommendations</h4>
                    <p class="text-gray-600 text-sm mb-3">Why travel insurance is important and our recommendations for coverage.</p>
                    <a href="#travel-insurance" class="text-orange-600 hover:text-orange-800 text-sm font-medium">Read more →</a>
                </article>

                <article class="border border-gray-200 rounded-lg p-4 hover:shadow-md transition-shadow">
                    <h4 class="font-semibold text-gray-900 mb-2">Mobile App Features</h4>
                    <p class="text-gray-600 text-sm mb-3">Make the most of our mobile app for booking on the go and managing reservations.</p>
                    <a href="#mobile-app" class="text-orange-600 hover:text-orange-800 text-sm font-medium">Read more →</a>
                </article>

                <article class="border border-gray-200 rounded-lg p-4 hover:shadow-md transition-shadow">
                    <h4 class="font-semibold text-gray-900 mb-2">Seasonal Promotions & Discounts</h4>
                    <p class="text-gray-600 text-sm mb-3">How to find and take advantage of our seasonal offers and promotional codes.</p>
                    <a href="#promotions" class="text-orange-600 hover:text-orange-800 text-sm font-medium">Read more →</a>
                </article>
            </div>
        </div>

        <!-- Contact Support -->
        <div class="bg-gradient-to-r from-orange-600 to-orange-800 text-white rounded-lg shadow-lg p-8 mt-8 text-center">
            <h3 class="text-2xl font-bold mb-4">Still Need Help?</h3>
            <p class="text-orange-100 mb-6 max-w-2xl mx-auto">Our support team is available 24/7 to assist you with any questions or issues you may have.</p>
            <div class="flex flex-col sm:flex-row gap-4 justify-center">
                <a href="support.php" class="bg-white text-orange-600 hover:bg-gray-100 px-8 py-3 rounded-lg font-semibold transition-colors">
                    Contact Support
                </a>
                <a href="faq.php" class="bg-orange-700 hover:bg-orange-800 text-white px-8 py-3 rounded-lg font-semibold transition-colors">
                    Browse FAQ
                </a>
            </div>
        </div>
    </div>
</div>

<script>
// Search functionality
document.getElementById('helpSearch').addEventListener('input', function(e) {
    const searchTerm = e.target.value.toLowerCase();
    const articles = document.querySelectorAll('article, .border-l-4');

    articles.forEach(article => {
        const title = article.querySelector('h4')?.textContent.toLowerCase() || '';
        const description = article.querySelector('p')?.textContent.toLowerCase() || '';

        if (title.includes(searchTerm) || description.includes(searchTerm)) {
            article.style.display = 'block';
        } else {
            article.style.display = 'none';
        }
    });
});
</script>

<?php require_once 'includes/footer.php'; ?>



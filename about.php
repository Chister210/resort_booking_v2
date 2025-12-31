<?php
$page_title = "About Us - Bahandi sa Baybayon Resort";
require_once 'includes/header.php';
?>

<div class="min-h-screen bg-gray-50">
    <!-- Page Header -->
    <div class="bg-gradient-to-r from-orange-600 to-orange-800 text-white py-16">
        <div class="max-w-4xl mx-auto px-4 text-center">
            <h1 class="text-4xl md:text-5xl font-bold mb-4">About Bahandi sa Baybayon Resort</h1>
            <p class="text-xl text-orange-100">World-class surfing destination in Davao Oriental, Philippines</p>
        </div>
    </div>

    <!-- Content -->
    <div class="max-w-6xl mx-auto px-4 py-12">
        <!-- Mission Section -->
        <div class="bg-white rounded-lg shadow-lg p-8 md:p-12 mb-8">
            <div class="grid grid-cols-1 lg:grid-cols-2 gap-12 items-center">
                <div>
                    <h2 class="text-3xl font-bold text-gray-900 mb-6">Our Mission</h2>
                    <p class="text-gray-700 text-lg leading-relaxed mb-6">
                        At Bahandi sa Baybayon Resort, we are passionate about providing the ultimate beach experience
                        in one of the Philippines' premier wave destinations. Our mission is to create unforgettable
                        surf adventures that combine world-class waves, luxury accommodations, and exceptional service.
                    </p>
                    <p class="text-gray-700 leading-relaxed">
                        Located in Caraga, Davao Oriental, we offer year-round beach and relaxation opportunities
                        for all guests, from families seeking peaceful getaways to adventurers exploring
                        the pristine shores.
                    </p>
                </div>
                <div class="relative">
                    <img src="https://images.unsplash.com/photo-1502680390469-be75c86b636f?ixlib=rb-4.0.3&auto=format&fit=crop&w=1000&q=80"
                         alt="Bahandi sa Baybayon Resort" class="rounded-lg shadow-lg">
                    <div class="absolute inset-0 bg-orange-600 bg-opacity-20 rounded-lg"></div>
                </div>
            </div>
        </div>

        <!-- Stats Section -->
        <div class="grid grid-cols-2 md:grid-cols-4 gap-6 mb-12">
            <div class="bg-white rounded-lg shadow-lg p-6 text-center">
                <div class="text-3xl font-bold text-orange-600 mb-2">6-10ft</div>
                <div class="text-gray-600">Wave Heights</div>
            </div>
            <div class="bg-white rounded-lg shadow-lg p-6 text-center">
                <div class="text-3xl font-bold text-green-600 mb-2">5K+</div>
                <div class="text-gray-600">Happy Surfers</div>
            </div>
            <div class="bg-white rounded-lg shadow-lg p-6 text-center">
                <div class="text-3xl font-bold text-purple-600 mb-2">4.9</div>
                <div class="text-gray-600">Average Rating</div>
            </div>
            <div class="bg-white rounded-lg shadow-lg p-6 text-center">
                <div class="text-3xl font-bold text-orange-600 mb-2">24/7</div>
                <div class="text-gray-600">Wave Reports</div>
            </div>
        </div>

        <!-- Our Story -->
        <div class="bg-white rounded-lg shadow-lg p-8 md:p-12 mb-8">
            <h2 class="text-3xl font-bold text-gray-900 mb-8 text-center">Our Story</h2>
            <div class="grid grid-cols-1 lg:grid-cols-2 gap-12">
                <div>
                    <h3 class="text-2xl font-semibold text-gray-900 mb-4">How It Started</h3>
                    <p class="text-gray-700 leading-relaxed mb-6">
                        Founded in 2018, Bahandi sa Baybayon Resort was born from a passion for beach hospitality and a dream to create
                        the ultimate coastal destination in the Philippines. Our founders, local Davao residents,
                        recognized this beach's incredible potential as a world-class resort location.
                    </p>
                    <p class="text-gray-700 leading-relaxed">
                        What started as a small surf camp has evolved into a premier surf resort, attracting surfers
                        from around the world to experience the legendary waves of Davao Oriental.
                    </p>
                </div>
                <div>
                    <h3 class="text-2xl font-semibold text-gray-900 mb-4">Our Growth</h3>
                    <p class="text-gray-700 leading-relaxed mb-6">
                        Over the past six years, we've grown from a basic surf camp to a full-service luxury resort
                        while maintaining our commitment to authentic surf culture and environmental stewardship.
                        We've expanded our facilities to include premium accommodations, professional surf instruction,
                        and comprehensive surf services.
                    </p>
                    <p class="text-gray-700 leading-relaxed">
                        Our dedication to quality and sustainability has made us a leader in Philippine surf tourism,
                        setting the standard for surf resorts in Southeast Asia.
                    </p>
                </div>
            </div>
        </div>

        <!-- Values -->
        <div class="bg-white rounded-lg shadow-lg p-8 md:p-12 mb-8">
            <h2 class="text-3xl font-bold text-gray-900 mb-8 text-center">Our Values</h2>
            <div class="grid grid-cols-1 md:grid-cols-3 gap-8">
                <div class="text-center">
                    <div class="bg-orange-100 w-20 h-20 rounded-full flex items-center justify-center mx-auto mb-4">
                        <i class="fas fa-water text-orange-600 text-2xl"></i>
                    </div>
                    <h3 class="text-xl font-semibold text-gray-900 mb-3">Surf Excellence</h3>
                    <p class="text-gray-600">We are committed to providing world-class surfing experiences with professional instruction and premium equipment.</p>
                </div>

                <div class="text-center">
                    <div class="bg-green-100 w-20 h-20 rounded-full flex items-center justify-center mx-auto mb-4">
                        <i class="fas fa-leaf text-green-600 text-2xl"></i>
                    </div>
                    <h3 class="text-xl font-semibold text-gray-900 mb-3">Environmental Stewardship</h3>
                    <p class="text-gray-600">We protect our pristine beaches and marine ecosystem through sustainable practices and community involvement.</p>
                </div>

                <div class="text-center">
                    <div class="bg-purple-100 w-20 h-20 rounded-full flex items-center justify-center mx-auto mb-4">
                        <i class="fas fa-users text-purple-600 text-2xl"></i>
                    </div>
                    <h3 class="text-xl font-semibold text-gray-900 mb-3">Community Focus</h3>
                    <p class="text-gray-600">We support local communities and share the economic benefits of tourism with the people of Davao Oriental.</p>
                </div>
            </div>
        </div>

        <!-- Team Section -->
        <div class="bg-white rounded-lg shadow-lg p-8 md:p-12 mb-8">
            <h2 class="text-3xl font-bold text-gray-900 mb-8 text-center">Meet Our Team</h2>
            <div class="grid grid-cols-1 md:grid-cols-3 gap-8">
                <div class="text-center">
                    <div class="w-32 h-32 bg-gradient-to-r from-orange-400 to-orange-600 rounded-full mx-auto mb-4 flex items-center justify-center">
                        <i class="fas fa-user text-white text-3xl"></i>
                    </div>
                    <h3 class="text-xl font-semibold text-gray-900 mb-2">Captain Rico</h3>
                    <p class="text-orange-600 mb-3">Founder & Resort Manager</p>
                    <p class="text-gray-600">Hospitality expert with 20+ years experience in coastal resort management.</p>
                </div>

                <div class="text-center">
                    <div class="w-32 h-32 bg-gradient-to-r from-green-400 to-green-600 rounded-full mx-auto mb-4 flex items-center justify-center">
                        <i class="fas fa-user text-white text-3xl"></i>
                    </div>
                    <h3 class="text-xl font-semibold text-gray-900 mb-2">Maria Cruz</h3>
                    <p class="text-green-600 mb-3">Operations Manager</p>
                    <p class="text-gray-600">Ensures every guest has an exceptional experience from arrival to departure.</p>
                </div>

                <div class="text-center">
                    <div class="w-32 h-32 bg-gradient-to-r from-purple-400 to-purple-600 rounded-full mx-auto mb-4 flex items-center justify-center">
                        <i class="fas fa-user text-white text-3xl"></i>
                    </div>
                    <h3 class="text-xl font-semibold text-gray-900 mb-2">Juan Santos</h3>
                    <p class="text-purple-600 mb-3">Surf Guide & Instructor</p>
                    <p class="text-gray-600">Certified instructor specializing in teaching surfers of all skill levels.</p>
                </div>
            </div>
        </div>

        <!-- Contact CTA -->
        <div class="bg-gradient-to-r from-orange-600 to-orange-800 text-white rounded-lg shadow-lg p-8 md:p-12 text-center">
            <h2 class="text-3xl font-bold mb-4">Ready for Your Beach Getaway?</h2>
            <p class="text-orange-100 mb-8 max-w-2xl mx-auto">
                Experience world-class hospitality at Bahandi sa Baybayon Resort. Whether you're seeking relaxation or adventure,
                our beautiful shores and exceptional service await you.
            </p>
            <div class="flex flex-col sm:flex-row gap-4 justify-center">
                <a href="resort-details.php?id=1" class="bg-white text-orange-600 hover:bg-gray-100 px-8 py-3 rounded-lg font-semibold transition-colors">
                    Book Your Stay
                </a>
                <a href="contact.php" class="bg-orange-700 hover:bg-orange-800 text-white px-8 py-3 rounded-lg font-semibold transition-colors">
                    Contact Us
                </a>
            </div>
        </div>
    </div>
</div>

<?php require_once 'includes/footer.php'; ?>



<?php
$page_title = 'Bahandi sa Baybayon Resort - Treasure of the Shore';
include 'includes/header.php';
?>
<div class="min-h-screen">
<div class="min-h-screen bg-gradient-to-br from-orange-50 via-white to-orange-50">
    <!-- Hero Section -->
    <section class="relative overflow-hidden min-h-screen">
        <!-- Background Swiper -->
        <div class="absolute inset-0 z-0">
            <div class="swiper heroBackgroundSwiper">
                <div class="swiper-wrapper">
                    <div class="swiper-slide">
                        <div class="w-full h-full bg-gradient-to-r from-orange-600 via-orange-700 to-orange-800 relative">
                            <img src="images/1.jpg" alt="Scenic Resort View 1" class="w-full h-full object-cover opacity-30">
                        </div>
                    </div>
                    <div class="swiper-slide">
                        <div class="w-full h-full bg-gradient-to-r from-orange-600 via-orange-700 to-orange-800 relative">
                            <img src="images/2.jpg" alt="Scenic Resort View 2" class="w-full h-full object-cover opacity-30">
                        </div>
                    </div>
                    <div class="swiper-slide">
                        <div class="w-full h-full bg-gradient-to-r from-orange-600 via-orange-700 to-orange-800 relative">
                            <img src="images/3.jpg" alt="Scenic Resort View 3" class="w-full h-full object-cover opacity-30">
                        </div>
                    </div>
                    <div class="swiper-slide">
                        <div class="w-full h-full bg-gradient-to-r from-orange-600 via-orange-700 to-orange-800 relative">
                            <img src="images/4.jpg" alt="Scenic Resort View 4" class="w-full h-full object-cover opacity-30">
                        </div>
                    </div>
                </div>
            </div>
        </div>

        <!-- Overlay -->
        <div class="absolute inset-0 bg-black bg-opacity-40 z-10"></div>

        <!-- Content -->
        <div class="relative z-20 max-w-6xl mx-auto px-4 py-20 lg:py-32 text-center min-h-screen flex items-center justify-center">
            <div class="w-full">
                <h1 class="text-4xl md:text-6xl font-bold text-white mb-6 leading-tight animate-fade-in">
                    Welcome to <span class="text-yellow-300 animate-pulse">Bahandi sa Baybayon Resort</span>
                </h1>
                <p class="text-lg md:text-xl mb-8 text-orange-100 max-w-2xl mx-auto leading-relaxed animate-fade-in animation-delay-300">
                    Experience world-class surfing and luxury accommodation in the heart of Davao Oriental. Book your ultimate surf adventure today!
                </p>

                <!-- Quick Search -->
                <div class="max-w-4xl mx-auto bg-white rounded-2xl p-6 md:p-8 shadow-2xl backdrop-blur-sm bg-opacity-95 animate-fade-in animation-delay-600">
                    <form action="resort-details.php" method="GET" class="grid grid-cols-1 md:grid-cols-4 gap-4 md:gap-6">
                        <input type="hidden" name="id" value="1"> <!-- Bahandi sa Baybayon Resort ID -->
                        <div class="space-y-2">
                            <label class="block text-sm font-semibold text-gray-700">Check-in</label>
                            <input type="date" name="check_in" class="w-full px-4 py-3 border-2 border-gray-200 rounded-xl focus:ring-4 focus:ring-orange-500 focus:border-transparent transition-all duration-200 text-gray-700" min="<?php echo date('Y-m-d'); ?>" required>
                        </div>
                        <div class="space-y-2">
                            <label class="block text-sm font-semibold text-gray-700">Check-out</label>
                            <input type="date" name="check_out" class="w-full px-4 py-3 border-2 border-gray-200 rounded-xl focus:ring-4 focus:ring-orange-500 focus:border-transparent transition-all duration-200 text-gray-700" min="<?php echo date('Y-m-d', strtotime('+1 day')); ?>" required>
                        </div>
                        <div class="space-y-2">
                            <label class="block text-sm font-semibold text-gray-700">Guests</label>
                            <select name="guests" class="w-full px-4 py-3 border-2 border-gray-200 rounded-xl focus:ring-4 focus:ring-orange-500 focus:border-transparent transition-all duration-200 text-gray-700">
                                <option value="1">1 Guest</option>
                                <option value="2" selected>2 Guests</option>
                                <option value="3">3 Guests</option>
                                <option value="4">4 Guests</option>
                                <option value="5">5+ Guests</option>
                            </select>
                        </div>
                        <div class="flex items-end">
                            <button type="submit" class="w-full bg-gradient-to-r from-orange-600 to-orange-700 hover:from-orange-700 hover:to-orange-800 text-white font-bold py-3 px-6 rounded-xl transition-all duration-300 transform hover:scale-105 hover:shadow-lg">
                                <i class="fas fa-search mr-2"></i>Check Availability
                            </button>
                        </div>
                    </form>
                </div>
            </div>
        </div>
    </section>

    <!-- About Bahandi sa Baybayon Resort -->
    <section class="py-16 lg:py-24">
        <div class="max-w-6xl mx-auto px-4">
            <div class="text-center mb-12">
                <h2 class="text-3xl md:text-4xl font-bold text-gray-900 mb-4">Experience Bahandi sa Baybayon Resort</h2>
                <p class="text-lg text-gray-600 max-w-2xl mx-auto">World-class surfing destination in Davao Oriental featuring pristine waves, luxury accommodations, and unforgettable adventures</p>
            </div>

            <div class="grid grid-cols-1 lg:grid-cols-2 gap-12 items-center">
                <!-- Resort Image -->
                <div class="relative">
                    <div class="bg-gradient-to-br from-orange-100 to-orange-200 rounded-2xl p-8 shadow-2xl">
                        <div class="text-center">
                            <div class="bg-orange-600 w-20 h-20 rounded-2xl flex items-center justify-center mx-auto mb-6">
                                <i class="fas fa-water text-3xl text-white"></i>
                            </div>
                            <h3 class="text-2xl font-bold text-gray-900 mb-4">Perfect Waves Year-Round</h3>
                            <p class="text-gray-700 mb-6">Located in one of the Philippines' premier surfing spots, Dahican offers consistent waves for all skill levels from beginners to professionals.</p>
                            <div class="grid grid-cols-2 gap-4 text-center">
                                <div class="bg-white rounded-xl p-4">
                                    <div class="text-2xl font-bold text-orange-600">6-10ft</div>
                                    <div class="text-sm text-gray-600">Wave Height</div>
                                </div>
                                <div class="bg-white rounded-xl p-4">
                                    <div class="text-2xl font-bold text-orange-600">12 Months</div>
                                    <div class="text-sm text-gray-600">Surf Season</div>
                                </div>
                            </div>
                        </div>
                    </div>
                </div>

                <!-- Resort Features -->
                <div class="space-y-6">
                    <div class="bg-white rounded-2xl p-6 shadow-lg">
                        <div class="flex items-start">
                            <div class="bg-green-100 w-12 h-12 rounded-xl flex items-center justify-center mr-4 flex-shrink-0">
                                <i class="fas fa-bed text-green-600"></i>
                            </div>
                            <div>
                                <h4 class="text-xl font-bold text-gray-900 mb-2">Luxury Accommodations</h4>
                                <p class="text-gray-600">Comfortable rooms with ocean views, modern amenities, and personalized service for the ultimate surf retreat experience.</p>
                            </div>
                        </div>
                    </div>

                    <div class="bg-white rounded-2xl p-6 shadow-lg">
                        <div class="flex items-start">
                            <div class="bg-orange-100 w-12 h-12 rounded-xl flex items-center justify-center mr-4 flex-shrink-0">
                                <i class="fas fa-utensils text-orange-600"></i>
                            </div>
                            <div>
                                <h4 class="text-xl font-bold text-gray-900 mb-2">Surf & Stay Packages</h4>
                                <p class="text-gray-600">Comprehensive packages including accommodation, surf lessons, board rentals, and meals for the complete surfing vacation.</p>
                            </div>
                        </div>
                    </div>

                    <div class="bg-white rounded-2xl p-6 shadow-lg">
                        <div class="flex items-start">
                            <div class="bg-purple-100 w-12 h-12 rounded-xl flex items-center justify-center mr-4 flex-shrink-0">
                                <i class="fas fa-users text-purple-600"></i>
                            </div>
                            <div>
                                <h4 class="text-xl font-bold text-gray-900 mb-2">Expert Surf Instructors</h4>
                                <p class="text-gray-600">Learn from certified surf instructors with years of experience in Philippine waters and international surfing credentials.</p>
                            </div>
                        </div>
                    </div>
                </div>
            </div>

            <div class="text-center mt-12">
                <a href="resort-details.php?id=1" class="inline-flex items-center bg-gradient-to-r from-orange-600 to-orange-700 hover:from-orange-700 hover:to-orange-800 text-white font-bold py-4 px-8 rounded-xl transition-all duration-300 transform hover:scale-105 hover:shadow-xl">
                    <i class="fas fa-calendar-check mr-2"></i>Book Your Surf Stay
                </a>
            </div>
        </div>
    </section>

    <!-- Features Section -->
    <section class="py-16 lg:py-24 bg-gradient-to-br from-gray-50 to-orange-50">
        <div class="max-w-6xl mx-auto px-4">
            <div class="text-center mb-12">
                <h2 class="text-3xl md:text-4xl font-bold text-gray-900 mb-4">Why Choose Us?</h2>
                <p class="text-lg text-gray-600 max-w-2xl mx-auto">Experience the difference with our premium resort booking platform</p>
            </div>

            <div class="grid grid-cols-1 md:grid-cols-3 gap-8 lg:gap-12">
                <div class="text-center group">
                    <div class="bg-gradient-to-br from-orange-100 to-orange-200 w-20 h-20 lg:w-24 lg:h-24 rounded-2xl flex items-center justify-center mx-auto mb-6 group-hover:scale-110 transition-transform duration-300 shadow-lg">
                        <i class="fas fa-search text-3xl lg:text-4xl text-orange-600"></i>
                    </div>
                    <h3 class="text-xl lg:text-2xl font-bold mb-4 text-gray-900">Smart Search</h3>
                    <p class="text-gray-600 leading-relaxed">Find the perfect resort with our advanced search filters and detailed resort information at your fingertips.</p>
                </div>

                <div class="text-center group">
                    <div class="bg-gradient-to-br from-green-100 to-green-200 w-20 h-20 lg:w-24 lg:h-24 rounded-2xl flex items-center justify-center mx-auto mb-6 group-hover:scale-110 transition-transform duration-300 shadow-lg">
                        <i class="fas fa-calendar-check text-3xl lg:text-4xl text-green-600"></i>
                    </div>
                    <h3 class="text-xl lg:text-2xl font-bold mb-4 text-gray-900">Instant Booking</h3>
                    <p class="text-gray-600 leading-relaxed">Book your resort stay instantly with secure payment processing and immediate confirmation via email.</p>
                </div>

                <div class="text-center group">
                    <div class="bg-gradient-to-br from-purple-100 to-purple-200 w-20 h-20 lg:w-24 lg:h-24 rounded-2xl flex items-center justify-center mx-auto mb-6 group-hover:scale-110 transition-transform duration-300 shadow-lg">
                        <i class="fas fa-headset text-3xl lg:text-4xl text-purple-600"></i>
                    </div>
                    <h3 class="text-xl lg:text-2xl font-bold mb-4 text-gray-900">24/7 Support</h3>
                    <p class="text-gray-600 leading-relaxed">Get help anytime with our dedicated customer support team ready to assist with your booking needs.</p>
                </div>
            </div>
        </div>
    </section>
</div>

<script>
    // Initialize Swiper for hero background
    const heroBackgroundSwiper = new Swiper('.heroBackgroundSwiper', {
        slidesPerView: 1,
        loop: true,
        autoplay: {
            delay: 5000,
            disableOnInteraction: false,
        },
        effect: 'fade',
        fadeEffect: {
            crossFade: true
        },
        speed: 2000,
        allowTouchMove: false,
    });

    // Initialize Swiper for featured resorts
    const featuredResortsSwiper = new Swiper('.featuredResortsSwiper', {
        slidesPerView: 1,
        spaceBetween: 20,
        loop: true,
        autoplay: {
            delay: 4000,
            disableOnInteraction: false,
        },
        pagination: {
            el: '.swiper-pagination',
            clickable: true,
        },
        navigation: {
            nextEl: '.swiper-button-next',
            prevEl: '.swiper-button-prev',
        },
        breakpoints: {
            640: {
                slidesPerView: 2,
                spaceBetween: 20,
            },
            1024: {
                slidesPerView: 3,
                spaceBetween: 30,
            },
        },
        effect: 'slide',
        speed: 600,
    });
</script>

<?php include 'includes/footer.php'; ?>



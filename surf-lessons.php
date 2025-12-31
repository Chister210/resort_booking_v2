<?php
$page_title = 'Surf Lessons - Bahandi sa Baybayon Resort';
include 'includes/header.php';
?>

<div class="min-h-screen bg-gradient-to-br from-orange-50 to-white">
    <!-- Hero Section -->
    <section class="relative bg-gradient-to-r from-orange-600 to-orange-800 text-white py-20">
        <div class="absolute inset-0 bg-black opacity-20"></div>
        <div class="relative max-w-6xl mx-auto px-4 text-center">
            <h1 class="text-4xl md:text-5xl font-bold mb-4">🏄 Surf Lessons</h1>
            <p class="text-xl text-orange-100">Learn to ride the waves at Dahican Beach</p>
        </div>
    </section>

    <!-- Main Content -->
    <div class="max-w-6xl mx-auto px-4 py-12">
        
        <!-- Introduction -->
        <div class="bg-white rounded-lg shadow-md p-8 mb-8">
            <h2 class="text-3xl font-bold text-gray-900 mb-4">Experience World-Class Surfing</h2>
            <p class="text-gray-700 leading-relaxed mb-4">
                Dahican Beach in Davao Oriental is renowned for its consistent waves and perfect conditions for both beginners and experienced surfers. 
                Our professional surf instructors will guide you through an unforgettable surfing experience.
            </p>
            <p class="text-gray-700 leading-relaxed">
                Whether you're catching your first wave or perfecting your technique, we offer personalized lessons tailored to your skill level.
            </p>
        </div>

        <!-- Lesson Packages -->
        <h2 class="text-3xl font-bold text-gray-900 mb-6 text-center">Surf Lesson Packages</h2>
        
        <div class="grid grid-cols-1 md:grid-cols-3 gap-6 mb-12">
            <!-- Beginner Package -->
            <div class="bg-white rounded-lg shadow-md overflow-hidden hover:shadow-xl transition-shadow duration-300">
                <div class="bg-gradient-to-r from-blue-500 to-blue-600 text-white p-6">
                    <h3 class="text-2xl font-bold mb-2">🌊 Beginner</h3>
                    <p class="text-blue-100">Perfect for first-timers</p>
                </div>
                <div class="p-6">
                    <div class="text-3xl font-bold text-gray-900 mb-4">$50 <span class="text-lg font-normal text-gray-600">/ 2 hours</span></div>
                    <ul class="space-y-3 mb-6">
                        <li class="flex items-start">
                            <i class="fas fa-check text-green-500 mt-1 mr-2"></i>
                            <span>Beach safety orientation</span>
                        </li>
                        <li class="flex items-start">
                            <i class="fas fa-check text-green-500 mt-1 mr-2"></i>
                            <span>Basic surfing techniques</span>
                        </li>
                        <li class="flex items-start">
                            <i class="fas fa-check text-green-500 mt-1 mr-2"></i>
                            <span>Surfboard rental included</span>
                        </li>
                        <li class="flex items-start">
                            <i class="fas fa-check text-green-500 mt-1 mr-2"></i>
                            <span>1-on-1 instructor guidance</span>
                        </li>
                        <li class="flex items-start">
                            <i class="fas fa-check text-green-500 mt-1 mr-2"></i>
                            <span>Safety equipment provided</span>
                        </li>
                    </ul>
                    <a href="contact.php?subject=Beginner Surf Lesson" class="block w-full bg-blue-600 text-white text-center py-3 rounded-md hover:bg-blue-700 transition-colors">
                        Book Now
                    </a>
                </div>
            </div>

            <!-- Intermediate Package -->
            <div class="bg-white rounded-lg shadow-md overflow-hidden hover:shadow-xl transition-shadow duration-300 border-2 border-orange-500">
                <div class="bg-gradient-to-r from-orange-500 to-orange-600 text-white p-6">
                    <div class="flex items-center justify-between mb-2">
                        <h3 class="text-2xl font-bold">🏄 Intermediate</h3>
                        <span class="bg-yellow-400 text-orange-900 text-xs font-bold px-2 py-1 rounded">POPULAR</span>
                    </div>
                    <p class="text-orange-100">Build your skills</p>
                </div>
                <div class="p-6">
                    <div class="text-3xl font-bold text-gray-900 mb-4">$75 <span class="text-lg font-normal text-gray-600">/ 3 hours</span></div>
                    <ul class="space-y-3 mb-6">
                        <li class="flex items-start">
                            <i class="fas fa-check text-green-500 mt-1 mr-2"></i>
                            <span>Advanced wave reading</span>
                        </li>
                        <li class="flex items-start">
                            <i class="fas fa-check text-green-500 mt-1 mr-2"></i>
                            <span>Turning & maneuvering</span>
                        </li>
                        <li class="flex items-start">
                            <i class="fas fa-check text-green-500 mt-1 mr-2"></i>
                            <span>Premium board selection</span>
                        </li>
                        <li class="flex items-start">
                            <i class="fas fa-check text-green-500 mt-1 mr-2"></i>
                            <span>Video analysis included</span>
                        </li>
                        <li class="flex items-start">
                            <i class="fas fa-check text-green-500 mt-1 mr-2"></i>
                            <span>Small group (max 3)</span>
                        </li>
                    </ul>
                    <a href="contact.php?subject=Intermediate Surf Lesson" class="block w-full bg-orange-600 text-white text-center py-3 rounded-md hover:bg-orange-700 transition-colors">
                        Book Now
                    </a>
                </div>
            </div>

            <!-- Advanced Package -->
            <div class="bg-white rounded-lg shadow-md overflow-hidden hover:shadow-xl transition-shadow duration-300">
                <div class="bg-gradient-to-r from-purple-500 to-purple-600 text-white p-6">
                    <h3 class="text-2xl font-bold mb-2">⚡ Advanced</h3>
                    <p class="text-purple-100">Master the waves</p>
                </div>
                <div class="p-6">
                    <div class="text-3xl font-bold text-gray-900 mb-4">$100 <span class="text-lg font-normal text-gray-600">/ 4 hours</span></div>
                    <ul class="space-y-3 mb-6">
                        <li class="flex items-start">
                            <i class="fas fa-check text-green-500 mt-1 mr-2"></i>
                            <span>Competition techniques</span>
                        </li>
                        <li class="flex items-start">
                            <i class="fas fa-check text-green-500 mt-1 mr-2"></i>
                            <span>Aerial & tricks coaching</span>
                        </li>
                        <li class="flex items-start">
                            <i class="fas fa-check text-green-500 mt-1 mr-2"></i>
                            <span>Professional board setup</span>
                        </li>
                        <li class="flex items-start">
                            <i class="fas fa-check text-green-500 mt-1 mr-2"></i>
                            <span>Personalized training plan</span>
                        </li>
                        <li class="flex items-start">
                            <i class="fas fa-check text-green-500 mt-1 mr-2"></i>
                            <span>Access to best surf spots</span>
                        </li>
                    </ul>
                    <a href="contact.php?subject=Advanced Surf Lesson" class="block w-full bg-purple-600 text-white text-center py-3 rounded-md hover:bg-purple-700 transition-colors">
                        Book Now
                    </a>
                </div>
            </div>
        </div>

        <!-- What to Expect -->
        <div class="bg-gradient-to-r from-orange-100 to-orange-50 rounded-lg p-8 mb-12">
            <h2 class="text-3xl font-bold text-gray-900 mb-6 text-center">What to Expect</h2>
            <div class="grid grid-cols-1 md:grid-cols-2 lg:grid-cols-4 gap-6">
                <div class="text-center">
                    <div class="bg-white rounded-full w-16 h-16 flex items-center justify-center mx-auto mb-4">
                        <i class="fas fa-user-tie text-3xl text-orange-600"></i>
                    </div>
                    <h3 class="font-bold text-lg mb-2">Expert Instructors</h3>
                    <p class="text-gray-600 text-sm">Certified professionals with years of experience</p>
                </div>
                
                <div class="text-center">
                    <div class="bg-white rounded-full w-16 h-16 flex items-center justify-center mx-auto mb-4">
                        <i class="fas fa-shield-alt text-3xl text-orange-600"></i>
                    </div>
                    <h3 class="font-bold text-lg mb-2">Safety First</h3>
                    <p class="text-gray-600 text-sm">All safety equipment and insurance included</p>
                </div>
                
                <div class="text-center">
                    <div class="bg-white rounded-full w-16 h-16 flex items-center justify-center mx-auto mb-4">
                        <i class="fas fa-camera text-3xl text-orange-600"></i>
                    </div>
                    <h3 class="font-bold text-lg mb-2">Photo Memories</h3>
                    <p class="text-gray-600 text-sm">Complimentary session photos</p>
                </div>
                
                <div class="text-center">
                    <div class="bg-white rounded-full w-16 h-16 flex items-center justify-center mx-auto mb-4">
                        <i class="fas fa-award text-3xl text-orange-600"></i>
                    </div>
                    <h3 class="font-bold text-lg mb-2">Certificate</h3>
                    <p class="text-gray-600 text-sm">Receive a completion certificate</p>
                </div>
            </div>
        </div>

        <!-- FAQ Section -->
        <div class="bg-white rounded-lg shadow-md p-8">
            <h2 class="text-3xl font-bold text-gray-900 mb-6">Frequently Asked Questions</h2>
            
            <div class="space-y-4">
                <div class="border-b pb-4">
                    <h3 class="font-bold text-lg text-gray-900 mb-2">Do I need any prior experience?</h3>
                    <p class="text-gray-600">No! Our beginner lessons are perfect for complete first-timers. We'll teach you everything from scratch.</p>
                </div>
                
                <div class="border-b pb-4">
                    <h3 class="font-bold text-lg text-gray-900 mb-2">What should I bring?</h3>
                    <p class="text-gray-600">Just bring swimwear, sunscreen, and a towel. We provide all surfing equipment and safety gear.</p>
                </div>
                
                <div class="border-b pb-4">
                    <h3 class="font-bold text-lg text-gray-900 mb-2">What's the best time for lessons?</h3>
                    <p class="text-gray-600">Early morning (6-9 AM) offers the best wave conditions and cooler temperatures. We also offer afternoon sessions.</p>
                </div>
                
                <div class="border-b pb-4">
                    <h3 class="font-bold text-lg text-gray-900 mb-2">Can I book a private lesson?</h3>
                    <p class="text-gray-600">Yes! All our packages can be customized for private 1-on-1 instruction. Contact us for pricing.</p>
                </div>
                
                <div>
                    <h3 class="font-bold text-lg text-gray-900 mb-2">What if the weather is bad?</h3>
                    <p class="text-gray-600">Safety is our priority. We'll reschedule or provide a full refund if conditions are unsafe.</p>
                </div>
            </div>
        </div>

        <!-- CTA Section -->
        <div class="mt-12 bg-gradient-to-r from-orange-600 to-orange-800 rounded-lg p-8 text-center text-white">
            <h2 class="text-3xl font-bold mb-4">Ready to Catch Some Waves?</h2>
            <p class="text-xl text-orange-100 mb-6">Book your surf lesson today and experience the thrill of riding the waves!</p>
            <div class="flex flex-col sm:flex-row gap-4 justify-center">
                <a href="contact.php?subject=Surf Lesson Inquiry" class="bg-white text-orange-600 px-8 py-3 rounded-md font-bold hover:bg-orange-50 transition-colors">
                    Contact Us
                </a>
                <a href="resort-details.php?id=1" class="bg-orange-900 text-white px-8 py-3 rounded-md font-bold hover:bg-orange-950 transition-colors">
                    View Rooms & Book Stay
                </a>
            </div>
        </div>
    </div>
</div>

<?php include 'includes/footer.php'; ?>

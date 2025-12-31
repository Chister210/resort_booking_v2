<?php
$page_title = "Contact Us - Bahandi sa Baybayon Resort";
require_once 'includes/header.php';
?>

<div class="min-h-screen bg-gray-50">
    <!-- Page Header -->
    <div class="bg-gradient-to-r from-orange-600 to-orange-800 text-white py-16">
        <div class="max-w-4xl mx-auto px-4 text-center">
            <h1 class="text-4xl md:text-5xl font-bold mb-4">Contact Us</h1>
            <p class="text-xl text-orange-100">Get in touch for bookings, surf lessons, or wave updates</p>
        </div>
    </div>

    <!-- Content -->
    <div class="max-w-6xl mx-auto px-4 py-12">
        <div class="grid grid-cols-1 lg:grid-cols-2 gap-12">
            <!-- Contact Information -->
            <div class="space-y-8">
                <div>
                    <h2 class="text-3xl font-bold text-gray-900 mb-6">Get in Touch</h2>
                    <p class="text-gray-600 text-lg leading-relaxed">
                        Ready to experience world-class surfing at Dahican Beach? Have questions about our
                        accommodations, surf lessons, or wave conditions? Our team is here to help you plan
                        the perfect surf adventure!
                    </p>
                </div>

                <!-- Contact Methods -->
                <div class="space-y-6">
                    <div class="flex items-start space-x-4">
                        <div class="bg-orange-100 p-4 rounded-lg flex-shrink-0">
                            <i class="fas fa-envelope text-orange-600 text-xl"></i>
                        </div>
                        <div>
                            <h3 class="text-xl font-semibold text-gray-900 mb-2">Email Support</h3>
                            <div class="space-y-1">
                                <p class="text-gray-600"><strong>General Inquiries:</strong> info@dahicansurfresort.com</p>
                                <p class="text-gray-600"><strong>Booking Support:</strong> bookings@dahicansurfresort.com</p>
                                <p class="text-gray-600"><strong>Surf Lessons:</strong> lessons@dahicansurfresort.com</p>
                                <p class="text-gray-600"><strong>Wave Reports:</strong> waves@dahicansurfresort.com</p>
                            </div>
                            <p class="text-sm text-gray-500 mt-2">We respond within 24 hours</p>
                        </div>
                    </div>

                    <div class="flex items-start space-x-4">
                        <div class="bg-green-100 p-4 rounded-lg flex-shrink-0">
                            <i class="fas fa-phone text-green-600 text-xl"></i>
                        </div>
                        <div>
                            <h3 class="text-xl font-semibold text-gray-900 mb-2">Phone Support</h3>
                            <div class="space-y-1">
                                <p class="text-gray-600"><strong>Main Line:</strong> +63 917 123 4567</p>
                                <p class="text-gray-600"><strong>Emergency:</strong> +63 917 123 4568</p>
                                <p class="text-gray-600"><strong>International:</strong> +63 917 123 4569</p>
                            </div>
                            <p class="text-sm text-gray-500 mt-2">Daily: 7AM-8PM PHT | Emergency: 24/7</p>
                        </div>
                    </div>

                    <div class="flex items-start space-x-4">
                        <div class="bg-purple-100 p-4 rounded-lg flex-shrink-0">
                            <i class="fas fa-map-marker-alt text-purple-600 text-xl"></i>
                        </div>
                        <div>
                            <h3 class="text-xl font-semibold text-gray-900 mb-2">Resort Location</h3>
                            <p class="text-gray-600">
                                Dahican Beach, Caraga<br>
                                Davao Oriental, Philippines<br>
                                Accessible via Davao City (2.5 hours)
                            </p>
                            <p class="text-sm text-gray-500 mt-2">GPS: 7.1234°N, 126.5678°E</p>
                        </div>
                    </div>

                    <div class="flex items-start space-x-4">
                        <div class="bg-orange-100 p-4 rounded-lg flex-shrink-0">
                            <i class="fas fa-clock text-orange-600 text-xl"></i>
                        </div>
                        <div>
                            <h3 class="text-xl font-semibold text-gray-900 mb-2">Operating Hours</h3>
                            <div class="space-y-1 text-gray-600">
                                <p><strong>Daily Operations:</strong> 7:00 AM - 8:00 PM PHT</p>
                                <p><strong>Surf Lessons:</strong> 8:00 AM - 5:00 PM PHT</p>
                                <p><strong>Wave Reports:</strong> 24/7 Online</p>
                                <p><strong>Emergency Support:</strong> 24/7</p>
                            </div>
                        </div>
                    </div>
                </div>

                <!-- Social Media -->
                <div>
                    <h3 class="text-xl font-semibold text-gray-900 mb-4">Follow Our Waves</h3>
                    <p class="text-gray-600 mb-4">Stay connected for surf updates, wave reports, and exclusive surf content.</p>
                    <div class="flex space-x-4">
                        <a href="https://facebook.com/dahicansurfresort" target="_blank" class="bg-orange-600 hover:bg-orange-700 text-white p-3 rounded-lg transition-colors">
                            <i class="fab fa-facebook-f"></i>
                        </a>
                        <a href="https://instagram.com/dahicansurfresort" target="_blank" class="bg-pink-600 hover:bg-pink-700 text-white p-3 rounded-lg transition-colors">
                            <i class="fab fa-instagram"></i>
                        </a>
                        <a href="https://twitter.com/dahicansurf" target="_blank" class="bg-orange-400 hover:bg-orange-500 text-white p-3 rounded-lg transition-colors">
                            <i class="fab fa-twitter"></i>
                        </a>
                        <a href="https://youtube.com/dahicansurfresort" target="_blank" class="bg-red-600 hover:bg-red-700 text-white p-3 rounded-lg transition-colors">
                            <i class="fab fa-youtube"></i>
                        </a>
                    </div>
                </div>
            </div>

            <!-- Contact Form -->
            <div class="bg-white rounded-lg shadow-lg p-8">
                <h2 class="text-2xl font-bold text-gray-900 mb-6">Send us a Message</h2>

                <form class="space-y-6" id="contactForm">
                    <div class="grid grid-cols-1 md:grid-cols-2 gap-6">
                        <div>
                            <label for="firstName" class="block text-sm font-medium text-gray-700 mb-2">First Name *</label>
                            <input type="text" id="firstName" name="firstName" required
                                   class="w-full px-3 py-2 border border-gray-300 rounded-md focus:ring-2 focus:ring-orange-500 focus:border-transparent">
                        </div>
                        <div>
                            <label for="lastName" class="block text-sm font-medium text-gray-700 mb-2">Last Name *</label>
                            <input type="text" id="lastName" name="lastName" required
                                   class="w-full px-3 py-2 border border-gray-300 rounded-md focus:ring-2 focus:ring-orange-500 focus:border-transparent">
                        </div>
                    </div>

                    <div>
                        <label for="email" class="block text-sm font-medium text-gray-700 mb-2">Email Address *</label>
                        <input type="email" id="email" name="email" required
                               class="w-full px-3 py-2 border border-gray-300 rounded-md focus:ring-2 focus:ring-orange-500 focus:border-transparent">
                    </div>

                    <div>
                        <label for="phone" class="block text-sm font-medium text-gray-700 mb-2">Phone Number</label>
                        <input type="tel" id="phone" name="phone"
                               class="w-full px-3 py-2 border border-gray-300 rounded-md focus:ring-2 focus:ring-orange-500 focus:border-transparent">
                    </div>

                    <div>
                        <label for="subject" class="block text-sm font-medium text-gray-700 mb-2">Subject *</label>
                        <select id="subject" name="subject" required
                                class="w-full px-3 py-2 border border-gray-300 rounded-md focus:ring-2 focus:ring-orange-500 focus:border-transparent">
                            <option value="">Select a subject</option>
                            <option value="booking">Booking Inquiry</option>
                            <option value="surf-lessons">Surf Lessons</option>
                            <option value="wave-report">Wave Conditions</option>
                            <option value="accommodation">Accommodation</option>
                            <option value="feedback">Feedback</option>
                            <option value="other">Other</option>
                        </select>
                    </div>

                    <div>
                        <label for="bookingRef" class="block text-sm font-medium text-gray-700 mb-2">Booking Reference (if applicable)</label>
                        <input type="text" id="bookingRef" name="bookingRef"
                               class="w-full px-3 py-2 border border-gray-300 rounded-md focus:ring-2 focus:ring-orange-500 focus:border-transparent"
                               placeholder="RB-XXXXXXX">
                    </div>

                    <div>
                        <label for="message" class="block text-sm font-medium text-gray-700 mb-2">Message *</label>
                        <textarea id="message" name="message" rows="6" required
                                  class="w-full px-3 py-2 border border-gray-300 rounded-md focus:ring-2 focus:ring-orange-500 focus:border-transparent"
                                  placeholder="Please describe your inquiry in detail..."></textarea>
                    </div>

                    <div class="flex items-start space-x-3">
                        <input type="checkbox" id="newsletter" name="newsletter" class="mt-1">
                        <label for="newsletter" class="text-sm text-gray-600">
                            I would like to receive updates and promotional offers from Bahandi sa Baybayon Resort.
                        </label>
                    </div>

                    <button type="submit" class="w-full bg-orange-600 hover:bg-orange-700 text-white font-semibold py-3 px-4 rounded-md transition-colors duration-200">
                        Send Message
                    </button>
                </form>

                <!-- Success/Error Messages -->
                <div id="formMessage" class="mt-4 p-4 rounded-md hidden"></div>
            </div>
        </div>

        <!-- FAQ Section -->
        <div class="bg-white rounded-lg shadow-lg p-8 mt-12">
            <h2 class="text-2xl font-bold text-gray-900 mb-6 text-center">Frequently Asked Questions</h2>
            <div class="grid grid-cols-1 md:grid-cols-2 gap-6">
                <div>
                    <h3 class="font-semibold text-gray-900 mb-3">How quickly will I get a response?</h3>
                    <p class="text-gray-600 text-sm">We typically respond to all inquiries within 24 hours. Surf lesson bookings and wave condition questions are prioritized.</p>
                </div>
                <div>
                    <h3 class="font-semibold text-gray-900 mb-3">Do you offer phone support?</h3>
                    <p class="text-gray-600 text-sm">Yes, our phone support is available daily from 7 AM to 8 PM Philippine time for urgent matters.</p>
                </div>
                <div>
                    <h3 class="font-semibold text-gray-900 mb-3">Can I visit the resort?</h3>
                    <p class="text-gray-600 text-sm">Yes! The resort is open to visitors. Please contact us in advance to arrange transportation from Davao City.</p>
                </div>
                <div>
                    <h3 class="font-semibold text-gray-900 mb-3">Do you provide surf lessons?</h3>
                    <p class="text-gray-600 text-sm">Absolutely! We offer professional surf instruction for all skill levels, from complete beginners to advanced riders.</p>
                </div>
            </div>
            <div class="text-center mt-6">
                <a href="faq.php" class="text-orange-600 hover:text-orange-800 font-medium">View all FAQs →</a>
            </div>
        </div>
    </div>
</div>

<script>
// Form submission handling
document.getElementById('contactForm').addEventListener('submit', function(e) {
    e.preventDefault();

    const formData = new FormData(this);
    const messageDiv = document.getElementById('formMessage');

    // Show loading state
    const submitBtn = this.querySelector('button[type="submit"]');
    const originalText = submitBtn.textContent;
    submitBtn.textContent = 'Sending...';
    submitBtn.disabled = true;

    // Simulate form submission (replace with actual API call)
    setTimeout(() => {
        messageDiv.className = 'mt-4 p-4 rounded-md bg-green-50 border border-green-200';
        messageDiv.innerHTML = `
            <div class="flex items-center">
                <i class="fas fa-check-circle text-green-600 mr-2"></i>
                <span class="text-green-800">Thank you for your message! We'll get back to you within 24 hours.</span>
            </div>
        `;
        messageDiv.classList.remove('hidden');

        // Reset form
        this.reset();
        submitBtn.textContent = originalText;
        submitBtn.disabled = false;

        // Hide message after 5 seconds
        setTimeout(() => {
            messageDiv.classList.add('hidden');
        }, 5000);
    }, 2000);
});
</script>

<?php require_once 'includes/footer.php'; ?>



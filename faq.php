<?php
$page_title = "Frequently Asked Questions - ResortBooking";
require_once 'includes/header.php';
?>

<div class="min-h-screen bg-gray-50">
    <!-- Page Header -->
    <div class="bg-gradient-to-r from-orange-600 to-orange-800 text-white py-16">
        <div class="max-w-4xl mx-auto px-4 text-center">
            <h1 class="text-4xl md:text-5xl font-bold mb-4">Frequently Asked Questions</h1>
            <p class="text-xl text-orange-100">Find answers to common questions about bookings, payments, and services</p>
        </div>
    </div>

    <!-- Content -->
    <div class="max-w-4xl mx-auto px-4 py-12">
        <div class="bg-white rounded-lg shadow-lg p-8 md:p-12">
            <!-- Search Bar -->
            <div class="mb-8">
                <div class="relative">
                    <input type="text" id="faqSearch" placeholder="Search FAQs..." class="w-full px-4 py-3 border border-gray-300 rounded-lg focus:ring-2 focus:ring-orange-500 focus:border-transparent">
                    <i class="fas fa-search absolute right-3 top-3 text-gray-400"></i>
                </div>
            </div>

            <!-- FAQ Accordion -->
            <div class="space-y-4">
                <!-- Booking FAQs -->
                <div class="faq-category">
                    <h2 class="text-2xl font-bold text-gray-900 mb-6 flex items-center">
                        <i class="fas fa-calendar-check text-orange-600 mr-3"></i>
                        Booking & Reservations
                    </h2>

                    <div class="space-y-4">
                        <div class="faq-item border border-gray-200 rounded-lg">
                            <button class="faq-question w-full text-left px-6 py-4 focus:outline-none focus:ring-2 focus:ring-orange-500 rounded-lg" onclick="toggleFAQ(this)">
                                <div class="flex items-center justify-between">
                                    <h3 class="text-lg font-semibold text-gray-900">How do I make a booking?</h3>
                                    <i class="fas fa-chevron-down text-gray-400 transform transition-transform"></i>
                                </div>
                            </button>
                            <div class="faq-answer px-6 pb-4 hidden">
                                <p class="text-gray-700 mt-2">To make a booking, browse our resorts, select your preferred dates and room type, then click "Book Now". Follow the checkout process to complete your reservation. You'll receive a confirmation email with all booking details.</p>
                            </div>
                        </div>

                        <div class="faq-item border border-gray-200 rounded-lg">
                            <button class="faq-question w-full text-left px-6 py-4 focus:outline-none focus:ring-2 focus:ring-orange-500 rounded-lg" onclick="toggleFAQ(this)">
                                <div class="flex items-center justify-between">
                                    <h3 class="text-lg font-semibold text-gray-900">Can I modify my booking after confirmation?</h3>
                                    <i class="fas fa-chevron-down text-gray-400 transform transition-transform"></i>
                                </div>
                            </button>
                            <div class="faq-answer px-6 pb-4 hidden">
                                <p class="text-gray-700 mt-2">Yes, you can modify your booking up to 7 days before check-in, subject to availability. Contact our support team or use the "My Bookings" section in your dashboard. Additional charges may apply for changes.</p>
                            </div>
                        </div>

                        <div class="faq-item border border-gray-200 rounded-lg">
                            <button class="faq-question w-full text-left px-6 py-4 focus:outline-none focus:ring-2 focus:ring-orange-500 rounded-lg" onclick="toggleFAQ(this)">
                                <div class="flex items-center justify-between">
                                    <h3 class="text-lg font-semibold text-gray-900">What's the cancellation policy?</h3>
                                    <i class="fas fa-chevron-down text-gray-400 transform transition-transform"></i>
                                </div>
                            </button>
                            <div class="faq-answer px-6 pb-4 hidden">
                                <p class="text-gray-700 mt-2">Free cancellation up to 7 days before check-in. 50% refund for cancellations 3-7 days before check-in. No refund for cancellations within 72 hours. Special rates may have different terms.</p>
                            </div>
                        </div>
                    </div>
                </div>

                <!-- Payment FAQs -->
                <div class="faq-category">
                    <h2 class="text-2xl font-bold text-gray-900 mb-6 flex items-center">
                        <i class="fas fa-credit-card text-orange-600 mr-3"></i>
                        Payments & Billing
                    </h2>

                    <div class="space-y-4">
                        <div class="faq-item border border-gray-200 rounded-lg">
                            <button class="faq-question w-full text-left px-6 py-4 focus:outline-none focus:ring-2 focus:ring-orange-500 rounded-lg" onclick="toggleFAQ(this)">
                                <div class="flex items-center justify-between">
                                    <h3 class="text-lg font-semibold text-gray-900">What payment methods do you accept?</h3>
                                    <i class="fas fa-chevron-down text-gray-400 transform transition-transform"></i>
                                </div>
                            </button>
                            <div class="faq-answer px-6 pb-4 hidden">
                                <p class="text-gray-700 mt-2">We accept major credit cards (Visa, MasterCard, American Express), PayPal, bank transfers, and other secure payment methods. All transactions are processed through encrypted, PCI-compliant gateways.</p>
                            </div>
                        </div>

                        <div class="faq-item border border-gray-200 rounded-lg">
                            <button class="faq-question w-full text-left px-6 py-4 focus:outline-none focus:ring-2 focus:ring-orange-500 rounded-lg" onclick="toggleFAQ(this)">
                                <div class="flex items-center justify-between">
                                    <h3 class="text-lg font-semibold text-gray-900">Is my payment information secure?</h3>
                                    <i class="fas fa-chevron-down text-gray-400 transform transition-transform"></i>
                                </div>
                            </button>
                            <div class="faq-answer px-6 pb-4 hidden">
                                <p class="text-gray-700 mt-2">Yes, we use SSL encryption and work with certified payment processors. We never store your full credit card details on our servers. All payment information is handled securely and in compliance with PCI DSS standards.</p>
                            </div>
                        </div>

                        <div class="faq-item border border-gray-200 rounded-lg">
                            <button class="faq-question w-full text-left px-6 py-4 focus:outline-none focus:ring-2 focus:ring-orange-500 rounded-lg" onclick="toggleFAQ(this)">
                                <div class="flex items-center justify-between">
                                    <h3 class="text-lg font-semibold text-gray-900">When will I be charged?</h3>
                                    <i class="fas fa-chevron-down text-gray-400 transform transition-transform"></i>
                                </div>
                            </button>
                            <div class="faq-answer px-6 pb-4 hidden">
                                <p class="text-gray-700 mt-2">Payment is typically charged immediately upon booking confirmation, unless you choose a payment plan or the resort has different terms. You'll receive a receipt via email after successful payment.</p>
                            </div>
                        </div>
                    </div>
                </div>

                <!-- Account FAQs -->
                <div class="faq-category">
                    <h2 class="text-2xl font-bold text-gray-900 mb-6 flex items-center">
                        <i class="fas fa-user text-orange-600 mr-3"></i>
                        Account & Support
                    </h2>

                    <div class="space-y-4">
                        <div class="faq-item border border-gray-200 rounded-lg">
                            <button class="faq-question w-full text-left px-6 py-4 focus:outline-none focus:ring-2 focus:ring-orange-500 rounded-lg" onclick="toggleFAQ(this)">
                                <div class="flex items-center justify-between">
                                    <h3 class="text-lg font-semibold text-gray-900">How do I create an account?</h3>
                                    <i class="fas fa-chevron-down text-gray-400 transform transition-transform"></i>
                                </div>
                            </button>
                            <div class="faq-answer px-6 pb-4 hidden">
                                <p class="text-gray-700 mt-2">Click "Sign Up" in the navigation menu and fill out the registration form with your details. You'll receive a confirmation email to verify your account. Creating an account allows you to track bookings and save preferences.</p>
                            </div>
                        </div>

                        <div class="faq-item border border-gray-200 rounded-lg">
                            <button class="faq-question w-full text-left px-6 py-4 focus:outline-none focus:ring-2 focus:ring-orange-500 rounded-lg" onclick="toggleFAQ(this)">
                                <div class="flex items-center justify-between">
                                    <h3 class="text-lg font-semibold text-gray-900">How do I reset my password?</h3>
                                    <i class="fas fa-chevron-down text-gray-400 transform transition-transform"></i>
                                </div>
                            </button>
                            <div class="faq-answer px-6 pb-4 hidden">
                                <p class="text-gray-700 mt-2">Click "Forgot Password" on the login page and enter your email address. You'll receive a reset link via email. Follow the instructions to create a new password.</p>
                            </div>
                        </div>

                        <div class="faq-item border border-gray-200 rounded-lg">
                            <button class="faq-question w-full text-left px-6 py-4 focus:outline-none focus:ring-2 focus:ring-orange-500 rounded-lg" onclick="toggleFAQ(this)">
                                <div class="flex items-center justify-between">
                                    <h3 class="text-lg font-semibold text-gray-900">How do I contact customer support?</h3>
                                    <i class="fas fa-chevron-down text-gray-400 transform transition-transform"></i>
                                </div>
                            </button>
                            <div class="faq-answer px-6 pb-4 hidden">
                                <p class="text-gray-700 mt-2">You can reach us via email at support@resortbooking.com, phone at +63 123 456 7890, or through the contact form on our website. Our support team is available 24/7 for urgent matters.</p>
                            </div>
                        </div>
                    </div>
                </div>
            </div>

            <!-- Contact Support -->
            <div class="mt-12 bg-orange-50 border border-orange-200 rounded-lg p-6">
                <h3 class="text-lg font-semibold text-orange-900 mb-2">Still need help?</h3>
                <p class="text-orange-800 mb-4">Can't find the answer you're looking for? Our support team is here to help.</p>
                <div class="flex flex-col sm:flex-row gap-4">
                    <a href="contact.php" class="bg-orange-600 hover:bg-orange-700 text-white px-6 py-2 rounded-lg text-center transition-colors">
                        Contact Support
                    </a>
                    <a href="mailto:support@resortbooking.com" class="bg-white border border-orange-600 text-orange-600 hover:bg-orange-50 px-6 py-2 rounded-lg text-center transition-colors">
                        Email Us
                    </a>
                </div>
            </div>
        </div>
    </div>
</div>

<script>
function toggleFAQ(button) {
    const faqItem = button.closest('.faq-item');
    const answer = faqItem.querySelector('.faq-answer');
    const icon = button.querySelector('i');

    // Toggle answer visibility
    answer.classList.toggle('hidden');

    // Rotate icon
    icon.classList.toggle('rotate-180');

    // Close other FAQs in the same category
    const category = faqItem.closest('.faq-category');
    const otherItems = category.querySelectorAll('.faq-item');
    otherItems.forEach(item => {
        if (item !== faqItem) {
            const otherAnswer = item.querySelector('.faq-answer');
            const otherIcon = item.querySelector('.faq-question i');
            otherAnswer.classList.add('hidden');
            otherIcon.classList.remove('rotate-180');
        }
    });
}

// Search functionality
document.getElementById('faqSearch').addEventListener('input', function(e) {
    const searchTerm = e.target.value.toLowerCase();
    const faqItems = document.querySelectorAll('.faq-item');

    faqItems.forEach(item => {
        const question = item.querySelector('.faq-question h3').textContent.toLowerCase();
        const answer = item.querySelector('.faq-answer').textContent.toLowerCase();

        if (question.includes(searchTerm) || answer.includes(searchTerm)) {
            item.style.display = 'block';
        } else {
            item.style.display = 'none';
        }
    });
});
</script>

<?php require_once 'includes/footer.php'; ?>



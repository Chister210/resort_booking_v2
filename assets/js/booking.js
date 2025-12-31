// Booking Page JavaScript

document.addEventListener('DOMContentLoaded', function() {
    // Load URL parameters
    loadBookingDetails();
    
    // Handle room selection
    handleRoomSelection();
    
    // Handle form submission
    handleBookingSubmission();
    
    // Update summary on input changes
    handleInputChanges();
});

/**
 * Load Booking Details from URL
 */
function loadBookingDetails() {
    const urlParams = new URLSearchParams(window.location.search);
    
    // Load dates
    const checkIn = urlParams.get('check_in') || '2025-12-15';
    const checkOut = urlParams.get('check_out') || '2025-12-18';
    const guests = urlParams.get('guests') || '2';
    
    // Update summary
    document.getElementById('summary_checkin').textContent = checkIn;
    document.getElementById('summary_checkout').textContent = checkOut;
    document.getElementById('summary_guests').textContent = guests;
    
    // Calculate nights
    const nights = calculateNights(checkIn, checkOut);
    document.getElementById('summary_nights').textContent = nights;
    document.getElementById('num_nights').textContent = nights;
    
    // Set guest dropdown
    document.getElementById('num_guests').value = guests;
}

/**
 * Calculate Number of Nights
 */
function calculateNights(checkIn, checkOut) {
    const start = new Date(checkIn);
    const end = new Date(checkOut);
    const diffTime = Math.abs(end - start);
    const diffDays = Math.ceil(diffTime / (1000 * 60 * 60 * 24));
    return diffDays;
}

/**
 * Handle Room Selection
 */
function handleRoomSelection() {
    const roomOptions = document.querySelectorAll('input[name="room"]');
    const roomPrices = {
        '1': 4500,
        '2': 6500,
        '3': 8500
    };
    
    roomOptions.forEach(option => {
        option.addEventListener('change', function() {
            const roomId = this.value;
            const price = roomPrices[roomId];
            const nights = parseInt(document.getElementById('num_nights').textContent);
            const total = price * nights;
            
            // Update summary
            document.getElementById('room_rate').textContent = `$${price.toLocaleString()}`;
            document.getElementById('total_amount').textContent = `$${total.toLocaleString()}`;
            
            // Add visual feedback
            const summary = document.querySelector('.sticky');
            summary.style.animation = 'none';
            setTimeout(() => {
                summary.style.animation = 'slideIn 0.5s ease';
            }, 10);
        });
    });
    
    // Auto-select first room
    if (roomOptions.length > 0) {
        roomOptions[0].checked = true;
        roomOptions[0].dispatchEvent(new Event('change'));
    }
}

/**
 * Handle Input Changes
 */
function handleInputChanges() {
    const guestInput = document.getElementById('num_guests');
    
    guestInput.addEventListener('change', function() {
        document.getElementById('summary_guests').textContent = this.value;
    });
}

/**
 * Handle Booking Form Submission
 */
function handleBookingSubmission() {
    const form = document.getElementById('bookingForm');
    
    form.addEventListener('submit', function(e) {
        e.preventDefault();
        
        // Get form data
        const guestName = document.getElementById('guest_name').value;
        const guestEmail = document.getElementById('guest_email').value;
        const guestPhone = document.getElementById('guest_phone').value;
        const numGuests = document.getElementById('num_guests').value;
        const specialRequests = document.getElementById('special_requests').value;
        
        // Get selected room
        const selectedRoom = document.querySelector('input[name="room"]:checked');
        if (!selectedRoom) {
            alert('Please select a room');
            return;
        }
        
        const roomName = selectedRoom.nextElementSibling.nextElementSibling.querySelector('h3').textContent;
        
        // Validate
        if (!validateForm(guestName, guestEmail, guestPhone)) {
            return;
        }
        
        // Get booking summary
        const checkIn = document.getElementById('summary_checkin').textContent;
        const checkOut = document.getElementById('summary_checkout').textContent;
        const nights = document.getElementById('summary_nights').textContent;
        const total = document.getElementById('total_amount').textContent;
        
        // Show confirmation
        const confirmMessage = `
Booking Confirmation
====================

Guest: ${guestName}
Email: ${guestEmail}
Phone: ${guestPhone}
Guests: ${numGuests}

Room: ${roomName}
Check-in: ${checkIn}
Check-out: ${checkOut}
Nights: ${nights}

Total Amount: ${total}

Special Requests:
${specialRequests || 'None'}

Proceed to payment?
        `;
        
        if (confirm(confirmMessage)) {
            // Show success message
            showSuccessMessage(guestName, total);
        }
    });
}

/**
 * Validate Form
 */
function validateForm(name, email, phone) {
    // Name validation
    if (name.length < 3) {
        alert('Please enter a valid full name');
        return false;
    }
    
    // Email validation
    const emailPattern = /^[^\s@]+@[^\s@]+\.[^\s@]+$/;
    if (!emailPattern.test(email)) {
        alert('Please enter a valid email address');
        return false;
    }
    
    // Phone validation
    const phonePattern = /^[\d\s\+\-\(\)]+$/;
    if (!phonePattern.test(phone)) {
        alert('Please enter a valid phone number');
        return false;
    }
    
    return true;
}

/**
 * Show Success Message
 */
function showSuccessMessage(guestName, total) {
    // Create success overlay
    const overlay = document.createElement('div');
    overlay.className = 'fixed inset-0 bg-black bg-opacity-50 flex items-center justify-center z-50';
    overlay.style.animation = 'fadeIn 0.3s ease';
    
    overlay.innerHTML = `
        <div class="bg-white rounded-lg p-8 max-w-md mx-4 text-center" style="animation: slideUp 0.5s ease">
            <div class="text-green-500 text-6xl mb-4">
                <i class="fas fa-check-circle"></i>
            </div>
            <h2 class="text-2xl font-bold text-gray-900 mb-4">Booking Confirmed!</h2>
            <p class="text-gray-600 mb-6">
                Thank you, ${guestName}! Your booking has been confirmed.
                <br><br>
                Total Amount: <strong class="text-orange-600">${total}</strong>
                <br><br>
                A confirmation email has been sent to your email address.
            </p>
            <button onclick="window.location.href='index.html'" 
                    class="bg-orange-600 text-white px-6 py-3 rounded-md hover:bg-orange-700 transition-colors">
                Return to Home
            </button>
        </div>
    `;
    
    document.body.appendChild(overlay);
}

// Add animations
const style = document.createElement('style');
style.textContent = `
    @keyframes fadeIn {
        from { opacity: 0; }
        to { opacity: 1; }
    }
    
    @keyframes slideUp {
        from {
            opacity: 0;
            transform: translateY(30px);
        }
        to {
            opacity: 1;
            transform: translateY(0);
        }
    }
`;
document.head.appendChild(style);

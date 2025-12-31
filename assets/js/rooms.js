// Rooms Page JavaScript

document.addEventListener('DOMContentLoaded', function() {
    // Initialize date inputs
    setMinimumDates();
    
    // Handle filter form
    handleFilterForm();
    
    // Handle clear filters
    handleClearFilters();
    
    // Handle book now buttons
    handleBookButtons();
    
    // Load URL parameters
    loadUrlParameters();
});

/**
 * Set Minimum Dates
 */
function setMinimumDates() {
    const today = new Date().toISOString().split('T')[0];
    const checkIn = document.getElementById('check_in');
    const checkOut = document.getElementById('check_out');
    
    if (checkIn) checkIn.setAttribute('min', today);
    if (checkOut) checkOut.setAttribute('min', today);
    
    // Update checkout min when checkin changes
    if (checkIn) {
        checkIn.addEventListener('change', function() {
            const checkInDate = new Date(this.value);
            checkInDate.setDate(checkInDate.getDate() + 1);
            const minCheckOut = checkInDate.toISOString().split('T')[0];
            checkOut.setAttribute('min', minCheckOut);
        });
    }
}

/**
 * Handle Filter Form Submission
 */
function handleFilterForm() {
    const form = document.getElementById('filterForm');
    
    if (form) {
        form.addEventListener('submit', function(e) {
            e.preventDefault();
            
            const checkIn = document.getElementById('check_in').value;
            const checkOut = document.getElementById('check_out').value;
            const guests = document.getElementById('guests').value;
            const roomType = document.getElementById('room_type').value;
            const maxPrice = document.getElementById('max_price').value;
            
            // Validate dates
            if (checkIn && checkOut && new Date(checkIn) >= new Date(checkOut)) {
                alert('Check-out date must be after check-in date!');
                return;
            }
            
            // Filter rooms
            filterRooms({
                checkIn,
                checkOut,
                guests: parseInt(guests),
                roomType,
                maxPrice: parseFloat(maxPrice) || 0
            });
        });
    }
}

/**
 * Filter Rooms Based on Criteria
 */
function filterRooms(filters) {
    const roomCards = document.querySelectorAll('.room-card');
    let visibleCount = 0;
    
    roomCards.forEach(card => {
        let visible = true;
        
        // Get room data
        const capacity = parseInt(card.querySelector('.fa-users').parentElement.textContent.match(/\d+/)[0]);
        const priceText = card.querySelector('.text-2xl').textContent.replace(/[^0-9]/g, '');
        const price = parseFloat(priceText);
        const type = card.querySelector('.text-xl').textContent.toLowerCase();
        
        // Apply filters
        if (filters.guests && capacity < filters.guests) {
            visible = false;
        }
        
        if (filters.maxPrice > 0 && price > filters.maxPrice) {
            visible = false;
        }
        
        if (filters.roomType && !type.includes(filters.roomType.toLowerCase())) {
            visible = false;
        }
        
        // Show/hide room
        if (visible) {
            card.style.display = 'block';
            card.style.animation = 'fadeIn 0.5s ease';
            visibleCount++;
        } else {
            card.style.display = 'none';
        }
    });
    
    // Update count
    document.getElementById('roomCount').textContent = visibleCount;
    
    // Show message if no rooms found
    if (visibleCount === 0) {
        showNoRoomsMessage();
    }
}

/**
 * Show No Rooms Message
 */
function showNoRoomsMessage() {
    const grid = document.getElementById('roomsGrid');
    const existing = document.getElementById('noRoomsMessage');
    
    if (existing) return;
    
    const message = document.createElement('div');
    message.id = 'noRoomsMessage';
    message.className = 'col-span-full text-center py-12';
    message.innerHTML = `
        <i class="fas fa-search text-gray-300 text-6xl mb-4"></i>
        <h3 class="text-xl font-semibold text-gray-900 mb-2">No rooms found</h3>
        <p class="text-gray-600 mb-6">Try adjusting your search criteria</p>
        <button onclick="document.getElementById('clearFilters').click()" class="bg-orange-600 text-white px-6 py-3 rounded-md hover:bg-orange-700">
            <i class="fas fa-refresh mr-2"></i>Clear Filters
        </button>
    `;
    
    grid.appendChild(message);
}

/**
 * Handle Clear Filters
 */
function handleClearFilters() {
    const clearBtn = document.getElementById('clearFilters');
    
    if (clearBtn) {
        clearBtn.addEventListener('click', function() {
            // Reset form
            document.getElementById('filterForm').reset();
            
            // Show all rooms
            document.querySelectorAll('.room-card').forEach(card => {
                card.style.display = 'block';
            });
            
            // Remove no rooms message
            const message = document.getElementById('noRoomsMessage');
            if (message) message.remove();
            
            // Update count
            const roomCount = document.querySelectorAll('.room-card').length;
            document.getElementById('roomCount').textContent = roomCount;
        });
    }
}

/**
 * Handle Book Now Buttons
 */
function handleBookButtons() {
    document.querySelectorAll('.book-btn').forEach(button => {
        button.addEventListener('click', function() {
            const card = this.closest('.room-card');
            const roomName = card.querySelector('.text-xl').textContent;
            const price = card.querySelector('.text-2xl').textContent;
            const checkIn = document.getElementById('check_in').value;
            const checkOut = document.getElementById('check_out').value;
            const guests = document.getElementById('guests').value;
            
            if (!checkIn || !checkOut) {
                alert('Please select check-in and check-out dates first');
                return;
            }
            
            // Calculate nights
            const nights = Math.ceil((new Date(checkOut) - new Date(checkIn)) / (1000 * 60 * 60 * 24));
            const totalPrice = parseFloat(price.replace(/[^0-9]/g, '')) * nights;
            
            // Show booking confirmation
            const message = `
Booking Details:
-----------------
Room: ${roomName}
Check-in: ${checkIn}
Check-out: ${checkOut}
Guests: ${guests}
Nights: ${nights}
Total: $${totalPrice.toLocaleString()}

Proceed to booking page?
            `;
            
            if (confirm(message)) {
                // Redirect to booking page
                window.location.href = `booking.html?room=${encodeURIComponent(roomName)}&check_in=${checkIn}&check_out=${checkOut}&guests=${guests}`;
            }
        });
    });
}

/**
 * Load URL Parameters
 */
function loadUrlParameters() {
    const urlParams = new URLSearchParams(window.location.search);
    
    if (urlParams.has('check_in')) {
        document.getElementById('check_in').value = urlParams.get('check_in');
    }
    
    if (urlParams.has('check_out')) {
        document.getElementById('check_out').value = urlParams.get('check_out');
    }
    
    if (urlParams.has('guests')) {
        document.getElementById('guests').value = urlParams.get('guests');
    }
    
    if (urlParams.has('room_type')) {
        document.getElementById('room_type').value = urlParams.get('room_type');
    }
    
    if (urlParams.has('max_price')) {
        document.getElementById('max_price').value = urlParams.get('max_price');
    }
}

// Add fade in animation CSS
const style = document.createElement('style');
style.textContent = `
    @keyframes fadeIn {
        from {
            opacity: 0;
            transform: scale(0.95);
        }
        to {
            opacity: 1;
            transform: scale(1);
        }
    }
`;
document.head.appendChild(style);

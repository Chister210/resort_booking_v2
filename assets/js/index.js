// Index Page JavaScript

document.addEventListener('DOMContentLoaded', function() {
    // Hero Background Slider
    initHeroSlider();
    
    // Set minimum dates for date inputs
    setMinimumDates();
    
    // Form submission
    handleSearchForm();
});

/**
 * Hero Background Slider
 */
function initHeroSlider() {
    const slides = document.querySelectorAll('.hero-slider .slide');
    let currentSlide = 0;
    
    function nextSlide() {
        slides[currentSlide].classList.remove('active');
        currentSlide = (currentSlide + 1) % slides.length;
        slides[currentSlide].classList.add('active');
    }
    
    // Change slide every 5 seconds
    setInterval(nextSlide, 5000);
}

/**
 * Set Minimum Dates for Date Inputs
 */
function setMinimumDates() {
    const dateInputs = document.querySelectorAll('input[type="date"]');
    const today = new Date().toISOString().split('T')[0];
    
    dateInputs.forEach(input => {
        input.setAttribute('min', today);
    });
}

/**
 * Handle Search Form
 */
function handleSearchForm() {
    const form = document.querySelector('form');
    
    if (form) {
        form.addEventListener('submit', function(e) {
            e.preventDefault();
            
            const checkIn = this.querySelector('input[type="date"]').value;
            const checkOut = this.querySelectorAll('input[type="date"]')[1].value;
            const guests = this.querySelector('select').value;
            
            if (!checkIn || !checkOut) {
                alert('Please select check-in and check-out dates');
                return;
            }
            
            if (new Date(checkIn) >= new Date(checkOut)) {
                alert('Check-out date must be after check-in date');
                return;
            }
            
            // Redirect to rooms page with parameters
            window.location.href = `rooms.html?check_in=${checkIn}&check_out=${checkOut}&guests=${guests}`;
        });
    }
}

/**
 * Book Now Button Handlers
 */
document.querySelectorAll('.bg-orange-600').forEach(button => {
    button.addEventListener('click', function() {
        const roomCard = this.closest('.bg-white');
        const roomName = roomCard.querySelector('h3').textContent;
        const price = roomCard.querySelector('.text-2xl').textContent;
        
        console.log(`Booking: ${roomName} at ${price}`);
        
        // Simulate booking action
        alert(`You clicked Book Now for ${roomName}`);
    });
});

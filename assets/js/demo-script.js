/**
 * Resort Booking System - Demo JavaScript
 * Pure JavaScript Demonstration (No jQuery)
 */

// Wait for DOM to be fully loaded
document.addEventListener('DOMContentLoaded', function() {
    console.log('Demo page loaded successfully!');
    
    // Smooth scrolling for navigation links
    initSmoothScroll();
    
    // Form validation
    initFormValidation();
    
    // Dynamic date restrictions
    initDatePicker();
    
    // Scroll animations
    initScrollAnimations();
    
    // Interactive features
    initInteractiveFeatures();
});

/**
 * Smooth Scrolling for Navigation Links
 */
function initSmoothScroll() {
    const navLinks = document.querySelectorAll('.nav-menu a[href^="#"]');
    
    navLinks.forEach(link => {
        link.addEventListener('click', function(e) {
            e.preventDefault();
            
            const targetId = this.getAttribute('href');
            const targetElement = document.querySelector(targetId);
            
            if (targetElement) {
                targetElement.scrollIntoView({
                    behavior: 'smooth',
                    block: 'start'
                });
                
                // Update active state
                navLinks.forEach(link => link.classList.remove('active'));
                this.classList.add('active');
            }
        });
    });
}

/**
 * Form Validation
 */
function initFormValidation() {
    const searchForm = document.querySelector('.search-form');
    const contactForm = document.querySelector('.contact-form form');
    
    // Search form validation
    if (searchForm) {
        searchForm.addEventListener('submit', function(e) {
            e.preventDefault();
            
            const checkIn = document.getElementById('check-in').value;
            const checkOut = document.getElementById('check-out').value;
            const guests = document.getElementById('guests').value;
            
            // Validate dates
            if (new Date(checkIn) >= new Date(checkOut)) {
                alert('Check-out date must be after check-in date!');
                return false;
            }
            
            // Show success message
            showNotification('Searching for available rooms...', 'info');
            
            // Simulate search
            setTimeout(() => {
                showNotification(`Found 12 rooms available for ${guests} guest(s)`, 'success');
            }, 1500);
            
            return false;
        });
    }
    
    // Contact form validation
    if (contactForm) {
        contactForm.addEventListener('submit', function(e) {
            e.preventDefault();
            
            const name = document.getElementById('name').value.trim();
            const email = document.getElementById('email').value.trim();
            const message = document.getElementById('message').value.trim();
            
            // Basic validation
            if (name.length < 3) {
                alert('Please enter a valid name (at least 3 characters)');
                return false;
            }
            
            if (!isValidEmail(email)) {
                alert('Please enter a valid email address');
                return false;
            }
            
            if (message.length < 10) {
                alert('Please enter a message (at least 10 characters)');
                return false;
            }
            
            // Show success message
            showNotification('Message sent successfully! We will contact you soon.', 'success');
            
            // Reset form
            this.reset();
            
            return false;
        });
    }
}

/**
 * Email Validation Helper
 */
function isValidEmail(email) {
    const emailPattern = /^[^\s@]+@[^\s@]+\.[^\s@]+$/;
    return emailPattern.test(email);
}

/**
 * Date Picker Initialization
 */
function initDatePicker() {
    const checkInInput = document.getElementById('check-in');
    const checkOutInput = document.getElementById('check-out');
    
    if (checkInInput && checkOutInput) {
        // Set minimum date to today
        const today = new Date().toISOString().split('T')[0];
        checkInInput.setAttribute('min', today);
        checkOutInput.setAttribute('min', today);
        
        // Update check-out minimum when check-in changes
        checkInInput.addEventListener('change', function() {
            const checkInDate = new Date(this.value);
            checkInDate.setDate(checkInDate.getDate() + 1);
            const minCheckOut = checkInDate.toISOString().split('T')[0];
            checkOutInput.setAttribute('min', minCheckOut);
        });
    }
}

/**
 * Scroll Animations
 */
function initScrollAnimations() {
    const observerOptions = {
        threshold: 0.1,
        rootMargin: '0px 0px -100px 0px'
    };
    
    const observer = new IntersectionObserver(function(entries) {
        entries.forEach(entry => {
            if (entry.isIntersecting) {
                entry.target.style.opacity = '1';
                entry.target.style.transform = 'translateY(0)';
            }
        });
    }, observerOptions);
    
    // Observe elements
    const animatedElements = document.querySelectorAll(
        '.resort-card, .room-card, .feature-item'
    );
    
    animatedElements.forEach(element => {
        element.style.opacity = '0';
        element.style.transform = 'translateY(30px)';
        element.style.transition = 'opacity 0.6s ease, transform 0.6s ease';
        observer.observe(element);
    });
}

/**
 * Interactive Features
 */
function initInteractiveFeatures() {
    // Resort card click handler
    const resortCards = document.querySelectorAll('.resort-card');
    resortCards.forEach(card => {
        card.addEventListener('click', function(e) {
            if (!e.target.classList.contains('btn-view')) {
                const resortName = this.querySelector('h3').textContent;
                console.log(`Clicked on: ${resortName}`);
            }
        });
    });
    
    // Room card hover effect
    const roomCards = document.querySelectorAll('.room-card');
    roomCards.forEach(card => {
        card.addEventListener('mouseenter', function() {
            this.style.transform = 'scale(1.05) translateY(-10px)';
        });
        
        card.addEventListener('mouseleave', function() {
            this.style.transform = 'scale(1) translateY(0)';
        });
    });
    
    // Navbar background on scroll
    const navbar = document.querySelector('.navbar');
    window.addEventListener('scroll', function() {
        if (window.scrollY > 100) {
            navbar.style.backgroundColor = 'rgba(255, 107, 53, 0.95)';
        } else {
            navbar.style.backgroundColor = '';
        }
    });
}

/**
 * Show Notification
 */
function showNotification(message, type = 'info') {
    // Create notification element
    const notification = document.createElement('div');
    notification.className = `notification notification-${type}`;
    notification.textContent = message;
    
    // Style notification
    Object.assign(notification.style, {
        position: 'fixed',
        top: '20px',
        right: '20px',
        padding: '1rem 2rem',
        backgroundColor: type === 'success' ? '#27ae60' : '#3498db',
        color: 'white',
        borderRadius: '8px',
        boxShadow: '0 4px 12px rgba(0,0,0,0.2)',
        zIndex: '9999',
        animation: 'slideInRight 0.5s ease',
        fontWeight: '600'
    });
    
    // Add to page
    document.body.appendChild(notification);
    
    // Remove after 3 seconds
    setTimeout(() => {
        notification.style.animation = 'slideOutRight 0.5s ease';
        setTimeout(() => {
            document.body.removeChild(notification);
        }, 500);
    }, 3000);
}

/**
 * Add CSS animations
 */
const style = document.createElement('style');
style.textContent = `
    @keyframes slideInRight {
        from {
            transform: translateX(400px);
            opacity: 0;
        }
        to {
            transform: translateX(0);
            opacity: 1;
        }
    }
    
    @keyframes slideOutRight {
        from {
            transform: translateX(0);
            opacity: 1;
        }
        to {
            transform: translateX(400px);
            opacity: 0;
        }
    }
`;
document.head.appendChild(style);

/**
 * Console message for instructor
 */
console.log('%c Resort Booking System Demo', 'color: #ff6b35; font-size: 20px; font-weight: bold;');
console.log('%c This page demonstrates:', 'color: #3498db; font-size: 14px;');
console.log('✓ Pure HTML5 semantic structure');
console.log('✓ CSS3 with animations, gradients, and transitions');
console.log('✓ Vanilla JavaScript (no frameworks)');
console.log('✓ Responsive design with CSS Grid and Flexbox');
console.log('✓ Form validation and user interactions');
console.log('✓ Smooth scrolling and scroll animations');
console.log('✓ Modern ES6+ JavaScript features');

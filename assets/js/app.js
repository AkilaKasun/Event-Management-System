/**
 * Main JavaScript Application
 * Handles client-side validation, interactivity, and AJAX requests
 */

// Slider functionality
let currentSlideIndex = 0;
let slideInterval;

// DOM Ready
document.addEventListener('DOMContentLoaded', function() {
    initializeApp();
    initializeSlider();
});

/**
 * Initialize hero slider
 */
function initializeSlider() {
    // Auto-play slider
    slideInterval = setInterval(() => {
        moveSlide(1);
    }, 5000); // Change slide every 5 seconds

    // Pause on hover
    const sliderContainer = document.querySelector('.slider-container');
    if (sliderContainer) {
        sliderContainer.addEventListener('mouseenter', () => {
            clearInterval(slideInterval);
        });

        sliderContainer.addEventListener('mouseleave', () => {
            slideInterval = setInterval(() => {
                moveSlide(1);
            }, 5000);
        });
    }

    // Keyboard navigation
    document.addEventListener('keydown', (e) => {
        if (e.key === 'ArrowLeft') {
            moveSlide(-1);
        } else if (e.key === 'ArrowRight') {
            moveSlide(1);
        }
    });
}

/**
 * Move to next/previous slide
 */
function moveSlide(direction) {
    const slides = document.querySelectorAll('.slide');
    const dots = document.querySelectorAll('.dot');
    
    if (slides.length === 0) return;

    // Remove active class from current slide and dot
    slides[currentSlideIndex].classList.remove('active');
    dots[currentSlideIndex].classList.remove('active');

    // Calculate new index
    currentSlideIndex += direction;

    // Wrap around
    if (currentSlideIndex >= slides.length) {
        currentSlideIndex = 0;
    } else if (currentSlideIndex < 0) {
        currentSlideIndex = slides.length - 1;
    }

    // Add active class to new slide and dot
    slides[currentSlideIndex].classList.add('active');
    dots[currentSlideIndex].classList.add('active');
}

/**
 * Jump to specific slide
 */
function currentSlide(index) {
    const slides = document.querySelectorAll('.slide');
    const dots = document.querySelectorAll('.dot');
    
    if (slides.length === 0) return;

    // Remove active class from current
    slides[currentSlideIndex].classList.remove('active');
    dots[currentSlideIndex].classList.remove('active');

    // Set new index (convert from 1-based to 0-based)
    currentSlideIndex = index - 1;

    // Add active class to new
    slides[currentSlideIndex].classList.add('active');
    dots[currentSlideIndex].classList.add('active');

    // Reset auto-play timer
    clearInterval(slideInterval);
    slideInterval = setInterval(() => {
        moveSlide(1);
    }, 5000);
}

/**
 * Initialize application
 */
function initializeApp() {
    initializeNavbar();
    initializeForms();
    initializeModals();
    autoCloseAlerts();
}

/**
 * Mobile navbar toggle
 */
function initializeNavbar() {
    const navbarToggle = document.querySelector('.navbar-toggle');
    const navbarMenu = document.querySelector('.navbar-menu');

    if (navbarToggle && navbarMenu) {
        navbarToggle.addEventListener('click', function() {
            navbarMenu.classList.toggle('active');
        });

        // Close menu when clicking outside
        document.addEventListener('click', function(event) {
            if (!event.target.closest('.navbar-container')) {
                navbarMenu.classList.remove('active');
            }
        });
    }
}

/**
 * Initialize form validation
 */
function initializeForms() {
    // Registration form validation
    const registrationForm = document.querySelector('#registrationForm');
    if (registrationForm) {
        registrationForm.addEventListener('submit', validateRegistrationForm);
    }

    // Login form validation
    const loginForm = document.querySelector('#loginForm');
    if (loginForm) {
        loginForm.addEventListener('submit', validateLoginForm);
    }

    // Event form validation
    const eventForm = document.querySelector('#eventForm');
    if (eventForm) {
        eventForm.addEventListener('submit', validateEventForm);
    }

    // Event registration form
    const eventRegForm = document.querySelector('#eventRegistrationForm');
    if (eventRegForm) {
        eventRegForm.addEventListener('submit', validateEventRegistrationForm);
    }
}

/**
 * Validate registration form
 */
function validateRegistrationForm(e) {
    e.preventDefault();
    
    const name = document.getElementById('name');
    const email = document.getElementById('email');
    const studentId = document.getElementById('student_id');
    const contactNumber = document.getElementById('contact_number');
    const password = document.getElementById('password');
    const confirmPassword = document.getElementById('confirm_password');
    
    let isValid = true;

    // Validate name
    if (!validateRequired(name, 'Name is required')) {
        isValid = false;
    } else if (!validateMinLength(name, 3, 'Name must be at least 3 characters')) {
        isValid = false;
    }

    // Validate email
    if (!validateRequired(email, 'Email is required')) {
        isValid = false;
    } else if (!validateEmail(email, 'Please enter a valid email address')) {
        isValid = false;
    }

    // Validate student ID
    if (!validateRequired(studentId, 'Student ID is required')) {
        isValid = false;
    }

    // Validate contact number
    if (!validateRequired(contactNumber, 'Contact number is required')) {
        isValid = false;
    } else if (!validatePhone(contactNumber, 'Please enter a valid phone number')) {
        isValid = false;
    }

    // Validate password
    if (!validateRequired(password, 'Password is required')) {
        isValid = false;
    } else if (!validateMinLength(password, 6, 'Password must be at least 6 characters')) {
        isValid = false;
    }

    // Validate confirm password
    if (!validateRequired(confirmPassword, 'Please confirm your password')) {
        isValid = false;
    } else if (password.value !== confirmPassword.value) {
        showError(confirmPassword, 'Passwords do not match');
        isValid = false;
    }

    if (isValid) {
        e.target.submit();
    }
}

/**
 * Validate login form
 */
function validateLoginForm(e) {
    e.preventDefault();
    
    const email = document.getElementById('email');
    const password = document.getElementById('password');
    
    let isValid = true;

    if (!validateRequired(email, 'Email is required')) {
        isValid = false;
    } else if (!validateEmail(email, 'Please enter a valid email address')) {
        isValid = false;
    }

    if (!validateRequired(password, 'Password is required')) {
        isValid = false;
    }

    if (isValid) {
        e.target.submit();
    }
}

/**
 * Validate event form
 */
function validateEventForm(e) {
    e.preventDefault();
    
    const title = document.getElementById('title');
    const description = document.getElementById('description');
    const eventDate = document.getElementById('event_date');
    const eventTime = document.getElementById('event_time');
    const venue = document.getElementById('venue');
    const organizer = document.getElementById('organizer');
    
    let isValid = true;

    if (!validateRequired(title, 'Event title is required')) {
        isValid = false;
    }

    if (!validateRequired(description, 'Event description is required')) {
        isValid = false;
    }

    if (!validateRequired(eventDate, 'Event date is required')) {
        isValid = false;
    } else if (!validateFutureDate(eventDate, 'Event date must be in the future')) {
        isValid = false;
    }

    if (!validateRequired(eventTime, 'Event time is required')) {
        isValid = false;
    }

    if (!validateRequired(venue, 'Venue is required')) {
        isValid = false;
    }

    if (!validateRequired(organizer, 'Organizer name is required')) {
        isValid = false;
    }

    if (isValid) {
        e.target.submit();
    }
}

/**
 * Validate event registration form
 */
function validateEventRegistrationForm(e) {
    e.preventDefault();
    
    const eventId = document.getElementById('event_id');
    
    if (eventId && eventId.value) {
        e.target.submit();
    } else {
        alert('Invalid event selection');
    }
}

/**
 * Validation helper functions
 */
function validateRequired(field, message) {
    if (field.value.trim() === '') {
        showError(field, message);
        return false;
    }
    clearError(field);
    return true;
}

function validateEmail(field, message) {
    const emailRegex = /^[^\s@]+@[^\s@]+\.[^\s@]+$/;
    if (!emailRegex.test(field.value.trim())) {
        showError(field, message);
        return false;
    }
    clearError(field);
    return true;
}

function validatePhone(field, message) {
    const phoneRegex = /^[\d\s\-\+\(\)]{10,}$/;
    if (!phoneRegex.test(field.value.trim())) {
        showError(field, message);
        return false;
    }
    clearError(field);
    return true;
}

function validateMinLength(field, length, message) {
    if (field.value.trim().length < length) {
        showError(field, message);
        return false;
    }
    clearError(field);
    return true;
}

function validateFutureDate(field, message) {
    const selectedDate = new Date(field.value);
    const today = new Date();
    today.setHours(0, 0, 0, 0);
    
    if (selectedDate < today) {
        showError(field, message);
        return false;
    }
    clearError(field);
    return true;
}

function showError(field, message) {
    clearError(field);
    
    field.classList.add('error');
    const errorDiv = document.createElement('div');
    errorDiv.className = 'form-error';
    errorDiv.textContent = message;
    field.parentElement.appendChild(errorDiv);
}

function clearError(field) {
    field.classList.remove('error');
    const errorDiv = field.parentElement.querySelector('.form-error');
    if (errorDiv) {
        errorDiv.remove();
    }
}

/**
 * Modal functionality
 */
function initializeModals() {
    const modals = document.querySelectorAll('.modal');
    
    modals.forEach(modal => {
        const closeBtn = modal.querySelector('.modal-close');
        
        if (closeBtn) {
            closeBtn.addEventListener('click', () => {
                modal.classList.remove('active');
            });
        }

        // Close when clicking outside
        modal.addEventListener('click', (e) => {
            if (e.target === modal) {
                modal.classList.remove('active');
            }
        });
    });
}

function openModal(modalId) {
    const modal = document.getElementById(modalId);
    if (modal) {
        modal.classList.add('active');
    }
}

function closeModal(modalId) {
    const modal = document.getElementById(modalId);
    if (modal) {
        modal.classList.remove('active');
    }
}

/**
 * Auto-close alert messages
 */
function autoCloseAlerts() {
    const alerts = document.querySelectorAll('.alert');
    alerts.forEach(alert => {
        setTimeout(() => {
            alert.style.opacity = '0';
            setTimeout(() => {
                alert.remove();
            }, 300);
        }, 5000);
    });
}

/**
 * AJAX helper function
 */
function ajaxRequest(url, method, data, callback) {
    const xhr = new XMLHttpRequest();
    
    xhr.onreadystatechange = function() {
        if (xhr.readyState === 4) {
            if (xhr.status === 200) {
                try {
                    const response = JSON.parse(xhr.responseText);
                    callback(null, response);
                } catch (e) {
                    callback(e, null);
                }
            } else {
                callback(new Error('Request failed'), null);
            }
        }
    };

    xhr.open(method, url, true);
    xhr.setRequestHeader('Content-Type', 'application/json');
    xhr.send(JSON.stringify(data));
}

/**
 * Search and filter events
 */
function searchEvents(query) {
    const searchInput = query.toLowerCase();
    const eventCards = document.querySelectorAll('.event-card');

    eventCards.forEach(card => {
        const title = card.querySelector('.card-title').textContent.toLowerCase();
        const description = card.querySelector('.card-text').textContent.toLowerCase();
        const category = card.dataset.category ? card.dataset.category.toLowerCase() : '';

        if (title.includes(searchInput) || description.includes(searchInput) || category.includes(searchInput)) {
            card.style.display = 'block';
        } else {
            card.style.display = 'none';
        }
    });
}

/**
 * Filter events by category
 */
function filterEventsByCategory(category) {
    const eventCards = document.querySelectorAll('.event-card');

    eventCards.forEach(card => {
        if (category === 'all' || card.dataset.category === category) {
            card.style.display = 'block';
        } else {
            card.style.display = 'none';
        }
    });
}

/**
 * Confirm delete action
 */
function confirmDelete(message) {
    return confirm(message || 'Are you sure you want to delete this item?');
}

/**
 * Show loading spinner
 */
function showLoading(elementId) {
    const element = document.getElementById(elementId);
    if (element) {
        element.innerHTML = '<div class="spinner"></div>';
    }
}

/**
 * Format date for display
 */
function formatDate(dateString) {
    const options = { year: 'numeric', month: 'long', day: 'numeric' };
    return new Date(dateString).toLocaleDateString('en-US', options);
}

/**
 * Format time for display
 */
function formatTime(timeString) {
    const options = { hour: 'numeric', minute: '2-digit', hour12: true };
    return new Date('2000-01-01 ' + timeString).toLocaleTimeString('en-US', options);
}

/**
 * AJAX Functions for Dynamic Content Loading
 */

/**
 * Search events with AJAX
 */
function searchEventsAjax() {
    const searchInput = document.getElementById('ajax-search');
    const categoryFilter = document.getElementById('ajax-category');
    const statusFilter = document.getElementById('ajax-status');
    const resultsContainer = document.getElementById('events-results');

    if (!searchInput || !resultsContainer) return;

    const search = searchInput.value;
    const category = categoryFilter ? categoryFilter.value : '';
    const status = statusFilter ? statusFilter.value : '';

    // Show loading
    resultsContainer.innerHTML = '<div class="spinner"></div>';

    // Build query string
    const params = new URLSearchParams();
    if (search) params.append('search', search);
    if (category) params.append('category', category);
    if (status) params.append('status', status);

    // Make AJAX request
    fetch(`/api/search-events.php?${params.toString()}`)
        .then(response => response.json())
        .then(data => {
            if (data.success) {
                displayEvents(data.events);
            } else {
                resultsContainer.innerHTML = `<div class="alert alert-error">${data.message}</div>`;
            }
        })
        .catch(error => {
            resultsContainer.innerHTML = '<div class="alert alert-error">An error occurred while searching.</div>';
            console.error('Search error:', error);
        });
}

/**
 * Display events in the results container
 */
function displayEvents(events) {
    const resultsContainer = document.getElementById('events-results');
    
    if (!events || events.length === 0) {
        resultsContainer.innerHTML = '<div class="alert alert-info">No events found matching your criteria.</div>';
        return;
    }

    let html = '<div class="grid grid-3">';
    
    events.forEach(event => {
        const spotsLeft = event.max_participants - event.registered_count;
        const isFullyBooked = spotsLeft <= 0;
        
        html += `
            <div class="card event-card" data-category="${escapeHtml(event.category)}">
                <div class="card-header">
                    <h3 class="card-title">${escapeHtml(event.title)}</h3>
                    <span class="badge badge-primary">${escapeHtml(event.category)}</span>
                </div>
                <div class="card-body">
                    <p class="card-text">${escapeHtml(event.description.substring(0, 120))}...</p>
                    <div style="margin-top: 1rem;">
                        <p style="margin-bottom: 0.5rem;">
                            <strong>📅 Date:</strong> ${formatDate(event.event_date)}
                        </p>
                        <p style="margin-bottom: 0.5rem;">
                            <strong>🕒 Time:</strong> ${formatTime(event.event_time)}
                        </p>
                        <p style="margin-bottom: 0.5rem;">
                            <strong>📍 Venue:</strong> ${escapeHtml(event.venue)}
                        </p>
                        <p style="margin-bottom: 0.5rem;">
                            <strong>📊 Available:</strong> 
                            <span class="badge ${isFullyBooked ? 'badge-danger' : 'badge-success'}">
                                ${isFullyBooked ? 'Fully Booked' : `${spotsLeft} / ${event.max_participants} spots`}
                            </span>
                        </p>
                    </div>
                </div>
                <div class="card-footer">
                    <a href="/events/details.php?id=${event.event_id}" class="btn btn-primary btn-sm btn-block">
                        View Details
                    </a>
                </div>
            </div>
        `;
    });
    
    html += '</div>';
    resultsContainer.innerHTML = html;
}

/**
 * Load event statistics with AJAX
 */
function loadEventStats(eventId) {
    fetch(`/api/event-stats.php?id=${eventId}`)
        .then(response => response.json())
        .then(data => {
            if (data.success) {
                updateStatsDisplay(data.stats);
            }
        })
        .catch(error => {
            console.error('Stats loading error:', error);
        });
}

/**
 * Update statistics display
 */
function updateStatsDisplay(stats) {
    const statsContainer = document.getElementById('stats-container');
    if (!statsContainer) return;

    statsContainer.innerHTML = `
        <div class="grid grid-3">
            <div class="card">
                <div class="card-body text-center">
                    <h2 style="color: var(--primary-color); font-size: 2.5rem; margin-bottom: 0.5rem;">
                        ${stats.total_registrations}
                    </h2>
                    <p style="color: var(--text-light); font-weight: 500;">Total Registrations</p>
                </div>
            </div>
            <div class="card">
                <div class="card-body text-center">
                    <h2 style="color: var(--secondary-color); font-size: 2.5rem; margin-bottom: 0.5rem;">
                        ${stats.spots_left}
                    </h2>
                    <p style="color: var(--text-light); font-weight: 500;">Spots Available</p>
                </div>
            </div>
            <div class="card">
                <div class="card-body text-center">
                    <h2 style="color: var(--warning-color); font-size: 2.5rem; margin-bottom: 0.5rem;">
                        ${stats.attendance_rate}%
                    </h2>
                    <p style="color: var(--text-light); font-weight: 500;">Attendance Rate</p>
                </div>
            </div>
        </div>
    `;
}

/**
 * Register for event via AJAX
 */
function registerEventAjax(eventId) {
    const formData = {
        event_id: eventId
    };

    fetch('/api/register-event.php', {
        method: 'POST',
        headers: {
            'Content-Type': 'application/json',
        },
        body: JSON.stringify(formData)
    })
    .then(response => response.json())
    .then(data => {
        if (data.success) {
            showNotification('Successfully registered for the event!', 'success');
            setTimeout(() => {
                window.location.reload();
            }, 1500);
        } else {
            showNotification(data.message, 'error');
        }
    })
    .catch(error => {
        showNotification('An error occurred. Please try again.', 'error');
        console.error('Registration error:', error);
    });
}

/**
 * Show notification message
 */
function showNotification(message, type) {
    const notification = document.createElement('div');
    notification.className = `alert alert-${type}`;
    notification.style.position = 'fixed';
    notification.style.top = '20px';
    notification.style.right = '20px';
    notification.style.zIndex = '9999';
    notification.style.minWidth = '300px';
    notification.textContent = message;

    document.body.appendChild(notification);

    setTimeout(() => {
        notification.style.opacity = '0';
        setTimeout(() => {
            notification.remove();
        }, 300);
    }, 3000);
}

/**
 * Escape HTML to prevent XSS
 */
function escapeHtml(text) {
    const map = {
        '&': '&amp;',
        '<': '&lt;',
        '>': '&gt;',
        '"': '&quot;',
        "'": '&#039;'
    };
    return text.replace(/[&<>"']/g, m => map[m]);
}

/**
 * Debounce function for search
 */
function debounce(func, wait) {
    let timeout;
    return function executedFunction(...args) {
        const later = () => {
            clearTimeout(timeout);
            func(...args);
        };
        clearTimeout(timeout);
        timeout = setTimeout(later, wait);
    };
}

// Initialize AJAX search with debouncing
document.addEventListener('DOMContentLoaded', function() {
    const searchInput = document.getElementById('ajax-search');
    if (searchInput) {
        const debouncedSearch = debounce(searchEventsAjax, 300);
        searchInput.addEventListener('input', debouncedSearch);
        
        const categoryFilter = document.getElementById('ajax-category');
        const statusFilter = document.getElementById('ajax-status');
        
        if (categoryFilter) {
            categoryFilter.addEventListener('change', searchEventsAjax);
        }
        
        if (statusFilter) {
            statusFilter.addEventListener('change', searchEventsAjax);
        }
    }
});

/**
 * Staff Dashboard JavaScript - SKYLAB BISTRO
 * Core functionality for the staff dashboard
 */

// Global variables
let currentReservationId = null;

// DOM Content Loaded
document.addEventListener('DOMContentLoaded', function() {
    initializeDashboard();
    setupEventListeners();
});

/**
 * Initialize dashboard functionality
 */
function initializeDashboard() {
    console.log('Initializing Staff Dashboard...');
}

/**
 * Setup event listeners
 */
function setupEventListeners() {
    // Modal close functionality
    setupModalCloseHandlers();
}

/**
 * Setup modal close handlers
 */
function setupModalCloseHandlers() {
    // Close modal when clicking outside (excluding logout modal)
    window.addEventListener('click', function(event) {
        if (event.target.classList.contains('modal') && !event.target.id.includes('logout')) {
            closeAllModals();
        }
    });
    
    // Close modal with Escape key (excluding logout modal)
    document.addEventListener('keydown', function(event) {
        if (event.key === 'Escape') {
            // Don't close logout modal with Escape key
            const logoutModal = document.getElementById('logoutModal');
            if (logoutModal && logoutModal.style.display === 'flex') {
                return;
            }
            closeAllModals();
        }
    });
}

/**
 * Approve reservation
 */
function approveReservation(reservationId) {
    if (!confirm('Are you sure you want to approve this reservation?')) {
        return;
    }
    
    updateReservationStatus(reservationId, 'confirmed');
}

/**
 * Reject reservation
 */
function rejectReservation(reservationId) {
    if (!confirm('Are you sure you want to reject this reservation?')) {
        return;
    }
    
    updateReservationStatus(reservationId, 'cancelled');
}

/**
 * Update reservation status
 */
function updateReservationStatus(reservationId, status) {
    // For now, simulate API call
    setTimeout(() => {
        showNotification(`Reservation ${status} successfully`, 'success');
        // Refresh the page to show updated data
        location.reload();
    }, 500);
}

/**
 * View customer details
 */
function viewCustomer(customerId) {
    alert(`Viewing customer ID: ${customerId}`);
}

/**
 * Close all modals (excluding logout modal)
 */
function closeAllModals() {
    const modals = document.querySelectorAll('.modal');
    modals.forEach(modal => {
        // Don't close logout modal
        if (!modal.id.includes('logout')) {
            modal.style.display = 'none';
        }
    });
    document.body.style.overflow = 'auto';
}

/**
 * Show notification
 */
function showNotification(message, type = 'info') {
    // Create simple notification
    const notification = document.createElement('div');
    notification.className = `notification notification-${type}`;
    notification.textContent = message;
    notification.style.cssText = `
        position: fixed;
        top: 20px;
        right: 20px;
        padding: 15px 20px;
        background: ${type === 'success' ? '#28a745' : '#dc3545'};
        color: white;
        border-radius: 5px;
        z-index: 10000;
        box-shadow: 0 2px 10px rgba(0,0,0,0.1);
    `;
    
    document.body.appendChild(notification);
    
    // Auto-remove after 3 seconds
    setTimeout(() => {
        if (notification.parentNode) {
            notification.parentNode.removeChild(notification);
        }
    }, 3000);
}

/**
 * Show loading state
 */
function showLoadingState() {
    const loadingOverlay = document.createElement('div');
    loadingOverlay.className = 'loading-overlay';
    loadingOverlay.innerHTML = `
        <div style="
            position: fixed;
            top: 0;
            left: 0;
            width: 100%;
            height: 100%;
            background: rgba(0,0,0,0.5);
            display: flex;
            flex-direction: column;
            align-items: center;
            justify-content: center;
            z-index: 10000;
            color: white;
        ">
            <div style="
                width: 50px;
                height: 50px;
                border: 5px solid #f3f3f3;
                border-top: 5px solid #03733f;
                border-radius: 50%;
                animation: spin 1s linear infinite;
            "></div>
            <p style="margin-top: 20px;">Processing...</p>
        </div>
        <style>
            @keyframes spin {
                0% { transform: rotate(0deg); }
                100% { transform: rotate(360deg); }
            }
        </style>
    `;
    document.body.appendChild(loadingOverlay);
}

/**
 * Hide loading state
 */
function hideLoadingState() {
    const loadingOverlay = document.querySelector('.loading-overlay');
    if (loadingOverlay) {
        loadingOverlay.remove();
    }
}

// Placeholder functions for future implementation
function openQuickOrder() {
    alert('Quick order functionality to be implemented');
}

// Export functions for global access
window.approveReservation = approveReservation;
window.rejectReservation = rejectReservation;
window.viewCustomer = viewCustomer;
window.openQuickOrder = openQuickOrder;

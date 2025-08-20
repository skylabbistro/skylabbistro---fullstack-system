<?php
/**
 * Reusable Logout Modal Component
 * 
 * This component provides a consistent logout experience across all dashboards
 * with standardized sizing and styling.
 * 
 * @param string $logoutUrl The URL to redirect to on logout confirmation
 * @param string $modalId Unique ID for the modal (default: 'logoutModal')
 * @param string $btnId Unique ID for the logout button (default: 'logoutBtn')
 * @param string $cancelBtnId Unique ID for the cancel button (default: 'cancelLogout')
 */

// Set default parameters if not provided
$logoutUrl = $logoutUrl ?? 'logout.php';
$modalId = $modalId ?? 'logoutModal';
$btnId = $btnId ?? 'logoutBtn';
$cancelBtnId = $cancelBtnId ?? 'cancelLogout';

// Include the logout modal CSS if not already included
if (!isset($logoutModalCssIncluded)) {
    // Use absolute path from document root to ensure CSS loads from any location
    $cssPath = '/mini_hotel/assets/css/logout_modal.css';
    echo '<link rel="stylesheet" href="' . $cssPath . '">';
    $logoutModalCssIncluded = true;
}
?>

<!-- Logout Modal -->
<div id="<?= $modalId ?>" class="logout-modal">
    <div class="logout-modal-content">
        <div class="logout-modal-header">
            <h2><strong>Sign out?</strong></h2>
        </div>
        <div class="logout-modal-body">
            <ion-icon name="warning-outline"></ion-icon>
            <p>Are you sure you want to sign out?</p>
            <p>You will need to log in again to access the system.</p>
        </div>
        <div class="logout-modal-footer">
            <button id="<?= $cancelBtnId ?>" class="logout-btn-cancel" type="button">No</button>
            <a href="<?= $logoutUrl ?>" class="logout-btn-confirm">Yes</a>
        </div>
    </div>
</div>

<!-- Logout Modal JavaScript -->
<script>
(function() {
    'use strict';
    
    // Wait for DOM to be fully loaded
    function initializeLogoutModal() {
        const logoutBtn = document.getElementById('<?= $btnId ?>');
        const logoutModal = document.getElementById('<?= $modalId ?>');
        const cancelLogout = document.getElementById('<?= $cancelBtnId ?>');
        
        // Only proceed if all required elements exist
        if (!logoutBtn || !logoutModal || !cancelLogout) {
            console.warn('Logout modal elements not found, skipping initialization');
            return;
        }
        
        // Ensure modal is hidden by default
        logoutModal.style.display = 'none';
        
        // Show modal when logout button is clicked
        logoutBtn.addEventListener('click', function(e) {
            e.preventDefault();
            e.stopPropagation();
            logoutModal.style.display = 'flex';
        });
        
        // Hide modal when cancel button is clicked
        cancelLogout.addEventListener('click', function(e) {
            e.preventDefault();
            e.stopPropagation();
            logoutModal.style.display = 'none';
        });
        
        // Close modal when clicking outside
        logoutModal.addEventListener('click', function(e) {
            if (e.target === logoutModal) {
                logoutModal.style.display = 'none';
            }
        });
        
        // Close modal with Escape key
        document.addEventListener('keydown', function(e) {
            if (e.key === 'Escape' && logoutModal.style.display === 'flex') {
                logoutModal.style.display = 'none';
            }
        });
    }
    
    // Initialize when DOM is ready
    if (document.readyState === 'loading') {
        document.addEventListener('DOMContentLoaded', initializeLogoutModal);
    } else {
        initializeLogoutModal();
    }
})();
</script>

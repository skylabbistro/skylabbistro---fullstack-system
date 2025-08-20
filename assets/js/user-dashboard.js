/**
 * User Dashboard JavaScript Module
 * Handles all user dashboard functionality including navigation, modals, and maps
 */

// ============================================================================
// CONSTANTS AND CONFIGURATION
// ============================================================================

const DASHBOARD_CONFIG = {
    MAP_LOCATION: {
        lat: 9.3064594,
        lng: 123.3077063
    },
    MAP_ZOOM: 16,
    MAP_TIMEOUT: 3000,
    SECTIONS_PATH: '../sections/',
    GOOGLE_MAPS_API_KEY: 'AIzaSyBbVYILfmKXUzM6m2V3CYC9uRLEYvRWB1U'
};

// ============================================================================
// DOM ELEMENTS CACHE
// ============================================================================

const DOM_ELEMENTS = {
    sidebarItems: null,
    contentContainer: null,
    logoutBtn: null,
    logoutModal: null,
    cancelLogout: null,
    mapElement: null,
    locationToggle: null,
    locationInfoPanel: null,
    closeInfoPanel: null
};

// ============================================================================
// UTILITY FUNCTIONS
// ============================================================================

/**
 * Initialize DOM element cache
 */
function initializeDOMElements() {
    DOM_ELEMENTS.sidebarItems = document.querySelectorAll('.sidebar-menu li');
    DOM_ELEMENTS.contentContainer = document.getElementById('content-container');
    DOM_ELEMENTS.logoutBtn = document.getElementById('logoutBtn');
    DOM_ELEMENTS.logoutModal = document.getElementById('logoutModal');
    DOM_ELEMENTS.cancelLogout = document.getElementById('cancelLogout');
    DOM_ELEMENTS.mapElement = document.getElementById('map');
    DOM_ELEMENTS.locationToggle = document.getElementById('locationToggle');
    DOM_ELEMENTS.locationInfoPanel = document.getElementById('locationInfoPanel');
    DOM_ELEMENTS.closeInfoPanel = document.getElementById('closeInfoPanel');
}

/**
 * Show loading state in content container
 */
function showLoadingState() {
    if (DOM_ELEMENTS.contentContainer) {
        DOM_ELEMENTS.contentContainer.innerHTML = '<div class="loading">Loading...</div>';
    }
}

/**
 * Show error state in content container
 */
function showErrorState(errorMessage) {
    if (DOM_ELEMENTS.contentContainer) {
        DOM_ELEMENTS.contentContainer.innerHTML = `
            <div class="error">
                <h2>Error loading section</h2>
                <p>${errorMessage}</p>
            </div>
        `;
    }
}

/**
 * Execute scripts from loaded content
 */
function executeContentScripts() {
    const scripts = DOM_ELEMENTS.contentContainer.querySelectorAll('script');
    scripts.forEach(script => {
        const newScript = document.createElement('script');
        newScript.text = script.textContent;
        document.body.appendChild(newScript).parentNode.removeChild(newScript);
    });
}

/**
 * Initialize section-specific functionality
 */
function initializeSectionScripts(sectionName) {
    const functionName = `initialize${sectionName.charAt(0).toUpperCase() + sectionName.slice(1)}Section`;
    if (window[functionName]) {
        window[functionName]();
    }
}

/**
 * Update active state of sidebar items
 */
function updateSidebarActiveState(activeSection) {
    DOM_ELEMENTS.sidebarItems.forEach(item => {
        item.classList.remove('active');
        if (item.dataset.section === activeSection) {
            item.classList.add('active');
        }
    });
}

// ============================================================================
// SECTION NAVIGATION
// ============================================================================

/**
 * Load content for a specific section
 */
async function loadSectionContent(sectionName) {
    try {
        showLoadingState();
        
        const response = await fetch(`${DASHBOARD_CONFIG.SECTIONS_PATH}${sectionName}.php`);
        
        if (!response.ok) {
            throw new Error('Section not found');
        }
        
        const html = await response.text();
        DOM_ELEMENTS.contentContainer.innerHTML = html;
        
        executeContentScripts();
        initializeSectionScripts(sectionName);
        updateSidebarActiveState(sectionName);
        sessionStorage.setItem('activeSection', sectionName);
        
    } catch (error) {
        console.error('Error loading section:', error);
        showErrorState(error.message);
    }
}

/**
 * Handle sidebar item click events
 */
function handleSidebarItemClick() {
    DOM_ELEMENTS.sidebarItems.forEach(item => {
        item.addEventListener('click', () => {
            const sectionName = item.dataset.section;
            if (sectionName) {
                loadSectionContent(sectionName);
            }
        });
    });
}

/**
 * Restore last active section from session storage
 */
function restoreLastActiveSection() {
    const lastSection = sessionStorage.getItem('activeSection');
    if (lastSection) {
        loadSectionContent(lastSection);
    }
}

// ============================================================================
// LOGOUT MODAL FUNCTIONALITY
// ============================================================================

/**
 * Show logout confirmation modal
 */
function showLogoutModal() {
    if (DOM_ELEMENTS.logoutModal) {
        DOM_ELEMENTS.logoutModal.style.display = 'flex';
    }
}

/**
 * Hide logout confirmation modal
 */
function hideLogoutModal() {
    if (DOM_ELEMENTS.logoutModal) {
        DOM_ELEMENTS.logoutModal.style.display = 'none';
    }
}

/**
 * Initialize logout modal event listeners
 */
function initializeLogoutModal() {
    if (DOM_ELEMENTS.logoutBtn) {
        DOM_ELEMENTS.logoutBtn.addEventListener('click', showLogoutModal);
    }
    
    if (DOM_ELEMENTS.cancelLogout) {
        DOM_ELEMENTS.cancelLogout.addEventListener('click', hideLogoutModal);
    }
    
    // Close modal when clicking outside
    window.addEventListener('click', (event) => {
        if (event.target === DOM_ELEMENTS.logoutModal) {
            hideLogoutModal();
        }
    });
}

// ============================================================================
// GOOGLE MAPS FUNCTIONALITY
// ============================================================================

let map, marker, infowindow;

/**
 * Create custom marker content for the map
 */
function createCustomMarkerContent() {
    const content = document.createElement('div');
    content.style.cssText = `
        width: 40px;
        height: 40px;
        background-color: #ff4444;
        border-radius: 50%;
        border: 3px solid white;
        box-shadow: 0 2px 10px rgba(0,0,0,0.3);
        display: flex;
        align-items: center;
        justify-content: center;
        font-size: 20px;
        color: white;
        font-weight: bold;
        cursor: pointer;
        transition: transform 0.2s ease;
    `;
    content.innerHTML = '🍽️'; // Restaurant emoji

    // Add hover effects
    content.addEventListener('mouseenter', () => {
        content.style.transform = 'scale(1.1)';
    });
    content.addEventListener('mouseleave', () => {
        content.style.transform = 'scale(1)';
    });

    return content;
}

/**
 * Fallback to iframe when Google Maps API fails
 */
function fallbackToIframe() {
    console.log('Falling back to iframe map');
    if (DOM_ELEMENTS.mapElement) {
        DOM_ELEMENTS.mapElement.innerHTML = `
            <iframe
                width="100%"
                height="100%"
                frameborder="0"
                style="border:0; border-radius: 10px;"
                src="https://www.google.com/maps?q=${DASHBOARD_CONFIG.MAP_LOCATION.lat},${DASHBOARD_CONFIG.MAP_LOCATION.lng}&z=${DASHBOARD_CONFIG.MAP_ZOOM}&output=embed"
                allowfullscreen>
            </iframe>
        `;
    }
}

/**
 * Initialize Google Maps with custom marker
 */
function initializeGoogleMap() {
    console.log('Initializing Google Map with AdvancedMarkerElement');
    
    if (!DOM_ELEMENTS.mapElement) {
        console.error('Map element not found in the DOM');
        return;
    }

    try {
        map = new google.maps.Map(DOM_ELEMENTS.mapElement, {
            zoom: DASHBOARD_CONFIG.MAP_ZOOM,
            center: DASHBOARD_CONFIG.MAP_LOCATION,
            mapTypeControl: true,
            streetViewControl: true,
            fullscreenControl: true,
            zoomControl: true,
            mapId: 'DEMO_MAP_ID'
        });

        // Create AdvancedMarkerElement
        marker = new google.maps.marker.AdvancedMarkerElement({
            position: DASHBOARD_CONFIG.MAP_LOCATION,
            map: map,
            title: 'Our Restaurant',
            content: createCustomMarkerContent()
        });

        // Create InfoWindow
        infowindow = new google.maps.InfoWindow({
            content: '<strong>Our Restaurant</strong><br>Bishop Epifanio Surban Street<br>Dumaguete City, Philippines'
        });

        // Add event listener for marker click
        marker.addListener('click', () => {
            infowindow.open(map, marker);
        });

        infowindow.open(map, marker);
        console.log('Google Map with AdvancedMarkerElement initialized successfully');

        // Resize map after initialization
        setTimeout(() => {
            if (typeof google !== 'undefined' && typeof google.maps !== 'undefined') {
                google.maps.event.trigger(map, 'resize');
                map.setCenter(DASHBOARD_CONFIG.MAP_LOCATION);
            }
        }, 500);
        
    } catch (error) {
        console.error('Error initializing Google Maps:', error);
        fallbackToIframe();
    }
}

/**
 * Load Google Maps API script
 */
function loadGoogleMapsScript() {
    console.log('Loading Google Maps API script');
    
    // Check if script already exists
    if (document.querySelector('script[src*="maps.googleapis.com/maps/api"]')) {
        console.log('Google Maps API script already exists');
        if (DOM_ELEMENTS.mapElement) {
            initializeGoogleMap();
        }
        return;
    }

    const script = document.createElement('script');
    script.src = `https://maps.googleapis.com/maps/api/js?key=${DASHBOARD_CONFIG.GOOGLE_MAPS_API_KEY}&libraries=marker&callback=initializeGoogleMap`;
    script.async = true;
    script.defer = true;
    
    script.onerror = function() {
        console.error('Failed to load Google Maps API script');
        fallbackToIframe();
    };
    
    document.head.appendChild(script);
}

/**
 * Global callback function for Google Maps API
 */
window.initializeGoogleMap = function() {
    console.log('Google Maps API loaded - callback triggered');
    
    // Add timeout to handle billing errors
    setTimeout(() => {
        if (DOM_ELEMENTS.mapElement && DOM_ELEMENTS.mapElement.innerHTML.includes('Loading map...')) {
            console.log('Map failed to initialize, falling back to iframe');
            fallbackToIframe();
        }
    }, DASHBOARD_CONFIG.MAP_TIMEOUT);
    
    initializeGoogleMap();
};

// ============================================================================
// LOCATION SECTION FUNCTIONALITY
// ============================================================================

/**
 * Setup location toggle functionality
 */
function setupLocationToggle() {
    console.log('Setting up location toggle');
    
    if (!DOM_ELEMENTS.locationToggle) {
        console.warn('locationToggle element not found');
        return;
    }
    
    if (!DOM_ELEMENTS.locationInfoPanel) {
        console.warn('locationInfoPanel element not found');
        return;
    }
    
    if (!DOM_ELEMENTS.closeInfoPanel) {
        console.warn('closeInfoPanel element not found');
        return;
    }

    DOM_ELEMENTS.locationToggle.addEventListener('click', function() {
        DOM_ELEMENTS.locationInfoPanel.classList.add('active');
    });
    
    DOM_ELEMENTS.closeInfoPanel.addEventListener('click', function() {
        DOM_ELEMENTS.locationInfoPanel.classList.remove('active');
    });
}

/**
 * Initialize location section
 */
window.initializeLocationSection = function() {
    console.log('Section initialization called for location page');
    setupLocationToggle();
    loadGoogleMapsScript();
};

// ============================================================================
// GLOBAL UTILITY FUNCTIONS
// ============================================================================

/**
 * Toggle location panel visibility
 */
window.toggleLocationPanel = function() {
    const panel = document.getElementById('locationInfoPanel');
    if (panel) {
        panel.classList.add('active');
    }
};

/**
 * Close location panel
 */
window.closeLocationPanel = function() {
    const panel = document.getElementById('locationInfoPanel');
    if (panel) {
        panel.classList.remove('active');
    }
};

/**
 * Placeholder for image upload modal
 */
window.openImageUploadModal = window.openImageUploadModal || function() {
    console.warn('openImageUploadModal is not defined for this section');
};

// ============================================================================
// INITIALIZATION
// ============================================================================

/**
 * Initialize the dashboard
 */
function initializeDashboard() {
    console.log('Dashboard initialization started');
    initializeDOMElements();
    initializeLogoutModal();
    handleSidebarItemClick();
    restoreLastActiveSection();
}

/**
 * Initialize Bootstrap popovers
 */
function initializeBootstrapPopovers() {
    const popoverTriggerList = [].slice.call(document.querySelectorAll('[data-bs-toggle="popover"]'));
    popoverList = popoverTriggerList.map(function(popoverTriggerEl) {
        return new bootstrap.Popover(popoverTriggerEl);
    });
}

/**
 * Main initialization function
 */
document.addEventListener('DOMContentLoaded', function() {
    initializeBootstrapPopovers();
    initializeDashboard();
});

// Initialize immediately if DOM is already loaded
if (document.readyState === 'loading') {
    document.addEventListener('DOMContentLoaded', initializeDashboard);
} else {
    initializeDashboard();
} 
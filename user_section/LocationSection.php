<?php
class LocationSection
{
    private $conn;
    private $userId;
    public function __construct($conn, $userId)
    {
        $this->conn = $conn;
        $this->userId = $userId;
    }
    public function render()
    {
        ob_start();
?>
        <div class="dashboard-content">
            <div class="map-fullscreen">
                <div id="map" style="width:100%;height:900px; border-radius: 10px; background-color: #f0f0f0; display: flex; align-items: center; justify-content: center;">
                    <div style="text-align: center; color: #666;">
                        <ion-icon name="map-outline" style="font-size: 48px; margin-bottom: 10px;"></ion-icon>
                        <p>Loading map...</p>
                    </div>
                </div>
                <div class="location-toggle" id="locationToggle" title="Show Info">
                    <div class="dots">
                        <span></span><span></span><span></span>
                    </div>
                </div>
                <div class="location-info-panel" id="locationInfoPanel" tabindex="-1" aria-hidden="true">
                    <span class="close-btn" id="closeInfoPanel" title="Close">&times;</span>
                    <h2>Our Location</h2>
                    <div class="location-info">
                        <strong>Mini Hotel & Restaurant</strong><br>
                        123 Main Street, Dumaguete City, Negros Oriental<br>
                        Philippines 6200<br>
                        <br>
                        <strong>Contact:</strong><br>
                        Phone: (035) 123-4567<br>
                        Email: info@minihotel.com<br>
                        <br>
                        <strong>Hours:</strong><br>
                        Mon-Sun: 10:00 AM - 10:00 PM
                    </div>
                    <a class="btn-primary directions-btn" href="https://www.google.com/maps/dir/?api=1&destination=9.3064594,123.3077063" target="_blank" rel="noopener">Get Directions</a>
                </div>
            </div>
        </div>
        <script>
            document.addEventListener('DOMContentLoaded', function() {
                const locationToggle = document.getElementById('locationToggle');
                const locationInfoPanel = document.getElementById('locationInfoPanel');
                const closeInfoPanel = document.getElementById('closeInfoPanel');
                if (locationToggle && locationInfoPanel && closeInfoPanel) {
                    function showPanel() {
                        locationInfoPanel.classList.add('active');
                        locationInfoPanel.setAttribute('aria-hidden', 'false');
                        locationInfoPanel.focus();
                        locationToggle.classList.remove('show');
                        locationToggle.classList.add('hide');
                        locationToggle.style.display = 'none';
                        console.log('Info panel shown, dots hidden');
                    }

                    function hidePanel() {
                        locationInfoPanel.classList.remove('active');
                        locationInfoPanel.setAttribute('aria-hidden', 'true');
                        locationToggle.classList.remove('hide');
                        locationToggle.classList.add('show');
                        locationToggle.style.display = 'flex';
                        locationToggle.focus();
                        console.log('Info panel hidden, dots shown');
                    }
                    locationToggle.addEventListener('click', function() {
                        if (locationInfoPanel.classList.contains('active')) {
                            hidePanel();
                        } else {
                            showPanel();
                        }
                    });
                    closeInfoPanel.addEventListener('click', function() {
                        hidePanel();
                    });
                    locationInfoPanel.addEventListener('keydown', function(e) {
                        if (e.key === 'Escape') {
                            hidePanel();
                        }
                    });
                }
            });
        </script>
        <!-- Remove all Google Maps JS and fallback logic -->
<?php
        return ob_get_clean();
    }
}

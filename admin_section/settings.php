<link rel="stylesheet" href="../assets/css/settings.css">
<div class="dashboard-content">
    <div class="settings-header">
        <h1>
            <ion-icon name="settings-outline"></ion-icon>
            Settings & Configuration
        </h1>
        <p class="settings-subtitle">Manage your account, business information, and system preferences</p>
    </div>

    <div class="settings-container">
        <!-- Admin Profile Section -->
        <div class="settings-section">
            <div class="section-header">
                <ion-icon name="person-circle-outline"></ion-icon>
                <h3>Admin Profile</h3>
                <p>Update your personal information and account details</p>
            </div>
            <div class="settings-card">
                <form class="settings-form" id="profileForm">
                    <div class="form-row">
                        <div class="form-group">
                            <label for="admin_name">Full Name</label>
                            <input type="text" id="admin_name" name="admin_name" value="Admin User" required>
                        </div>
                        <div class="form-group">
                            <label for="admin_email">Email Address</label>
                            <input type="email" id="admin_email" name="admin_email" value="admin@email.com" required>
                        </div>
                    </div>
                    <div class="form-row">
                        <div class="form-group">
                            <label for="admin_phone">Phone Number</label>
                            <input type="tel" id="admin_phone" name="admin_phone" value="+63 912 345 6789">
                        </div>
                        <div class="form-group">
                            <label for="admin_position">Position</label>
                            <input type="text" id="admin_position" name="admin_position" value="System Administrator">
                        </div>
                    </div>
                    <div class="form-actions">
                        <button type="submit" class="btn btn-primary">
                            <ion-icon name="save-outline"></ion-icon>
                            Save Changes
                        </button>
                        <button type="button" class="btn btn-secondary">
                            <ion-icon name="refresh-outline"></ion-icon>
                            Reset
                        </button>
                    </div>
                </form>
            </div>
        </div>

        <!-- Business Information Section -->
        <div class="settings-section">
            <div class="section-header">
                <ion-icon name="business-outline"></ion-icon>
                <h3>Business Information</h3>
                <p>Configure your restaurant's details and contact information</p>
            </div>
            <div class="settings-card">
                <form class="settings-form" id="businessForm">
                    <div class="form-row">
                        <div class="form-group">
                            <label for="business_name">Business Name</label>
                            <input type="text" id="business_name" name="business_name" value="COSCA Restaurant" required>
                        </div>
                        <div class="form-group">
                            <label for="business_type">Business Type</label>
                            <select id="business_type" name="business_type">
                                <option value="restaurant">Restaurant</option>
                                <option value="cafe">Café</option>
                                <option value="bar">Bar & Grill</option>
                                <option value="catering">Catering Service</option>
                            </select>
                        </div>
                    </div>
                    <div class="form-group">
                        <label for="business_address">Complete Address</label>
                        <textarea id="business_address" name="business_address" rows="3" placeholder="Enter your complete business address">123 Main Street, City Center, Metro Manila, Philippines</textarea>
                    </div>
                    <div class="form-row">
                        <div class="form-group">
                            <label for="business_phone">Business Phone</label>
                            <input type="tel" id="business_phone" name="business_phone" value="+63 2 8123 4567">
                        </div>
                        <div class="form-group">
                            <label for="business_email">Business Email</label>
                            <input type="email" id="business_email" name="business_email" value="info@coscarestaurant.com">
                        </div>
                    </div>
                    <div class="form-row">
                        <div class="form-group">
                            <label for="business_website">Website</label>
                            <input type="url" id="business_website" name="business_website" value="https://coscarestaurant.com">
                        </div>
                        <div class="form-group">
                            <label for="business_hours">Operating Hours</label>
                            <input type="text" id="business_hours" name="business_hours" value="10:00 AM - 10:00 PM">
                        </div>
                    </div>
                    <div class="form-actions">
                        <button type="submit" class="btn btn-primary">
                            <ion-icon name="save-outline"></ion-icon>
                            Update Business Info
                        </button>
                        <button type="button" class="btn btn-secondary">
                            <ion-icon name="refresh-outline"></ion-icon>
                            Reset
                        </button>
                    </div>
                </form>
            </div>
        </div>

        <!-- System Preferences Section -->
        <div class="settings-section">
            <div class="section-header">
                <ion-icon name="options-outline"></ion-icon>
                <h3>System Preferences</h3>
                <p>Configure system settings and application behavior</p>
            </div>
            <div class="settings-card">
                <form class="settings-form" id="preferencesForm">
                    <div class="form-row-compact">
                        <div class="form-group">
                            <label for="currency">Currency</label>
                            <select id="currency" name="currency">
                                <option value="PHP" selected>Philippine Peso (₱)</option>
                                <option value="USD">US Dollar ($)</option>
                                <option value="EUR">Euro (€)</option>
                                <option value="GBP">British Pound (£)</option>
                            </select>
                        </div>
                        <div class="form-group">
                            <label for="tax_rate">Tax Rate (%)</label>
                            <input type="number" id="tax_rate" name="tax_rate" value="12" min="0" max="50" step="0.1">
                        </div>
                        <div class="form-group">
                            <label for="timezone">Timezone</label>
                            <select id="timezone" name="timezone">
                                <option value="Asia/Manila" selected>Asia/Manila (GMT+8)</option>
                                <option value="UTC">UTC (GMT+0)</option>
                                <option value="America/New_York">Eastern Time (GMT-5)</option>
                                <option value="Europe/London">London (GMT+0)</option>
                            </select>
                        </div>
                    </div>
                    <div class="form-row-wide">
                        <div class="form-group">
                            <label for="date_format">Date Format</label>
                            <select id="date_format" name="date_format">
                                <option value="Y-m-d" selected>YYYY-MM-DD</option>
                                <option value="m/d/Y">MM/DD/YYYY</option>
                                <option value="d/m/Y">DD/MM/YYYY</option>
                            </select>
                        </div>
                        <div class="form-group">
                            <label for="language">Language</label>
                            <select id="language" name="language">
                                <option value="en" selected>English</option>
                                <option value="es">Spanish</option>
                                <option value="fr">French</option>
                                <option value="de">German</option>
                            </select>
                        </div>
                    </div>

                    <div class="settings-toggles">
                        <h4>System Features</h4>
                        <div class="toggle-group">
                            <div class="toggle-item">
                                <div class="toggle-info">
                                    <label for="email_notifications">Email Notifications</label>
                                    <p>Receive email alerts for orders and reservations</p>
                                </div>
                                <label class="toggle-switch">
                                    <input type="checkbox" id="email_notifications" name="email_notifications" checked>
                                    <span class="toggle-slider"></span>
                                </label>
                            </div>
                            <div class="toggle-item">
                                <div class="toggle-info">
                                    <label for="sms_notifications">SMS Notifications</label>
                                    <p>Send SMS alerts for urgent updates</p>
                                </div>
                                <label class="toggle-switch">
                                    <input type="checkbox" id="sms_notifications" name="sms_notifications">
                                    <span class="toggle-slider"></span>
                                </label>
                            </div>
                            <div class="toggle-item">
                                <div class="toggle-info">
                                    <label for="auto_backup">Auto Backup</label>
                                    <p>Automatically backup data daily</p>
                                </div>
                                <label class="toggle-switch">
                                    <input type="checkbox" id="auto_backup" name="auto_backup" checked>
                                    <span class="toggle-slider"></span>
                                </label>
                            </div>
                            <div class="toggle-item">
                                <div class="toggle-info">
                                    <label for="maintenance_mode">Maintenance Mode</label>
                                    <p>Temporarily disable public access</p>
                                </div>
                                <label class="toggle-switch">
                                    <input type="checkbox" id="maintenance_mode" name="maintenance_mode">
                                    <span class="toggle-slider"></span>
                                </label>
                            </div>
                        </div>
                    </div>

                    <div class="form-actions">
                        <button type="submit" class="btn btn-primary">
                            <ion-icon name="save-outline"></ion-icon>
                            Save Preferences
                        </button>
                        <button type="button" class="btn btn-secondary">
                            <ion-icon name="refresh-outline"></ion-icon>
                            Reset to Defaults
                        </button>
                    </div>
                </form>
            </div>
        </div>

        <!-- Security Settings Section -->
        <div class="settings-section">
            <div class="section-header">
                <ion-icon name="shield-checkmark-outline"></ion-icon>
                <h3>Security Settings</h3>
                <p>Manage your account security and access controls</p>
            </div>
            <div class="settings-card">
                <form class="settings-form" id="securityForm">
                    <div class="form-row">
                        <div class="form-group">
                            <label for="current_password">Current Password</label>
                            <input type="password" id="current_password" name="current_password" placeholder="Enter current password">
                        </div>
                        <div class="form-group">
                            <label for="new_password">New Password</label>
                            <input type="password" id="new_password" name="new_password" placeholder="Enter new password">
                        </div>
                    </div>
                    <div class="form-group">
                        <label for="confirm_password">Confirm New Password</label>
                        <input type="password" id="confirm_password" name="confirm_password" placeholder="Confirm new password">
                    </div>

                    <div class="settings-toggles">
                        <h4>Security Features</h4>
                        <div class="toggle-group">
                            <div class="toggle-item">
                                <div class="toggle-info">
                                    <label for="two_factor">Two-Factor Authentication</label>
                                    <p>Add an extra layer of security to your account</p>
                                </div>
                                <label class="toggle-switch">
                                    <input type="checkbox" id="two_factor" name="two_factor">
                                    <span class="toggle-slider"></span>
                                </label>
                            </div>
                            <div class="toggle-item">
                                <div class="toggle-info">
                                    <label for="session_timeout">Session Timeout</label>
                                    <p>Automatically log out after inactivity</p>
                                </div>
                                <label class="toggle-switch">
                                    <input type="checkbox" id="session_timeout" name="session_timeout" checked>
                                    <span class="toggle-slider"></span>
                                </label>
                            </div>
                        </div>
                    </div>

                    <div class="form-actions">
                        <button type="submit" class="btn btn-primary">
                            <ion-icon name="shield-checkmark-outline"></ion-icon>
                            Update Security Settings
                        </button>
                        <button type="button" class="btn btn-danger">
                            <ion-icon name="log-out-outline"></ion-icon>
                            Logout All Sessions
                        </button>
                    </div>
                </form>
            </div>
        </div>
    </div>
</div>

<script>
    document.addEventListener('DOMContentLoaded', function() {
        // Form submission handlers
        const forms = document.querySelectorAll('.settings-form');
        forms.forEach(form => {
            form.addEventListener('submit', function(e) {
                e.preventDefault();
                // Show success message
                showNotification('Settings saved successfully!', 'success');
            });
        });

        // Reset button handlers
        const resetButtons = document.querySelectorAll('.btn-secondary');
        resetButtons.forEach(button => {
            button.addEventListener('click', function() {
                const form = this.closest('.settings-form');
                if (form) {
                    form.reset();
                    showNotification('Form reset to original values', 'info');
                }
            });
        });

        // Toggle switch animations
        const toggles = document.querySelectorAll('.toggle-switch input');
        toggles.forEach(toggle => {
            toggle.addEventListener('change', function() {
                const label = this.closest('.toggle-switch');
                if (this.checked) {
                    label.classList.add('active');
                } else {
                    label.classList.remove('active');
                }
            });
        });

        // Notification function
        function showNotification(message, type = 'success') {
            const notification = document.createElement('div');
            notification.className = `notification notification-${type}`;
            notification.innerHTML = `
                <ion-icon name="${type === 'success' ? 'checkmark-circle' : 'information-circle'}-outline"></ion-icon>
                <span>${message}</span>
            `;

            document.body.appendChild(notification);

            // Show notification
            setTimeout(() => notification.classList.add('show'), 100);

            // Remove notification after 3 seconds
            setTimeout(() => {
                notification.classList.remove('show');
                setTimeout(() => notification.remove(), 300);
            }, 3000);
        }
    });
</script>
<?php
session_start();
require_once '../config/databaseConnector.php';

// Initialize variables for alerts
$successMessage = '';
$errorMessage = '';

// Handle reservation form submission
if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $customer_name = trim($_POST['customer_name'] ?? '');
    $phone = trim($_POST['phone'] ?? '');
    $reservation_date = trim($_POST['reservation_date'] ?? '');
    $reservation_time = trim($_POST['reservation_time'] ?? '');
    $number_of_people = intval($_POST['number_of_people'] ?? 0);
    $special_requests = trim($_POST['special_requests'] ?? '');

    // Basic validation
    if (!$customer_name || !$phone || !$reservation_date || !$reservation_time || !$number_of_people) {
        $errorMessage = 'Please fill in all required fields correctly.';
    } else {
        // Split name into first and last (simple split)
        $nameParts = explode(' ', $customer_name, 2);
        $first_name = $nameParts[0];
        $last_name = isset($nameParts[1]) ? $nameParts[1] : '';
        $user_id = isset($_SESSION['user_id']) ? $_SESSION['user_id'] : null;
        try {
            // Check if customer exists
            $stmt = $conn->prepare('SELECT * FROM customer WHERE Phone = :phone');
            $stmt->bindParam(':phone', $phone);
            $stmt->execute();
            $customer = $stmt->fetch(PDO::FETCH_ASSOC);
            if ($customer) {
                $customer_id = $customer['Customer_ID'];
            } else {
                // Insert new customer
                $stmt = $conn->prepare('INSERT INTO customer (First_Name, Last_Name, Phone, User_ID) VALUES (:first_name, :last_name, :phone, :user_id)');
                $stmt->bindParam(':first_name', $first_name);
                $stmt->bindParam(':last_name', $last_name);
                $stmt->bindParam(':phone', $phone);
                $stmt->bindParam(':user_id', $user_id);
                $stmt->execute();
                $customer_id = $conn->lastInsertId();
            }
            // Combine date and time
            $reservation_datetime = $reservation_date . ' ' . $reservation_time . ':00';
            // For demo, assign first available table
            $stmt = $conn->prepare('SELECT Table_ID, Capacity FROM table_info WHERE Status = "Available" AND Capacity >= :num_people ORDER BY Capacity ASC LIMIT 1');
            $stmt->bindParam(':num_people', $number_of_people);
            $stmt->execute();
            $table = $stmt->fetch(PDO::FETCH_ASSOC);
            if (!$table) {
                $errorMessage = 'No available table for the selected party size.';
            } else {
                // Check if table is already reserved at that time
                $stmt = $conn->prepare('SELECT * FROM reservation WHERE Table_ID = :table_id AND Reservation_DateTime = :reservation_datetime');
                $stmt->bindParam(':table_id', $table['Table_ID']);
                $stmt->bindParam(':reservation_datetime', $reservation_datetime);
                $stmt->execute();
                if ($stmt->rowCount() > 0) {
                    $errorMessage = 'This table is already reserved for the selected time.';
                } else {
                    // Insert reservation
                    $stmt = $conn->prepare('INSERT INTO reservation (Customer_ID, Table_ID, Reservation_DateTime, Number_Of_People, Special_Requests) VALUES (:customer_id, :table_id, :reservation_datetime, :num_people, :special_requests)');
                    $stmt->bindParam(':customer_id', $customer_id);
                    $stmt->bindParam(':table_id', $table['Table_ID']);
                    $stmt->bindParam(':reservation_datetime', $reservation_datetime);
                    $stmt->bindParam(':num_people', $number_of_people);
                    $stmt->bindParam(':special_requests', $special_requests);
                    $stmt->execute();
                    $successMessage = 'Your reservation has been submitted successfully. We\'ll confirm your booking within 15 minutes.';
                }
            }
        } catch (PDOException $e) {
            $errorMessage = 'Error: ' . $e->getMessage();
        }
    }
}

// After reservation logic, fetch reservations for this phone number (if available)
$reservationList = [];
if (!empty($phone)) {
    $stmt = $conn->prepare('SELECT r.*, t.Location, t.Capacity FROM reservation r JOIN table_info t ON r.Table_ID = t.Table_ID JOIN customer c ON r.Customer_ID = c.Customer_ID WHERE c.Phone = :phone ORDER BY r.Reservation_DateTime DESC');
    $stmt->bindParam(':phone', $phone);
    $stmt->execute();
    $reservationList = $stmt->fetchAll(PDO::FETCH_ASSOC);
}
?>
<!DOCTYPE html>
<html lang="en">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Reservation | COSCA Restaurant</title>
    <link rel="icon" type="image/webp" href="../assets/logo.webp">
    <link href="https://fonts.googleapis.com/css2?family=Poppins:wght@300;400;500;600;700;800&display=swap" rel="stylesheet">
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.0/css/all.min.css">
    <link rel="stylesheet" href="global.css">
    <link rel="stylesheet" href="reservation_form.css">
</head>

<body>
    <!-- Animated background particles -->
    <div class="bg-particles" id="particles"></div>

    <div class="container">
        <div class="form-container">
            <!-- Progress bar -->
            <div class="progress-bar">
                <div class="progress-fill" id="progressFill"></div>
            </div>

            <!-- Step indicator -->
            <div class="step-indicator">
                <div class="step active" data-step="1">1</div>
                <div class="step" data-step="2">2</div>
                <div class="step" data-step="3">3</div>
                <div class="step" data-step="4">4</div>
            </div>

            <!-- Success/Error Messages -->
            <div id="successAlert" class="alert alert-success" style="display: <?= $successMessage ? 'flex' : 'none' ?>;">
                <i class="fas fa-check-circle alert-icon"></i>
                <div>
                    <strong>Success!</strong> <?= htmlspecialchars($successMessage) ?>
                </div>
            </div>
            <div id="errorAlert" class="alert alert-error" style="display: <?= $errorMessage ? 'flex' : 'none' ?>;">
                <i class="fas fa-exclamation-triangle alert-icon"></i>
                <div>
                    <strong>Error!</strong> <span id="errorMessage"><?= htmlspecialchars($errorMessage) ?></span>
                </div>
            </div>

            <form id="reservationForm" class="reservation-form" method="POST">
                <div class="form-grid">
                    <div class="form-row">
                        <div class="form-group">
                            <label for="customer_name"><span class="required">*</span> Full Name</label>
                            <div class="input-container">
                                <input type="text" id="customer_name" name="customer_name" required placeholder=" ">
                                <div class="floating-placeholder">Enter your full name</div>
                                <i class="fas fa-user input-icon"></i>
                            </div>
                        </div>
                        <div class="form-group">
                            <label for="phone"><span class="required">*</span> Phone Number</label>
                            <div class="input-container">
                                <input type="tel" id="phone" name="phone" required placeholder=" ">
                                <div class="floating-placeholder">+63 9XX XXX XXXX</div>
                                <i class="fas fa-phone input-icon"></i>
                            </div>
                        </div>
                    </div>

                    <div class="form-row">
                        <div class="form-group">
                            <label for="reservation_date"><span class="required">*</span> Reservation Date</label>
                            <div class="input-container">
                                <input type="date" id="reservation_date" name="reservation_date" required>
                                <i class="fas fa-calendar input-icon"></i>
                            </div>
                        </div>
                        <div class="form-group">
                            <label for="number_of_people"><span class="required">*</span> Party Size</label>
                            <div class="input-container">
                                <select id="number_of_people" name="number_of_people" required>
                                    <option value="">Select party size</option>
                                    <option value="1">1 Person</option>
                                    <option value="2">2 People</option>
                                    <option value="3">3 People</option>
                                    <option value="4">4 People</option>
                                    <option value="5">5 People</option>
                                    <option value="6">6 People</option>
                                    <option value="7">7 People</option>
                                    <option value="8">8 People</option>
                                    <option value="9">9+ People (Call for arrangement)</option>
                                </select>
                                <i class="fas fa-users input-icon"></i>
                            </div>
                        </div>
                    </div>

                    <div class="form-group">
                        <label for="reservation_time"><span class="required">*</span> Preferred Time</label>
                        <div class="time-slots" id="timeSlots">
                            <div class="time-slot" data-time="11:00">11:00 AM</div>
                            <div class="time-slot" data-time="11:30">11:30 AM</div>
                            <div class="time-slot" data-time="12:00">12:00 PM</div>
                            <div class="time-slot" data-time="12:30">12:30 PM</div>
                            <div class="time-slot" data-time="13:00">1:00 PM</div>
                            <div class="time-slot" data-time="13:30">1:30 PM</div>
                            <div class="time-slot" data-time="14:00">2:00 PM</div>
                            <div class="time-slot" data-time="18:00">6:00 PM</div>
                            <div class="time-slot" data-time="18:30">6:30 PM</div>
                            <div class="time-slot" data-time="19:00">7:00 PM</div>
                            <div class="time-slot" data-time="19:30">7:30 PM</div>
                            <div class="time-slot" data-time="20:00">8:00 PM</div>
                            <div class="time-slot" data-time="20:30">8:30 PM</div>
                            <div class="time-slot" data-time="21:00">9:00 PM</div>
                        </div>
                        <input type="hidden" id="reservation_time" name="reservation_time" required>
                    </div>

                    <div class="form-group">
                        <label for="special_requests">Special Requests & Dietary Restrictions</label>
                        <div class="input-container">
                            <textarea id="special_requests" name="special_requests" placeholder="Anniversary celebration, dietary restrictions, accessibility needs, etc."></textarea>
                        </div>
                    </div>
                </div>

                <button type="submit" class="submit-btn" id="submitBtn">
                    <i class="fas fa-utensils"></i> Complete Reservation
                </button>
            </form>
        </div>
    </div>
    <?php if (!empty($reservationList)): ?>
        <div class="reservation-list-section">
            <h3>Your Reservations</h3>
            <div class="reservation-list">
                <?php foreach ($reservationList as $res): ?>
                    <div class="reservation-card">
                        <div class="res-date-time">
                            <span class="res-date"><i class="fas fa-calendar"></i> <?= date('M d, Y', strtotime($res['Reservation_DateTime'])) ?></span>
                            <span class="res-time"><i class="fas fa-clock"></i> <?= date('h:i A', strtotime($res['Reservation_DateTime'])) ?></span>
                        </div>
                        <div class="res-table"><i class="fas fa-chair"></i> Table: <?= htmlspecialchars($res['Location']) ?> (<?= $res['Capacity'] ?> seats)</div>
                        <div class="res-party"><i class="fas fa-users"></i> Party Size: <?= $res['Number_Of_People'] ?></div>
                        <?php if (!empty($res['Special_Requests'])): ?>
                            <div class="res-requests"><i class="fas fa-sticky-note"></i> <?= htmlspecialchars($res['Special_Requests']) ?></div>
                        <?php endif; ?>
                    </div>
                <?php endforeach; ?>
            </div>
        </div>
        <style>
            .reservation-list-section {
                max-width: 600px;
                margin: 40px auto 0 auto;
                background: #fff;
                border-radius: 16px;
                box-shadow: 0 2px 12px rgba(0, 0, 0, 0.08);
                padding: 32px 24px;
            }

            .reservation-list {
                display: flex;
                flex-direction: column;
                gap: 18px;
            }

            .reservation-card {
                border: 1px solid #e0e0e0;
                border-radius: 12px;
                padding: 18px 20px;
                background: #f9fafb;
                box-shadow: 0 1px 4px rgba(0, 0, 0, 0.03);
                display: flex;
                flex-direction: column;
                gap: 8px;
            }

            .res-date-time {
                display: flex;
                gap: 18px;
                font-weight: 500;
                color: #03733F;
            }

            .res-table,
            .res-party,
            .res-requests {
                color: #333;
                font-size: 1em;
                margin-left: 2px;
            }

            .reservation-card i {
                color: #F28F16;
                margin-right: 6px;
            }
        </style>
    <?php endif; ?>
    <script>
        // Initialize particles
        function createParticles() {
            const particlesContainer = document.getElementById('particles');
            const particleCount = 20;

            for (let i = 0; i < particleCount; i++) {
                const particle = document.createElement('div');
                particle.className = 'particle';
                particle.style.left = Math.random() * 100 + '%';
                particle.style.top = Math.random() * 100 + '%';
                particle.style.animationDelay = Math.random() * 6 + 's';
                particle.style.animationDuration = (Math.random() * 3 + 4) + 's';
                particlesContainer.appendChild(particle);
            }
        }

        // Progress tracking
        function updateProgress() {
            const form = document.getElementById('reservationForm');
            const inputs = form.querySelectorAll('input[required], select[required]');
            const filledInputs = Array.from(inputs).filter(input => input.value.trim() !== '');
            const progress = (filledInputs.length / inputs.length) * 100;

            document.getElementById('progressFill').style.width = progress + '%';

            // Update step indicator
            const steps = document.querySelectorAll('.step');
            const currentStep = Math.ceil(progress / 25);

            steps.forEach((step, index) => {
                if (index < currentStep) {
                    step.classList.add('completed');
                    step.classList.remove('active');
                } else if (index === currentStep) {
                    step.classList.add('active');
                    step.classList.remove('completed');
                } else {
                    step.classList.remove('active', 'completed');
                }
            });
        }

        // Time slot selection (continuing from where it was cut off)
        function initTimeSlots() {
            const timeSlots = document.querySelectorAll('.time-slot');
            const hiddenInput = document.getElementById('reservation_time');

            timeSlots.forEach(slot => {
                slot.addEventListener('click', function() {
                    if (this.classList.contains('unavailable')) return;

                    timeSlots.forEach(s => s.classList.remove('selected'));
                    this.classList.add('selected');
                    hiddenInput.value = this.dataset.time;
                    updateProgress();
                });
            });
        }

        // Form validation
        function validateForm() {
            const form = document.getElementById('reservationForm');
            const requiredFields = form.querySelectorAll('input[required], select[required]');
            let isValid = true;
            let errorMessage = '';

            requiredFields.forEach(field => {
                if (!field.value.trim()) {
                    isValid = false;
                    field.style.borderColor = '#dc3545';
                    field.parentElement.style.animation = 'shake 0.5s ease-in-out';
                }
            });

            // Validate phone number format
            const phone = document.getElementById('phone');
            const phonePattern = /^(\+63|0)?9\d{9}$/;
            if (phone.value && !phonePattern.test(phone.value.replace(/\s/g, ''))) {
                isValid = false;
                errorMessage = 'Please enter a valid Philippine phone number';
                phone.style.borderColor = '#dc3545';
            }

            // Validate date (must be today or future)
            const dateInput = document.getElementById('reservation_date');
            const selectedDate = new Date(dateInput.value);
            const today = new Date();
            today.setHours(0, 0, 0, 0);

            if (selectedDate < today) {
                isValid = false;
                errorMessage = 'Please select a current or future date';
                dateInput.style.borderColor = '#dc3545';
            }

            // Validate time selection
            const timeInput = document.getElementById('reservation_time');
            if (!timeInput.value) {
                isValid = false;
                errorMessage = 'Please select a time slot';
            }

            return {
                isValid,
                errorMessage
            };
        }

        // Show alerts
        function showAlert(type, message = '') {
            const successAlert = document.getElementById('successAlert');
            const errorAlert = document.getElementById('errorAlert');

            if (type === 'success') {
                successAlert.style.display = 'flex';
                errorAlert.style.display = 'none';
                successAlert.scrollIntoView({
                    behavior: 'smooth'
                });
            } else {
                errorAlert.style.display = 'flex';
                successAlert.style.display = 'none';
                if (message) {
                    document.getElementById('errorMessage').textContent = message;
                }
                errorAlert.scrollIntoView({
                    behavior: 'smooth'
                });
            }
        }

        // Form submission
        function handleFormSubmit(e) {
            e.preventDefault();

            const validation = validateForm();
            if (!validation.isValid) {
                showAlert('error', validation.errorMessage || 'Please fill in all required fields correctly');
                return;
            }

            const submitBtn = document.getElementById('submitBtn');
            const originalText = submitBtn.innerHTML;

            // Show loading state
            submitBtn.innerHTML = '<div class="loading-spinner"></div>Submitting...';
            submitBtn.disabled = true;

            // Simulate form submission (replace with actual AJAX call)
            setTimeout(() => {
                // Here you would normally send the data to your server
                // For demonstration, we'll just show success
                showAlert('success');

                // Reset form
                document.getElementById('reservationForm').reset();
                document.querySelectorAll('.time-slot').forEach(s => s.classList.remove('selected'));
                updateProgress();

                // Reset button
                submitBtn.innerHTML = originalText;
                submitBtn.disabled = false;
            }, 2000);
        }

        // Set minimum date to today
        function setMinDate() {
            const dateInput = document.getElementById('reservation_date');
            const today = new Date();
            const todayString = today.toISOString().split('T')[0];
            dateInput.min = todayString;
        }

        // Add shake animation for validation errors
        function addShakeAnimation() {
            const style = document.createElement('style');
            style.textContent = `
                @keyframes shake {
                    0%, 100% { transform: translateX(0); }
                    25% { transform: translateX(-5px); }
                    75% { transform: translateX(5px); }
                }
            `;
            document.head.appendChild(style);
        }

        // Initialize everything when DOM is loaded
        document.addEventListener('DOMContentLoaded', function() {
            createParticles();
            initTimeSlots();
            setMinDate();
            addShakeAnimation();

            // Add event listeners
            document.getElementById('reservationForm').addEventListener('submit', handleFormSubmit);

            // Add input event listeners for progress tracking
            const inputs = document.querySelectorAll('input, select, textarea');
            inputs.forEach(input => {
                input.addEventListener('input', updateProgress);
                input.addEventListener('change', updateProgress);

                // Remove error styling on input
                input.addEventListener('input', function() {
                    this.style.borderColor = '';
                    this.parentElement.style.animation = '';
                });
            });

            // Phone number formatting
            document.getElementById('phone').addEventListener('input', function() {
                let value = this.value.replace(/\D/g, '');
                if (value.startsWith('63')) {
                    value = '+' + value;
                } else if (value.startsWith('9')) {
                    value = '+63' + value;
                }
                this.value = value;
            });

            // Auto-hide alerts after 5 seconds
            setTimeout(() => {
                document.getElementById('successAlert').style.display = 'none';
                document.getElementById('errorAlert').style.display = 'none';
            }, 5000);
        });

        // Close alerts when clicked
        document.addEventListener('click', function(e) {
            if (e.target.closest('.alert')) {
                e.target.closest('.alert').style.display = 'none';
            }
        });
    </script>
</body>

</html>
<?php
class ReservationsSection
{
    private $conn;
    private $userId;
    private $isLoggedIn;
    
    public function __construct($conn, $userId)
    {
        $this->conn = $conn;
        $this->userId = $userId;
        $this->isLoggedIn = !empty($userId);
    }
    
    public function render()
    {
        ob_start();
        $conn = $this->conn;
        $user_id = $this->userId;
        
        // Handle form submissions
        $this->handleFormSubmissions();
        
        // Check if user is logged in
        if (!$this->isLoggedIn) {
            return $this->renderGuestForm();
        }
        // Get customer info
        $customer_id = null;
        $customer_exists = false;
        $customer_info = [];
        $profile_complete = false;
        if ($user_id) {
            $stmt = $conn->prepare("SELECT * FROM customer WHERE User_ID = :user_id");
            $stmt->bindParam(':user_id', $user_id, PDO::PARAM_INT);
            $stmt->execute();
            if ($row = $stmt->fetch(PDO::FETCH_ASSOC)) {
                $customer_id = $row['Customer_ID'];
                $customer_exists = true;
                $customer_info = $row;
                $profile_complete = !empty($row['First_Name']) && !empty($row['Last_Name']) && !empty($row['Phone']) && !empty($row['Email']);
            }
        }
        // Get available tables (use Image_Path and Capacity)
        $tables = [];
        $stmt = $conn->prepare("SELECT Table_ID, Capacity, Status, Image_Path FROM table_info WHERE Status = 'Available' ORDER BY Table_ID");
        $stmt->execute();
        $tables = $stmt->fetchAll(PDO::FETCH_ASSOC);
        // Get user's reservations
        $reservations = [];
        if ($customer_id) {
            $stmt = $conn->prepare("SELECT r.*, t.Capacity 
                FROM reservation r
                JOIN table_info t ON r.Table_ID = t.Table_ID
                WHERE r.Customer_ID = :customer_id
                ORDER BY r.Reservation_DateTime DESC");
            $stmt->bindParam(':customer_id', $customer_id, PDO::PARAM_INT);
            $stmt->execute();
            $reservations = $stmt->fetchAll(PDO::FETCH_ASSOC);
        }
?>
<title>Reservation Form | SYLAB BISTRO</title>
<link rel="icon" type="image/webp" href="../assets/logo.webp" />
        <link rel="stylesheet" href="../assets/css/reservation.css">
        <div class="reservation-container enhanced-bg" style="max-width: 900px; margin: 0 auto;">
            <!-- Removed redundant customer info form; enforce profile completion instead -->
            <div class="menu-card enhanced-card">
                <h3 class="card-title">🍽️ Make a Reservation</h3>
                <form method="post" action="" class="reservation-form">
                    <div class="table-selection">
                        <label for="table_id">Choose Your Table</label>
                        <div class="table-grid">
                            <?php foreach ($tables as $table): ?>
                                <div class="table-option" data-table-id="<?= $table['Table_ID'] ?>">
                                    <div class="table-image">
                                        <img src="<?= !empty($table['Image_Path']) ? ('../' . htmlspecialchars($table['Image_Path'])) : '../assets/images/bookingTableDisplay.png' ?>" alt="Table <?= $table['Table_ID'] ?>" style="width: 100%; height: 120px; object-fit: cover; border-radius: 8px;">
                                    </div>
                                    <div class="table-info">
                                        <h5>Table #<?= $table['Table_ID'] ?></h5>
                                        <span class="capacity">👥 <?= $table['Capacity'] ?> seats</span>
                                    </div>
                                    <input type="radio" name="table_id" value="<?= $table['Table_ID'] ?>" required <?= !$profile_complete ? 'disabled' : '' ?> >
                                </div>
                            <?php endforeach; ?>
                        </div>
                    </div>
                    
                    <div class="form-row">
                        <div class="form-group">
                            <label for="reservation_date">Date</label>
                            <input type="date" id="reservation_date" name="reservation_date" min="<?= date('Y-m-d') ?>" required <?= !$profile_complete ? 'disabled' : '' ?> >
                        </div>
                        <div class="form-group">
                            <label for="reservation_time">Time</label>
                            <input type="time" id="reservation_time" name="reservation_time" min="10:00" max="22:00" required <?= !$profile_complete ? 'disabled' : '' ?> >
                            <small>Restaurant hours: 10:00 AM - 10:00 PM</small>
                        </div>
                    </div>
                    
                    <div class="form-row">
                        <div class="form-group">
                            <label for="number_of_people">Number of People</label>
                            <input type="number" id="number_of_people" name="number_of_people" min="1" max="20" required <?= !$profile_complete ? 'disabled' : '' ?> >
                        </div>
                        <div class="form-group">
                            <label for="special_requests">Special Requests (Optional)</label>
                            <textarea id="special_requests" name="special_requests" rows="3" placeholder="Birthday celebration, dietary restrictions, etc." <?= !$profile_complete ? 'disabled' : '' ?> ></textarea>
                        </div>
                    </div>
                    
                    <button type="submit" name="make_reservation" class="menu-btn reservation-btn" <?= !$profile_complete ? '' : '' ?>>
                        🎯 Make Reservation
                    </button>
                </form>
            </div>
            <hr class="section-divider" />
            <div class="menu-card enhanced-card">
                <h3 class="card-title">My Reservations</h3>
                <?php if (empty($reservations)): ?>
                    <p class="info-text">You don't have any reservations yet.</p>
                <?php else: ?>
                    <div class="menu-table">
                        <table>
                            <thead>
                                <tr>
                                    <th>Reservation ID</th>
                                    <th>Date & Time</th>
                                    <th>Table</th>
                                    <th>Number of People</th>
                                    <th>Actions</th>
                                </tr>
                            </thead>
                            <tbody>
                                <?php foreach ($reservations as $reservation):
                                    $reservation_date = new \DateTime($reservation['Reservation_DateTime']);
                                    $is_upcoming = $reservation_date > new \DateTime();
                                ?>
                                    <tr>
                                        <td><span class="reservation-id">#<?= $reservation['Reservation_ID'] ?></span></td>
                                        <td>
                                            <?= date('M d, Y - h:i A', strtotime($reservation['Reservation_DateTime'])) ?>
                                            <?php if ($is_upcoming): ?>
                                                <span class="status-badge status-upcoming">Upcoming</span>
                                            <?php endif; ?>
                                        </td>
                                        <td>Table #<?= $reservation['Table_ID'] ?></td>
                                        <td><?= $reservation['Number_Of_People'] ?></td>
                                        <td>
                                            <?php if ($is_upcoming): ?>
                                                <form method="post" action="" style="display: inline;">
                                                    <input type="hidden" name="reservation_id" value="<?= $reservation['Reservation_ID'] ?>">
                                                    <button type="submit" name="cancel_reservation" class="menu-btn btn-danger" onclick="return confirm('Are you sure you want to cancel this reservation?')">Cancel</button>
                                                </form>
                                            <?php else: ?>
                                                <span style="color: #888; font-size: 0.875rem;">Completed</span>
                                            <?php endif; ?>
                                        </td>
                                    </tr>
                                <?php endforeach; ?>
                            </tbody>
                        </table>
                    </div>
                <?php endif; ?>
            </div>
        </div>
        <!-- Profile required modal -->
        <div id="profileRequiredModal" class="modal" style="display:none;">
            <div class="modal-content">
                <span class="close-btn" onclick="document.getElementById('profileRequiredModal').style.display='none'">&times;</span>
                <div class="modal-header">
                    <h2>Complete Your Profile</h2>
                </div>
                <div class="modal-body">
                    <p>Before making a reservation, please complete your profile with your name, phone, and email in the Profile section.</p>
                </div>
                <div class="modal-footer">
                    <button type="button" class="btn btn-outline" onclick="document.getElementById('profileRequiredModal').style.display='none'">Close</button>
                    <button type="button" class="btn btn-primary" onclick="(function(){ const item = document.querySelector('.sidebar-menu li[data-section=\'profile\']'); if (item) item.click(); })()">Go to Profile</button>
                </div>
            </div>
        </div>
        <style>
            /* Enhanced Styling with Color Palette */
            body {  
        background: linear-gradient(135deg, rgba(3, 89, 49, 0.9), rgba(12, 153, 111, 0.9)), url('../images/bistro Banner.png');
    }
                                    .table-grid {
                display: grid;
                grid-template-columns: repeat(auto-fit, minmax(200px, 1fr));
                gap: 1rem;
                margin: 1rem 0;
            }
            
            .table-option {
                border: 2px solid #D2D9D8;
                border-radius: 12px;
                padding: 1rem;
                cursor: pointer;
                transition: all 0.3s ease;
                position: relative;
                background: white;
            }
            
            .table-option:hover {
                border-color: #03733F;
                box-shadow: 0 4px 12px rgba(3, 115, 63, 0.15);
                transform: translateY(-2px);
            }
            
            .table-option.selected {
                border-color: #F28F16;
                background: rgba(242, 143, 22, 0.05);
            }
            
            .table-info h5 {
                color: #03733F;
                margin: 0.5rem 0;
                font-size: 1.1rem;
            }
            
            .table-info p {
                color: #035931;
                margin: 0.25rem 0;
                font-size: 0.9rem;
            }
            
            .capacity {
                background: #F2BF27;
                color: #035931;
                padding: 0.25rem 0.5rem;
                border-radius: 12px;
                font-size: 0.8rem;
                font-weight: 600;
            }
            
            .table-option input[type="radio"] {
                position: absolute;
                top: 10px;
                right: 10px;
                transform: scale(1.2);
            }
            
            .reservation-btn {
                background: linear-gradient(135deg, #03733F, #F28F16);
                color: white;
                border: none;
                padding: 1rem 2rem;
                border-radius: 25px;
                font-size: 1.1rem;
                font-weight: 600;
                cursor: pointer;
                transition: all 0.3s ease;
                margin: 2rem auto;
                display: block;
                text-align: center;
                min-width: 250px;
            }
            
            .reservation-btn:hover {
                transform: translateY(-2px);
                box-shadow: 0 8px 25px rgba(3, 115, 63, 0.25);
            }
            
            .reservation-form textarea {
                width: 100%;
                padding: 0.75rem;
                border: 1px solid #D2D9D8;
                border-radius: 8px;
                font-family: inherit;
                resize: vertical;
            }
            
            .reservation-form textarea:focus {
                outline: none;
                border-color: #03733F;
                box-shadow: 0 0 0 3px rgba(3, 115, 63, 0.1);
            }
            
            /* Enhanced card styling */
            .card-title {
                color: #03733F;
                font-size: 1.4rem;
                font-weight: 600;
                text-align: center;
                margin-bottom: 1.5rem;
                padding-bottom: 0.5rem;
                border-bottom: 2px solid #F2BF27;
            }
            
            /* Status badges with color palette */
            .status-upcoming {
                background-color: rgba(242, 191, 39, 0.2);
                color: #F2BF27;
                font-weight: 600;
            }
            
            .btn-danger {
                background: #F28F16;
                color: white;
                border: none;
                padding: 0.5rem 1rem;
                border-radius: 6px;
                font-size: 0.9rem;
                font-weight: 500;
                cursor: pointer;
                transition: all 0.3s ease;
            }
            
            .btn-danger:hover {
                background: #035931;
                transform: translateY(-1px);
            }
            
            /* Enhanced table styling */
            .menu-table table {
                border-collapse: collapse;
                width: 100%;
                margin-top: 1rem;
                border-radius: 8px;
                overflow: hidden;
                box-shadow: 0 2px 8px rgba(3, 115, 63, 0.1);
            }
            
            .menu-table th {
                background: #03733F;
                color: white;
                padding: 1rem;
                text-align: left;
                font-weight: 600;
            }
            
            .menu-table td {
                padding: 0.75rem 1rem;
                border-bottom: 1px solid #D2D9D8;
            }
            
            .menu-table tr:hover {
                background: rgba(242, 191, 39, 0.05);
            }
            
            .reservation-id {
                color: #F28F16;
                font-weight: 600;
                background: rgba(242, 143, 22, 0.1);
                padding: 0.25rem 0.5rem;
                border-radius: 6px;
            }
        </style>
        
        <script>
            document.addEventListener('DOMContentLoaded', function() {
                // Table selection interactivity
                document.querySelectorAll('.table-option').forEach(option => {
                    option.addEventListener('click', function() {
                        // Only if not disabled
                        if (!this.querySelector('input[type="radio"]').disabled) {
                            document.querySelectorAll('.table-option').forEach(opt => opt.classList.remove('selected'));
                            this.classList.add('selected');
                            this.querySelector('input[type="radio"]').checked = true;
                            
                            // Set max people based on table capacity
                            const capacity = this.querySelector('.capacity').textContent.match(/\d+/);
                            if (capacity) {
                                const peopleInput = document.getElementById('number_of_people');
                                if (peopleInput) {
                                    peopleInput.max = capacity[0];
                                    peopleInput.setAttribute('placeholder', `Max ${capacity[0]} people`);
                                }
                            }
                        }
                    });
                });

                // If profile incomplete, intercept reservation submit and show modal
                const makeBtn = document.querySelector('button[name="make_reservation"]');
                if (makeBtn) {
                    makeBtn.addEventListener('click', function(e) {
                        const disabledField = document.querySelector('.reservation-form input:disabled, .reservation-form textarea:disabled');
                        if (disabledField) {
                            e.preventDefault();
                            const modal = document.getElementById('profileRequiredModal');
                            if (modal) modal.style.display = 'block';
                        }
                    });
                }
            });
        </script>
<?php
        return ob_get_clean();
    }
    
    private function handleFormSubmissions()
    {
        if ($_SERVER['REQUEST_METHOD'] === 'POST') {
            // Handle guest reservation submission
            if (isset($_POST['guest_reservation']) && !$this->isLoggedIn) {
                // Store form data in session for after login
                $_SESSION['pending_reservation'] = [
                    'name' => $_POST['guest_name'] ?? '',
                    'email' => $_POST['guest_email'] ?? '',
                    'phone' => $_POST['guest_phone'] ?? '',
                    'table_id' => $_POST['table_id'] ?? '',
                    'date' => $_POST['reservation_date'] ?? '',
                    'time' => $_POST['reservation_time'] ?? '',
                    'people' => $_POST['number_of_people'] ?? '',
                    'requests' => $_POST['special_requests'] ?? ''
                ];
                
                // Redirect to registration/login
                echo "<script>
                    alert('Please create an account or login to complete your reservation.');
                    window.location.href = 'view/signuppage.php?redirect=reservations';
                </script>";
                return;
            }
            
            // Handle authenticated reservation submission
            if (isset($_POST['make_reservation']) && $this->isLoggedIn) {
                $this->processReservation();
            }
            
            // Handle customer info save/update
            if (isset($_POST['save_customer_info']) && $this->isLoggedIn) {
                $this->saveCustomerInfo();
            }
            
            // Handle reservation cancellation
            if (isset($_POST['cancel_reservation']) && $this->isLoggedIn) {
                $this->cancelReservation();
            }
        }
    }
    
    private function processReservation()
    {
        try {
            $customer_id = $this->getOrCreateCustomer();
            
            $table_id = $_POST['table_id'];
            $date = $_POST['reservation_date'];
            $time = $_POST['reservation_time'];
            $people = $_POST['number_of_people'];
            $requests = $_POST['special_requests'] ?? '';
            
            $datetime = $date . ' ' . $time . ':00';
            
            // Check table availability
            $stmt = $this->conn->prepare("SELECT * FROM reservation WHERE Table_ID = ? AND Reservation_DateTime = ?");
            $stmt->execute([$table_id, $datetime]);
            
            if ($stmt->rowCount() > 0) {
                echo "<script>alert('This table is already reserved for the selected time.');</script>";
                return;
            }
            
            // Insert reservation with pending status for staff approval
            $stmt = $this->conn->prepare("INSERT INTO reservation (Customer_ID, Table_ID, Reservation_DateTime, Number_Of_People, Special_Requests, Status) VALUES (?, ?, ?, ?, ?, 'Pending')");
            $stmt->execute([$customer_id, $table_id, $datetime, $people, $requests]);
            
            echo "<script>alert('Your reservation has been submitted and is pending staff approval. You will be notified once confirmed.');</script>";
            
        } catch (Exception $e) {
            echo "<script>alert('Error processing reservation: " . $e->getMessage() . "');</script>";
        }
    }
    
    private function getOrCreateCustomer()
    {
        $stmt = $this->conn->prepare("SELECT Customer_ID FROM customer WHERE User_ID = ?");
        $stmt->execute([$this->userId]);
        $result = $stmt->fetch();
        
        if ($result) {
            return $result['Customer_ID'];
        }
        
        // Create new customer record
        $stmt = $this->conn->prepare("INSERT INTO customer (User_ID, First_Name, Last_Name, Phone, Email) VALUES (?, ?, ?, ?, ?)");
        $stmt->execute([
            $this->userId,
            $_POST['first_name'] ?? '',
            $_POST['last_name'] ?? '',
            $_POST['phone'] ?? '',
            $_POST['email'] ?? ''
        ]);
        
        return $this->conn->lastInsertId();
    }
    
    private function saveCustomerInfo()
    {
        try {
            $stmt = $this->conn->prepare("SELECT Customer_ID FROM customer WHERE User_ID = ?");
            $stmt->execute([$this->userId]);
            $customer = $stmt->fetch();
            
            if ($customer) {
                // Update existing customer
                $stmt = $this->conn->prepare("UPDATE customer SET First_Name = ?, Last_Name = ?, Phone = ?, Email = ? WHERE User_ID = ?");
                $stmt->execute([
                    $_POST['first_name'],
                    $_POST['last_name'],
                    $_POST['phone'],
                    $_POST['email'],
                    $this->userId
                ]);
            } else {
                // Create new customer
                $stmt = $this->conn->prepare("INSERT INTO customer (User_ID, First_Name, Last_Name, Phone, Email) VALUES (?, ?, ?, ?, ?)");
                $stmt->execute([
                    $this->userId,
                    $_POST['first_name'],
                    $_POST['last_name'],
                    $_POST['phone'],
                    $_POST['email']
                ]);
            }
            
            echo "<script>alert('Customer information saved successfully!');</script>";
            
        } catch (Exception $e) {
            echo "<script>alert('Error saving information: " . $e->getMessage() . "');</script>";
        }
    }
    
    private function cancelReservation()
    {
        try {
            $reservation_id = $_POST['reservation_id'];
            $stmt = $this->conn->prepare("DELETE FROM reservation WHERE Reservation_ID = ? AND Customer_ID IN (SELECT Customer_ID FROM customer WHERE User_ID = ?)");
            $stmt->execute([$reservation_id, $this->userId]);
            
            echo "<script>alert('Reservation cancelled successfully!');</script>";
            
        } catch (Exception $e) {
            echo "<script>alert('Error cancelling reservation: " . $e->getMessage() . "');</script>";
        }
    }
    
    private function renderGuestForm()
    {
        // Get available tables for guest preview
        $stmt = $this->conn->prepare("SELECT * FROM table_info WHERE Status = 'Available' ORDER BY Table_ID");
        $stmt->execute();
        $tables = $stmt->fetchAll(PDO::FETCH_ASSOC);
        
        ob_start();
        ?>
        <title>Reservation Form | SKYLAB BISTRO</title>
        <link rel="icon" type="image/webp" href="../assets/logo.webp" />
        <link rel="stylesheet" href="../assets/css/reservation.css">
        
        <div class="reservation-container enhanced-bg" style="max-width: 900px; margin: 0 auto;">
            <div class="menu-card enhanced-card">
                <h3 class="card-title">🍽️ Make a Reservation</h3>
                <p class="info-text" style="text-align: center; color: #035931; font-size: 1.1rem; margin-bottom: 2rem;">
                    Welcome to SKYLAB BISTRO! Please fill out your reservation details below.
                    <br><strong>Note:</strong> You'll need to create an account or login to complete your reservation.
                </p>
                
                <form method="post" action="" class="reservation-form guest-form">
                    <div class="guest-info-section">
                        <h4 style="color: #03733F; margin-bottom: 1.5rem; text-align: center;">👤 Your Information</h4>
                        <div class="form-row">
                            <div class="form-group">
                                <label for="guest_name">Full Name</label>
                                <input type="text" id="guest_name" name="guest_name" required>
                            </div>
                            <div class="form-group">
                                <label for="guest_email">Email Address</label>
                                <input type="email" id="guest_email" name="guest_email" required>
                            </div>
                        </div>
                        <div class="form-row">
                            <div class="form-group">
                                <label for="guest_phone">Phone Number</label>
                                <input type="tel" id="guest_phone" name="guest_phone" required>
                            </div>
                        </div>
                    </div>
                    
                    <hr class="section-divider" />
                    
                    <div class="reservation-details-section">
                        <h4 style="color: #03733F; margin-bottom: 1.5rem; text-align: center;">🏪 Reservation Details</h4>
                        <div class="table-selection">
                            <label for="table_id">Choose Your Table</label>
                            <div class="table-grid">
                                <?php foreach ($tables as $table): ?>
                                    <div class="table-option" data-table-id="<?= $table['Table_ID'] ?>">
                                        <div class="table-image">
                                            <img src="../assets/images/bookingTableDisplay.png" alt="Table <?= $table['Table_ID'] ?>" style="width: 100%; height: 120px; object-fit: cover; border-radius: 8px;">
                                        </div>
                                        <div class="table-info">
                                            <h5>Table #<?= $table['Table_ID'] ?></h5>
                                            <p><?= $table['Location'] ?></p>
                                            <span class="capacity">👥 <?= $table['Capacity'] ?> seats</span>
                                        </div>
                                        <input type="radio" name="table_id" value="<?= $table['Table_ID'] ?>" required>
                                    </div>
                                <?php endforeach; ?>
                            </div>
                        </div>
                        
                        <div class="form-row">
                            <div class="form-group">
                                <label for="reservation_date">Date</label>
                                <input type="date" id="reservation_date" name="reservation_date" min="<?= date('Y-m-d') ?>" required>
                            </div>
                            <div class="form-group">
                                <label for="reservation_time">Time</label>
                                <input type="time" id="reservation_time" name="reservation_time" min="10:00" max="22:00" required>
                                <small>Restaurant hours: 10:00 AM - 10:00 PM</small>
                            </div>
                        </div>
                        
                        <div class="form-row">
                            <div class="form-group">
                                <label for="number_of_people">Number of People</label>
                                <input type="number" id="number_of_people" name="number_of_people" min="1" max="20" required>
                            </div>
                            <div class="form-group">
                                <label for="special_requests">Special Requests (Optional)</label>
                                <textarea id="special_requests" name="special_requests" rows="3" placeholder="Birthday celebration, dietary restrictions, etc."></textarea>
                            </div>
                        </div>
                    </div>
                    
                    <button type="submit" name="guest_reservation" class="menu-btn reservation-btn">
                        🎯 Continue to Login/Registration
                    </button>
                </form>
            </div>
        </div>
        
        <style>
            .table-grid {
                display: grid;
                grid-template-columns: repeat(auto-fit, minmax(200px, 1fr));
                gap: 1rem;
                margin: 1rem 0;
            }
            
            .table-option {
                border: 2px solid #D2D9D8;
                border-radius: 12px;
                padding: 1rem;
                cursor: pointer;
                transition: all 0.3s ease;
                position: relative;
                background: white;
            }
            
            .table-option:hover {
                border-color: #03733F;
                box-shadow: 0 4px 12px rgba(3, 115, 63, 0.15);
                transform: translateY(-2px);
            }
            
            .table-option.selected {
                border-color: #F28F16;
                background: rgba(242, 143, 22, 0.05);
            }
            
            .table-info h5 {
                color: #03733F;
                margin: 0.5rem 0;
                font-size: 1.1rem;
            }
            
            .table-info p {
                color: #035931;
                margin: 0.25rem 0;
                font-size: 0.9rem;
            }
            
            .capacity {
                background: #F2BF27;
                color: #035931;
                padding: 0.25rem 0.5rem;
                border-radius: 12px;
                font-size: 0.8rem;
                font-weight: 600;
            }
            
            .table-option input[type="radio"] {
                position: absolute;
                top: 10px;
                right: 10px;
                transform: scale(1.2);
            }
            
            .reservation-btn {
                background: linear-gradient(135deg, #03733F, #F28F16);
                color: white;
                border: none;
                padding: 1rem 2rem;
                border-radius: 25px;
                font-size: 1.1rem;
                font-weight: 600;
                cursor: pointer;
                transition: all 0.3s ease;
                margin: 2rem auto;
                display: block;
                text-align: center;
                min-width: 250px;
            }
            
            .reservation-btn:hover {
                transform: translateY(-2px);
                box-shadow: 0 8px 25px rgba(3, 115, 63, 0.25);
            }
            
            .guest-form textarea {
                width: 100%;
                padding: 0.75rem;
                border: 1px solid #D2D9D8;
                border-radius: 8px;
                font-family: inherit;
                resize: vertical;
            }
            
            .guest-form textarea:focus {
                outline: none;
                border-color: #03733F;
                box-shadow: 0 0 0 3px rgba(3, 115, 63, 0.1);
            }
        </style>
        
        <script>
            // Table selection interactivity
            document.querySelectorAll('.table-option').forEach(option => {
                option.addEventListener('click', function() {
                    document.querySelectorAll('.table-option').forEach(opt => opt.classList.remove('selected'));
                    this.classList.add('selected');
                    this.querySelector('input[type="radio"]').checked = true;
                });
            });
        </script>
        
        <?php
        return ob_get_clean();
    }
}

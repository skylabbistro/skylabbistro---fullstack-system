<?php
// Set HTTP status code to 404
http_response_code(404);

// Start session to check user role
session_start();

// Include database connection for user validation
require_once '../config/databaseConnector.php';

// Determine navigation based on user session
$go_home_url = '../index.html';
$button_text = 'GO HOME';

// Check if user is logged in and validate session
if (isset($_SESSION['user_id']) && isset($_SESSION['role'])) {
    try {
        // Validate user session against database
        $user_id = $_SESSION['user_id'];
        $role = $_SESSION['role'];
        
        // Check if user exists and role is valid
        $check_user = $conn->prepare("SELECT Username, Role FROM users WHERE User_ID = :user_id AND Role = :role");
        $check_user->bindParam(':user_id', $user_id);
        $check_user->bindParam(':role', $role);
        $check_user->execute();
        
        $user_data = $check_user->fetch(PDO::FETCH_ASSOC);
        
        if ($user_data) {
            // Set appropriate navigation based on validated role
            switch ($user_data['Role']) {
                case 'user':
                    $go_home_url = '../view/user_dashboard.php';
                    $button_text = 'MY DASHBOARD';
                    break;
                case 'staff':
                    $go_home_url = '../staff_section/staff_dashboard.php';
                    $button_text = 'STAFF DASHBOARD';
                    break;
                case 'admin':
                    $go_home_url = '../view/admin_dashboard.php';
                    $button_text = 'ADMIN DASHBOARD';
                    break;
                default:
                    $go_home_url = '../index.html';
                    $button_text = 'GO HOME';
                    break;
            }
        } else {
            // Invalid session, clear it
            session_destroy();
            $go_home_url = '../index.html';
            $button_text = 'GO HOME';
        }
    } catch (PDOException $e) {
        // Database error, redirect to homepage
        error_log("404 Error Page - Database Error: " . $e->getMessage());
        $go_home_url = '../index.html';
        $button_text = 'GO HOME';
    }
} else {
    // Not logged in
    $go_home_url = '../index.html';
    $button_text = 'GO HOME';
}
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>404 - Page Not Found | SKYLAB BISTRO</title>
    <link rel="icon" type="image/webp" href="../assets/logo.webp">
    <link href="https://fonts.googleapis.com/css2?family=Poppins:wght@300;400;500;600;700&display=swap" rel="stylesheet">
    <style>
        * {
            margin: 0;
            padding: 0;
            box-sizing: border-box;
        }

        body {
            font-family: 'Poppins', sans-serif;
            background: #ffffff;
            min-height: 100vh;
            display: flex;
            align-items: center;
            justify-content: center;
            color: #333;
            line-height: 1.6;
        }

        .error-container {
            display: flex;
            max-width: 1000px;
            width: 90%;
            background: #ffffff;
            border-radius: 20px;
            box-shadow: 0 20px 60px rgba(0, 0, 0, 0.1);
            overflow: hidden;
            margin: 20px;
        }

        .visual-section {
            flex: 1;
            background: #f8f9fa;
            display: flex;
            align-items: center;
            justify-content: center;
            padding: 60px 40px;
            position: relative;
        }

        .disconnected-image {
            width: 400px;
            height: 400px;
            object-fit: contain;
            animation: float 3s ease-in-out infinite;
        }

        .content-section {
            flex: 1;
            padding: 80px 60px;
            display: flex;
            flex-direction: column;
            justify-content: center;
            background: #ffffff;
        }

        .error-code {
            font-size: 6rem;
            font-weight: 700;
            color: #03733F;
            margin-bottom: 10px;
            line-height: 1;
            text-shadow: 2px 2px 4px rgba(3, 115, 63, 0.1);
        }

        .error-title {
            font-size: 2.5rem;
            font-weight: 600;
            color: #035931;
            margin-bottom: 20px;
            line-height: 1.2;
        }

        .error-message {
            font-size: 1.1rem;
            color: #666;
            margin-bottom: 40px;
            max-width: 400px;
            line-height: 1.6;
        }

        .go-home-btn {
            display: inline-block;
            background: #03733F;
            color: #ffffff;
            padding: 15px 40px;
            border-radius: 50px;
            text-decoration: none;
            font-weight: 600;
            font-size: 1rem;
            text-transform: uppercase;
            letter-spacing: 1px;
            transition: all 0.3s ease;
            box-shadow: 0 8px 25px rgba(3, 115, 63, 0.3);
            border: none;
            cursor: pointer;
            align-self: flex-start;
        }

        .go-home-btn:hover {
            background: #035931;
            transform: translateY(-3px);
            box-shadow: 0 12px 35px rgba(3, 115, 63, 0.4);
        }

        .go-home-btn:active {
            transform: translateY(-1px);
        }

        /* Responsive Design */
        @media (max-width: 768px) {
            .error-container {
                flex-direction: column;
                width: 95%;
                margin: 10px;
            }

            .visual-section {
                padding: 40px 20px;
                order: 2;
            }

            .content-section {
                padding: 60px 40px;
                order: 1;
                text-align: center;
            }

            .disconnected-image {
                width: 120px;
                height: 120px;
            }

            .error-code {
                font-size: 4rem;
            }

            .error-title {
                font-size: 2rem;
            }

            .go-home-btn {
                align-self: center;
            }
        }

        @media (max-width: 480px) {
            .content-section {
                padding: 40px 30px;
            }

            .visual-section {
                padding: 30px 20px;
            }

            .error-code {
                font-size: 3.5rem;
            }

            .error-title {
                font-size: 1.8rem;
            }

            .error-message {
                font-size: 1rem;
            }
        }

        /* Animations */
        @keyframes float {
            0%, 100% { 
                transform: translateY(0px); 
            }
            50% { 
                transform: translateY(-10px); 
            }
        }

        @keyframes fadeInUp {
            from {
                opacity: 0;
                transform: translateY(30px);
            }
            to {
                opacity: 1;
                transform: translateY(0);
            }
        }

        .content-section > * {
            animation: fadeInUp 0.6s ease-out forwards;
        }

        .content-section > *:nth-child(1) { animation-delay: 0.1s; }
        .content-section > *:nth-child(2) { animation-delay: 0.2s; }
        .content-section > *:nth-child(3) { animation-delay: 0.3s; }
        .content-section > *:nth-child(4) { animation-delay: 0.4s; }
    </style>
</head>
<body>
    <div class="error-container">
        <!-- Left Side - Visual Metaphor -->
        <div class="visual-section">
            <div class="visual-circle">
                <img src="../assets/images/disconnected.png" alt="Disconnected" class="disconnected-image">
            </div>
        </div>

        <!-- Right Side - Error Message and Call to Action -->
        <div class="content-section">
            <div class="error-code">404</div>
            <h1 class="error-title">Page Not Found</h1>
            <p class="error-message">
                We're sorry, the page you requested could not be found. Please go back to your dashboard.
            </p>
            <a href="<?php echo htmlspecialchars($go_home_url); ?>" class="go-home-btn" id="dashboardBtn"><?php echo htmlspecialchars($button_text); ?></a>
        </div>
    </div>

    <script>
        document.addEventListener('DOMContentLoaded', function() {
            // Add click effect to the error code
            const errorCode = document.querySelector('.error-code');
            if (errorCode) {
                errorCode.addEventListener('click', function() {
                    this.style.transform = 'scale(1.05)';
                    setTimeout(() => {
                        this.style.transform = '';
                    }, 200);
                });
            }

            // Enhanced dashboard button functionality
            const dashboardBtn = document.getElementById('dashboardBtn');
            if (dashboardBtn) {
                dashboardBtn.addEventListener('click', function(e) {
                    e.preventDefault();
                    
                    // Add loading state
                    const originalText = this.textContent;
                    this.textContent = 'Loading...';
                    this.style.opacity = '0.7';
                    this.style.pointerEvents = 'none';
                    
                    // Navigate to the dashboard
                    setTimeout(() => {
                        window.location.href = this.href;
                    }, 500);
                });
            }

            // Add hover effect to the visual circle
            const visualCircle = document.querySelector('.visual-circle');
            if (visualCircle) {
                visualCircle.addEventListener('mouseenter', function() {
                    this.style.transform = 'scale(1.05)';
                    this.style.transition = 'transform 0.3s ease';
                });

                visualCircle.addEventListener('mouseleave', function() {
                    this.style.transform = 'scale(1)';
                });
            }

            // Debug logging
            console.log('Dashboard URL:', '<?php echo htmlspecialchars($go_home_url); ?>');
            console.log('Button Text:', '<?php echo htmlspecialchars($button_text); ?>');
        });
    </script>
</body>
</html>
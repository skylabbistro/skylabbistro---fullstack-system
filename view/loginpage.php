<?php
session_start();
require_once '../config/databaseConnector.php';

// Check if user is already logged in
if (isset($_SESSION['loggedin']) && $_SESSION['loggedin'] === true) {
    // Redirect based on role
    if ($_SESSION['role'] == 'admin') {
        header("Location: admin_dashboard.php");
        exit;
    } else {
        header("Location: user_dashboard.php");
        exit;
    }
}

// Check if form was submitted
if ($_SERVER["REQUEST_METHOD"] == "POST") {
    // Function to sanitize input data
    function sanitize_input($data)
    {
        $data = trim($data);
        $data = stripslashes($data);
        $data = htmlspecialchars($data);
        return $data;
    }

    // Get input values
    $username = sanitize_input($_POST['username']);
    $password = $_POST['password']; // Don't sanitize password as it may contain special characters

    // Validate input
    if (empty($username) || empty($password)) {
        $_SESSION['error'] = "Username and password are required";
    } else {
        try {
            // Prepare a statement to get user data
            $stmt = $conn->prepare("SELECT User_ID, Username, Password, Role FROM users WHERE Username = :username");
            $stmt->bindParam(':username', $username);
            $stmt->execute();

            // Fetch the user data
            $user = $stmt->fetch(PDO::FETCH_ASSOC);

            if ($user) {
                // Verify password
                if (password_verify($password, $user['Password'])) {
                    // Password is correct, set session variables
                    $_SESSION['loggedin'] = true;
                    $_SESSION['user_id'] = $user['User_ID'];
                    $_SESSION['username'] = $user['Username'];
                    $_SESSION['role'] = $user['Role'];

                    // Log successful login
                    $login_stmt = $conn->prepare("INSERT INTO login_history (user_id, username, role, login_time, ip_address, status) VALUES (:user_id, :username, :role, NOW(), :ip_address, 'success')");
                    $login_stmt->bindParam(':user_id', $user['User_ID']);
                    $login_stmt->bindParam(':username', $user['Username']);
                    $login_stmt->bindParam(':role', $user['Role']);
                    $login_stmt->bindParam(':ip_address', $_SERVER['REMOTE_ADDR']);
                    $login_stmt->execute();

                    // Redirect based on role
                    if ($user['Role'] == 'admin') {
                        $_SESSION['just_logged_in'] = true;
                        header("Location: admin_dashboard.php");
                        exit;
                    } else if ($user['Role'] == 'staff') {
                        // Redirect staff to staff dashboard
                        $_SESSION['just_logged_in'] = true;
                        header("Location: ../staff_section/staff_dashboard.php");
                        exit;
                    } else {
                        header("Location: user_dashboard.php");
                        exit;
                    }
                } else {
                    // Password is incorrect
                    $_SESSION['error'] = "Invalid username or password";

                    // Log failed login attempt
                    $login_stmt = $conn->prepare("INSERT INTO login_history (user_id, username, role, login_time, ip_address, status) VALUES (:user_id, :username, :role, NOW(), :ip_address, 'failed')");
                    $login_stmt->bindParam(':user_id', $user['User_ID']);
                    $login_stmt->bindParam(':username', $user['Username']);
                    $login_stmt->bindParam(':role', $user['Role']);
                    $login_stmt->bindParam(':ip_address', $_SERVER['REMOTE_ADDR']);
                    $login_stmt->execute();
                }
            } else {
                // No user found
                $_SESSION['error'] = "Invalid username or password";
            }
        } catch (PDOException $e) {
            $_SESSION['error'] = "Database error: " . $e->getMessage();
        }
    }
}
?>
<!DOCTYPE html>
<html lang="en">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <link href="https://fonts.googleapis.com/css2?family=Poppins:wght@300;400;500;600&display=swap" rel="stylesheet">
    <link rel="stylesheet" href="../assets/css/loginpage.css">
    <link rel="icon" type="image/webp" href="../assets/logo.webp">
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.0/css/all.min.css">
    <title>Login | SKYLAB BISTRO</title>
</head>

<body>
    <div class="container">
        <div class="left-panel">
            <div class="title1">COSCA</div>
            <div class="title2">Restaurant Reservation and Billing System</div>
            <img src="../assets/images/illustration.png" alt="illustration" style="height: 280px; width: 280px;">
        </div>
        <div class="right-panel">
            <div class="top-actions">
                <a class="back-home" href="../index.html"><i class="fa-solid fa-arrow-left"></i> Back Home</a>
            </div>
            <h1 class="login-header">Login</h1>
            <p class="account-info">Don't have an account? <a href="signuppage.php">Create your account</a>, it takes less than a minute</p>

            <div class="form-container">
                <div class="message-container">
                    <?php if (isset($_SESSION['error'])): ?>
                        <div class="error-message">
                            <?php echo htmlspecialchars($_SESSION['error']);
                            unset($_SESSION['error']); ?>
                        </div>
                    <?php endif; ?>

                    <?php if (isset($_SESSION['success'])): ?>
                        <div class="success-message">
                            <?php echo htmlspecialchars($_SESSION['success']);
                            unset($_SESSION['success']); ?>
                        </div>
                    <?php endif; ?>
                </div>

                <form id="login-form" class="login-form" method="post" autocomplete="off">
                    <div class="input-group">
                        <input type="text" id="username" name="username" class="input-field" placeholder="Username" required>
                    </div>
                    <div class="input-group password-container">
                        <input type="password" id="password" name="password" class="input-field" placeholder="Password" required>
                        <i class="password-toggle fas fa-eye-slash" onclick="togglePassword('password', this)"></i>
                    </div>
                    <div class="button-container">
                        <button type="submit" class="login-btn">Login</button>
                    </div>
                </form>
            </div>
        </div>
    </div>

    <script>
        function togglePassword(inputId, icon) {
            const passwordInput = document.getElementById(inputId);
            if (passwordInput.type === "password") {
                passwordInput.type = "text";
                icon.classList.remove("fa-eye-slash");
                icon.classList.add("fa-eye");
            } else {
                passwordInput.type = "password";
                icon.classList.remove("fa-eye");
                icon.classList.add("fa-eye-slash");
            }
        }

        // Add form validation
        document.getElementById('login-form').addEventListener('submit', function(e) {
            const username = document.getElementById('username').value.trim();
            const password = document.getElementById('password').value.trim();

            if (!username || !password) {
                e.preventDefault();
                alert('Please fill in all fields');
                return false;
            }
        });

        // Auto-focus on username field
        document.addEventListener('DOMContentLoaded', function() {
            document.getElementById('username').focus();
        });
    </script>
</body>

</html>
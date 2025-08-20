<?php
session_start();
require_once '../config/databaseConnector.php';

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
    $username = sanitize_input($_POST['Username']);
    $email = sanitize_input($_POST['email']);
    $password = $_POST['password'];
    $confirm_password = $_POST['confirm_password'];

    // Validate inputs
    $errors = [];

    // Check if username is empty
    if (empty($username)) {
        $errors[] = "Username is required";
    }

    // Check if email is valid
    if (empty($email) || !filter_var($email, FILTER_VALIDATE_EMAIL)) {
        $errors[] = "Valid email is required";
    }

    // Check password requirements
    if (empty($password)) {
        $errors[] = "Password is required";
    } elseif (strlen($password) < 8) {
        $errors[] = "Password must be at least 8 characters long";
    }

    // Check if passwords match
    if ($password !== $confirm_password) {
        $errors[] = "Passwords do not match";
    }

    // Check if terms checkbox is selected
    if (!isset($_POST['terms'])) {
        $errors[] = "You must agree to the Terms and Privacy Policy";
    }

    // If there are errors, store them in session
    if (!empty($errors)) {
        $_SESSION['error_title'] = "Sign Up Error";
        $_SESSION['errors'] = $errors;
        $_SESSION['modal_type'] = "error";
    } else {
        try {
            // Check if username or email already exists
            $check_stmt = $conn->prepare("SELECT Username, Email FROM users WHERE Username = :username OR Email = :email");
            $check_stmt->bindParam(':username', $username);
            $check_stmt->bindParam(':email', $email);
            $check_stmt->execute();

            $existingUser = $check_stmt->fetch(PDO::FETCH_ASSOC);

            if ($existingUser) {
                if ($existingUser['Username'] === $username) {
                    $errors[] = "Username already exists";
                }
                if ($existingUser['Email'] === $email) {
                    $errors[] = "Email already exists";
                }

                $_SESSION['error_title'] = "Account Error";
                $_SESSION['errors'] = $errors;
                $_SESSION['modal_type'] = "error";
            } else {
                // Hash the password
                $hashed_password = password_hash($password, PASSWORD_DEFAULT);

                // Insert new user into database - using PDO transaction for multiple operations
                $conn->beginTransaction();

                // Insert new user
                $insert_stmt = $conn->prepare("INSERT INTO users (Username, Email, Password, Role) VALUES (:username, :email, :password, 'user')");
                $insert_stmt->bindParam(':username', $username);
                $insert_stmt->bindParam(':email', $email);
                $insert_stmt->bindParam(':password', $hashed_password);
                $insert_stmt->execute();

                // Get the last inserted ID
                $user_id = $conn->lastInsertId();

                // Create a corresponding customer record
                $customer_stmt = $conn->prepare("INSERT INTO customer (User_ID, Email) VALUES (:user_id, :email)");
                $customer_stmt->bindParam(':user_id', $user_id);
                $customer_stmt->bindParam(':email', $email);
                $customer_stmt->execute();

                // Commit the transaction
                $conn->commit();

                // Set session variables for success modal
                $_SESSION['success_title'] = "Success";
                $_SESSION['success_message'] = "Account created successfully! Please log in.";
                $_SESSION['modal_type'] = "success";

                // Redirect to login page
                header("Location: loginpage.php");
                exit;
            }
        } catch (PDOException $e) {
            // Roll back the transaction if something failed
            if ($conn->inTransaction()) {
                $conn->rollBack();
            }

            $_SESSION['error_title'] = "Database Error";
            $_SESSION['errors'] = ["Database error: " . $e->getMessage()];
            $_SESSION['modal_type'] = "error";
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
    <link rel="stylesheet" href="../assets/css/signuppage.css">
    <link rel="stylesheet" href="../assets/css/modal.css">
    <link rel="icon" type="image/webp" href="../assets/logo.webp">
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.0/css/all.min.css">
    <title>Signup | COSCA Restaurant</title>
</head>

<body>
    <div class="container">
        <div class="right-panel">
            <div class="top-actions">
                <a class="back-home" href="../index.html"><i class="fa-solid fa-arrow-left"></i> Back Home</a>
            </div>
            <h1 class="signup-header">Create Account</h1>
            <p class="account-info">Already have an account? <a href="loginpage.php">Login to your account</a> in less
                than a minute</p>

            <div class="form-container">
                <form id="signup-form" class="signup-form" method="post" autocomplete="off">
                    <div class="input-group">
                        <input type="text" id="Username" name="Username" class="input-field" placeholder="Username"
                            required>
                    </div>
                    <div class="input-group">
                        <input type="email" id="email" name="email" class="input-field" placeholder="Email Address"
                            required>
                    </div>
                    <div class="input-group password-container">
                        <input type="password" id="password" name="password" class="input-field" placeholder="Password"
                            required>
                        <i class="password-toggle fas fa-eye-slash" onclick="togglePassword('password', this)"></i>
                    </div>
                    <div class="input-group password-container">
                        <input type="password" id="confirm-password" name="confirm_password" class="input-field"
                            placeholder="Confirm Password" required>
                        <i class="password-toggle fas fa-eye-slash"
                            onclick="togglePassword('confirm-password', this)"></i>
                    </div>
                    <div class="terms-privacy">
                        <div class="custom-checkbox">
                            <input type="checkbox" id="terms" name="terms" required>
                            <label for="terms">
                                <span class="checkbox-icon" style="border: 1px solid #f28f16;">
                                    <i class="fas fa-check"></i>
                                </span>
                                <span class="checkbox-text">
                                    I agree to the <a href="returnpolicy.php" target="_blank">Terms</a> and <a
                                        href="privacypolicy.php" target="_blank">Privacy Policy</a>
                                </span>
                            </label>
                        </div>
                    </div>

                    <div class="button-container">
                        <button type="submit" class="signup-btn">Sign Up</button>
                    </div>
                </form>
            </div>
        </div>
        <div class="left-panel">
            <div class="text">Reserve<br>Your Table</div>
            <p class="subtitle">Easily book your table and enjoy exceptional dining experiences with our seamless
                reservation system.</p>
            <img src="../assets/images/illustrationLogin.png" alt="illustration" style="height: 280px; width: 280px;">
        </div>
    </div>

    <!-- Modal Structure -->
    <div id="modal" class="modal-overlay">
        <div class="modal-content">
            <h2 id="modal-title" class="modal-title">Modal Title</h2>
            <div id="modal-message" class="modal-message">Modal message goes here</div>
            <div class="modal-buttons">
                <button id="modal-primary-btn" class="modal-button primary" onclick="closeModal()">OK</button>
                <!-- Optional secondary button can be added here if needed -->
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

        function showModal(title, message, type = 'error') {
            const modal = document.getElementById('modal');
            const modalTitle = document.getElementById('modal-title');
            const modalMessage = document.getElementById('modal-message');

            // Set title
            modalTitle.textContent = title;

            // Clear previous content
            modalMessage.innerHTML = '';

            // Set content based on type and message format
            if (type === 'error') {
                if (Array.isArray(message)) {
                    // Create error list for multiple errors
                    const errorList = document.createElement('ul');
                    errorList.className = 'error-list';

                    message.forEach(error => {
                        const li = document.createElement('li');
                        li.textContent = error;
                        errorList.appendChild(li);
                    });

                    modalMessage.appendChild(errorList);

                    // Add instruction text
                    const instructions = document.createElement('p');
                    instructions.textContent = 'Please correct these issues and try again.';
                    modalMessage.appendChild(instructions);
                } else {
                    // Single error message
                    modalMessage.textContent = message;
                }

                // Style for error
                modalTitle.style.color = '#d32f2f';
            } else if (type === 'success') {
                // Success message
                modalMessage.textContent = message;

                // Style for success
                modalTitle.style.color = '#4CAF50';
            }

            // Show modal
            modal.classList.add('active');
        }

        // Close modal function
        function closeModal() {
            const modal = document.getElementById('modal');
            modal.classList.remove('active');
        }

        // Check if there are session messages to display
        document.addEventListener('DOMContentLoaded', function() {
            <?php if (isset($_SESSION['modal_type'])): ?>
                <?php if ($_SESSION['modal_type'] === 'error' && isset($_SESSION['errors']) && isset($_SESSION['error_title'])): ?>
                    showModal(
                        "<?php echo $_SESSION['error_title']; ?>",
                        <?php echo json_encode($_SESSION['errors']); ?>,
                        'error'
                    );
                    <?php
                    // Clean up session variables
                    unset($_SESSION['error_title']);
                    unset($_SESSION['errors']);
                    unset($_SESSION['modal_type']);
                    ?>
                <?php elseif ($_SESSION['modal_type'] === 'success' && isset($_SESSION['success_message']) && isset($_SESSION['success_title'])): ?>
                    showModal(
                        "<?php echo $_SESSION['success_title']; ?>",
                        "<?php echo $_SESSION['success_message']; ?>",
                        'success'
                    );
                    <?php
                    // Clean up session variables
                    unset($_SESSION['success_title']);
                    unset($_SESSION['success_message']);
                    unset($_SESSION['modal_type']);
                    ?>
                <?php endif; ?>
            <?php endif; ?>
        });
    </script>
</body>

</html>
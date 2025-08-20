<?php
// Enable error reporting for debugging
error_reporting(E_ALL);
ini_set('display_errors', 1);

// Log the logout attempt
error_log("Logout attempt - Request URI: " . $_SERVER['REQUEST_URI']);
error_log("Logout attempt - Script path: " . __FILE__);

require_once '../config/databaseConnector.php';
session_start();

$username = "";
$avatarImage = '../uploads/profile/default.png';

if (isset($_SESSION["username"])) {
    $username = $_SESSION["username"];
    $userId = isset($_SESSION["user_id"]) ? $_SESSION["user_id"] : null;
    
    // Log session data
    error_log("Logout - Username: " . $username . ", User ID: " . $userId);
    
    if ($userId) {
        $stmt = $conn->prepare("SELECT c.Profile_Image FROM users u LEFT JOIN customer c ON u.User_ID = c.User_ID WHERE u.User_ID = :userId");
        $stmt->bindParam(':userId', $userId);
        $stmt->execute();
        $userData = $stmt->fetch(PDO::FETCH_ASSOC);
        $profileImagePath = '../uploads/profile/' . $userId . '.jpg';
        if (!empty($userData['Profile_Image']) && file_exists($userData['Profile_Image'])) {
            $avatarImage = $userData['Profile_Image'];
        } elseif (file_exists($profileImagePath)) {
            $avatarImage = $profileImagePath;
        }
    }
}

// Log before session destruction
error_log("Logout - Destroying session for user: " . $username);

// Unset all of the session variables
$_SESSION = array();

// If it's desired to kill the session cookie, delete it
if (isset($_COOKIE[session_name()])) {
    setcookie(session_name(), '', time() - 42000, '/');
}

// Destroy the session
session_destroy();

$logout_status = true;

// Log successful logout
error_log("Logout - Session destroyed successfully for user: " . $username);
?>
<!DOCTYPE html>
<html lang="en">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Logged Out</title>
    <link rel="icon" type="image/webp" href="../assets/logo.webp">
    <link rel="stylesheet" href="../assets/css/logout.css">
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0-alpha1/dist/css/bootstrap.min.css" rel="stylesheet">
    <link href="https://fonts.googleapis.com/css2?family=Poppins:wght@300;400;500;600&display=swap" rel="stylesheet">
    <script src="https://unpkg.com/ionicons@7.1.0/dist/ionicons/ionicons.esm.js" type="module"></script>
    <script src="https://unpkg.com/ionicons@7.1.0/dist/ionicons/ionicons.js" nomodule></script>
</head>

<body>
    <div class="logout-container">
        <img src="<?= htmlspecialchars($avatarImage) ?>" alt="User Avatar" class="avatar" onerror="this.onerror=null;this.src='../uploads/profile/default.png';">
        <div class="logout-message">
            You have been logged out
        </div>
        <div class="logout-subtext">
            Thank you for visiting, <?= htmlspecialchars($username) ?>.<br>
            We hope to see you again soon!
        </div>
        <div class="logout-spinner"></div>
        <div class="redirect-text">
            <ion-icon name="log-in-outline"></ion-icon>
            Redirecting to <a href="loginpage.php" style="color: #F2BF27; text-decoration: underline;">Login</a> page...
        </div>
        <a href="../index.html" class="return-btn" style="text-decoration: none; color: white;">Return to Home</a>
    </div>
    <script>
        setTimeout(function() {
            window.location.href = 'loginpage.php';
        }, 3500);
    </script>
</body>

</html>
<?php
include '../config/authentication.php';
require_once '../config/databaseConnector.php';

// Check if user is logged in 
if (!isset($_SESSION['loggedin'])) {
    header("Location: ../loginpage.php");
    exit;
}

$username = isset($_SESSION["username"]) ? $_SESSION["username"] : "User";
// Fetch user ID from session
$userId = $_SESSION['user_id'] ?? $_SESSION['User_ID'] ?? null;
$profileImage = null;
$initial = strtoupper(substr($username, 0, 1));
if ($userId) {
    $stmt = $conn->prepare("SELECT Profile_Image FROM customer WHERE User_ID = :userId");
    $stmt->bindParam(':userId', $userId);
    $stmt->execute();
    $row = $stmt->fetch(PDO::FETCH_ASSOC);
    if (!empty($row['Profile_Image']) && file_exists($row['Profile_Image'])) {
        $profileImage = $row['Profile_Image'];
    } elseif (file_exists("../uploads/profile/{$userId}.jpg")) {
        $profileImage = "../uploads/profile/{$userId}.jpg";
    } else {
        $profileImage = "../uploads/profile/default.png";
    }
} else {
    $profileImage = "../uploads/profile/default.png";
}
?>
<!DOCTYPE html>
<html lang="en">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>User Dashboard | SKYLAB BISTRO</title>
    <link href="https://fonts.googleapis.com/css2?family=Poppins:wght@300;400;500;600&display=swap" rel="stylesheet">
    <link rel="icon" type="image/webp" href="../assets/logo.webp">
    <script src="https://unpkg.com/ionicons@7.1.0/dist/ionicons/ionicons.esm.js" type="module"></script>
    <script src="https://unpkg.com/ionicons@7.1.0/dist/ionicons/ionicons.js" nomodule></script>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet" integrity="sha384-QWTKZyjpPEjISv5WaRU9OFeRpok6YctnYmDr5pNlyT2bRjXh0JMhjY6hW+ALEwIH" crossorigin="anonymous">
    <link rel="stylesheet" href="../assets/css/user_dashboard.css">
    <link rel="stylesheet" href="../assets/css/profile.css">
    <link rel="stylesheet" href="../assets/css/order.css">
    <link rel="stylesheet" href="../assets/css/home.css">
    <link rel="stylesheet" href="../assets/css/location.css">
    <!-- <link rel="stylesheet" href="../assets/css/global.css"> -->
</head>

<body>
    <div class="sidebar">
        <div class="sidebar-header" style="display: flex; align-items: center;">
            <img src="../assets/logo.webp" alt="COSCA Logo"
                style="width: 30px; height: 30px; border-radius: 50%; margin-right: 10px;">
            <div>
                <strong style="font-size: 18px;">COSCA RRBS</strong><br>
            </div>
        </div>
        <ul class="sidebar-menu">
            <li class="active" data-section="home">
                <ion-icon name="home-outline"></ion-icon> Home
            </li>
            <li data-section="reservations">
                <ion-icon name="calendar-outline"></ion-icon> Reservations
            </li>
            <li data-section="orders">
                <ion-icon name="cart-outline"></ion-icon> Orders
            </li>
            <li data-section="location">
                <ion-icon name="location-outline"></ion-icon> Location
            </li>
            <li data-section="profile">
                <ion-icon name="person-outline"></ion-icon> Profile
            </li>
        </ul>
        <div class="profile-section">
            <div class="profile-pic"
                data-bs-toggle="popover"
                data-bs-trigger="focus"
                data-bs-placement="right"
                data-bs-title="<?= htmlspecialchars($username) ?>"
                data-bs-content="You can customize your profile in the Profile Section."
                tabindex="0"
                style="background-image: url('<?= $profileImage ?>'); background-size: cover; background-position: center; position: relative;">
                <?php if ($profileImage === "../uploads/profile/default.png"): ?>
                    <span class="profile-initial" style="font-size:1.2em;color:#fff;font-weight:bold;background:rgba(3,115,63,0.7);border-radius:50%;width:100%;height:100%;display:flex;align-items:center;justify-content:center;position:absolute;top:0;left:0;">
                        <?= $initial ?>
                    </span>
                <?php endif; ?>
            </div>
            <div class="profile-info">
                <h3 class="profile-name"><?= htmlspecialchars(substr($username, 0, 6)) ?></h3>
                <h3 class="profile-role">
                    <?= isset($_SESSION['role']) ? $_SESSION['role'] . '@' . $_SESSION['user_id'] : 'User' ?>
                </h3>
            </div>
        </div>
        <div class="logout-section">
            <button id="logoutBtn" class="logout-btn" type="button">
                <ion-icon name="log-out-outline" style="margin-right: 15px;"></ion-icon> Log out
            </button>
        </div>
    </div>

    <!-- Include Reusable Logout Modal -->
    <?php 
    $logoutUrl = 'logout.php';
    include 'logout_modal.php'; 
    ?>

    <div class="main-content">
        <div id="content-container">
            <?php include '../sections/home.php'; ?>
        </div>
    </div>

    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/js/bootstrap.bundle.min.js" integrity="sha384-YvpcrYf0tY3lHB60NNkmXc5s9fDVZLESaAA55NDzOxhy9GkcIdslK1eN7N6jIeHz" crossorigin="anonymous"></script>
    <script src="../assets/js/user-dashboard.js"></script>
</body>

</html>
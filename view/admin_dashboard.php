<?php
include '../config/authentication.php';
if (isset($_SESSION['just_logged_in']) && $_SESSION['just_logged_in']) {
    echo "<script>
        if (!sessionStorage.getItem('adminReloaded')) {
            sessionStorage.setItem('adminReloaded', 'true');
            window.location.reload();
        } else {
            sessionStorage.removeItem('adminReloaded');
        }
    </script>";
    unset($_SESSION['just_logged_in']);
}
require_once '../config/databaseConnector.php';
if (!isset($_SESSION['loggedin']) || $_SESSION['role'] !== 'admin') {
    header("Location: ../loginpage.php");
    exit;
}

$username = isset($_SESSION["username"]) ? $_SESSION["username"] : "Admin";
$initial = strtoupper(substr($username, 0, 1));
$profileImage = "../uploads/profile/default.png";
?>
<!DOCTYPE html>
<html lang="en">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Admin Dashboard | SKYLAB BISTRO</title>
    <link href="https://fonts.googleapis.com/css2?family=Poppins:wght@300;400;500;600&display=swap" rel="stylesheet">
    <link rel="stylesheet" href="../assets/css/admin_dashboard.css">
    <link rel="stylesheet" href="../assets/css/dashboard.css">
    <link rel="icon" type="image/webp" href="../assets/logo.webp">
    <script src="https://unpkg.com/ionicons@7.1.0/dist/ionicons/ionicons.esm.js" type="module"></script>
    <script src="https://unpkg.com/ionicons@7.1.0/dist/ionicons/ionicons.js" nomodule></script>
</head>

<body>
    <div class="sidebar">
        <div class="sidebar-header" style="display: flex; align-items: center;">
            <img src="../assets/logo.webp" alt="COSCA Logo"
                style="width: 30px; height: 30px; border-radius: 50%; margin-right: 10px;">
            <div>
                <strong style="font-size: 18px;">SKYLAB BISTRO</strong><br>
            </div>
        </div>
        <ul class="sidebar-menu">
            <li class="active" data-section="dashboard">
                <ion-icon name="home-outline"></ion-icon> Dashboard
            </li>
            <li data-section="menu_items">
                <ion-icon name="book-outline"></ion-icon> Menu Items
            </li>
            <li data-section="tables">
                <ion-icon name="grid-outline"></ion-icon> Tables
            </li>
            <li data-section="orders">
                <ion-icon name="cart-outline"></ion-icon> Orders
            </li>
            <li data-section="customers">
                <ion-icon name="people-outline"></ion-icon> Customers
            </li>
            <li data-section="login_history">
                <ion-icon name="time-outline"></ion-icon> Login History
            </li>
            <li data-section="analytics">
                <ion-icon name="bar-chart-outline"></ion-icon> Analytics
            </li>
            <li data-section="settings">
                <ion-icon name="settings-outline"></ion-icon> Settings
            </li>
        </ul>
        <div class="profile-section">
            <div class="profile-pic"
                tabindex="0"
                style="background-image: url('<?= $profileImage ?>'); background-size: cover; background-position: center; position: relative;">
                <span class="profile-initial" style="font-size:1.2em;color:#fff;font-weight:bold;background:rgba(3,115,63,0.7);border-radius:50%;width:100%;height:100%;display:flex;align-items:center;justify-content:center;position:absolute;top:0;left:0;">
                    <?= $initial ?>
                </span>
            </div>
            <div class="profile-info">
                <h3 class="profile-name"><?= htmlspecialchars(substr($username, 0, 6)) ?></h3>
                <h3 class="profile-role">System Admin</h3>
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
            <?php include '../admin_section/dashboard.php'; ?>
        </div>
    </div>
    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/js/bootstrap.bundle.min.js" crossorigin="anonymous"></script>
    <script>
        document.addEventListener('DOMContentLoaded', function() {
            // Sidebar SPA navigation logic with script execution
            const sidebarItems = document.querySelectorAll('.sidebar-menu li[data-section]');
            const contentContainer = document.getElementById('content-container');

            function loadContent(section) {
                contentContainer.innerHTML = '<div class="loading">Loading...</div>';
                fetch(`../admin_section/${section}.php`)
                    .then(response => {
                        if (!response.ok) throw new Error('Section not found');
                        return response.text();
                    })
                    .then(html => {
                        contentContainer.innerHTML = html;
                        // Execute scripts in loaded content
                        const scripts = contentContainer.querySelectorAll('script');
                        scripts.forEach(script => {
                            const newScript = document.createElement('script');
                            if (script.src) {
                                newScript.src = script.src;
                                newScript.async = false;
                            } else {
                                newScript.text = script.textContent;
                            }
                            document.body.appendChild(newScript).parentNode.removeChild(newScript);
                        });
                    })
                    .catch(error => {
                        contentContainer.innerHTML = `<div class="error"><h2>Error loading section</h2><p>${error.message}</p></div>`;
                    });

                sidebarItems.forEach(item => {
                    item.classList.remove('active');
                    if (item.dataset.section === section) {
                        item.classList.add('active');
                    }
                });
                sessionStorage.setItem('adminActiveSection', section);
            }

            sidebarItems.forEach(item => {
                item.addEventListener('click', () => {
                    const section = item.dataset.section;
                    if (section) {
                        loadContent(section);
                    }
                });
            });

            // On page load, restore last section or default to dashboard
            const lastSection = sessionStorage.getItem('adminActiveSection') || 'dashboard';
            loadContent(lastSection);
        });
    </script>
</body>

</html>
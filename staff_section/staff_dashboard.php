<?php
/**
 * Staff Dashboard - SKYLAB BISTRO
 * Based on Use Case Diagram: Staff can Book Reservation, Login, Manage Reservation, Manage Customer, Manage Services
 * 
 * @author SKYLAB BISTRO Development Team
 * @version 1.0.0
 */

// Security check - ensure user is logged in and has staff role
session_start();
if (!isset($_SESSION['loggedin']) || !isset($_SESSION['user_id']) || $_SESSION['role'] !== 'staff') {
    header('Location: ../view/loginpage.php');
    exit();
}

// Set user name for display if not already set
if (!isset($_SESSION['user_name'])) {
    $_SESSION['user_name'] = $_SESSION['username'] ?? 'Staff Member';
}

// Handle just logged in state for page reload
if (isset($_SESSION['just_logged_in']) && $_SESSION['just_logged_in']) {
    echo "<script>
        if (!sessionStorage.getItem('staffReloaded')) {
            sessionStorage.setItem('staffReloaded', 'true');
            window.location.reload();
        } else {
            sessionStorage.removeItem('staffReloaded');
        }
    </script>";
    unset($_SESSION['just_logged_in']);
}

// Include required files
require_once __DIR__ . '/../config/databaseConnector.php';
require_once __DIR__ . '/StaffManager.php';
require_once __DIR__ . '/ReservationManager.php';
require_once __DIR__ . '/CustomerManager.php';
require_once __DIR__ . '/ServiceManager.php';

// Initialize managers
$staffManager = new StaffManager($conn);
$reservationManager = new ReservationManager($conn);
$customerManager = new CustomerManager($conn);
$serviceManager = new ServiceManager($conn);

// Get dashboard data
$dashboardData = $staffManager->getDashboardData();
$pendingReservations = $reservationManager->getPendingReservations();
$todayReservations = $reservationManager->getTodayReservations();
$recentCustomers = $customerManager->getRecentCustomers();
$upcomingServices = $serviceManager->getUpcomingServices();
?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Staff Dashboard - SKYLAB BISTRO</title>
    
    <!-- CSS -->
    <link rel="stylesheet" href="../assets/css/staff_dashboard.css">
    <link rel="stylesheet" href="../assets/css/global.css">
    
    <!-- Icons -->
    <script type="module" src="https://unpkg.com/ionicons@5.5.2/dist/ionicons/ionicons.esm.js"></script>
    <script nomodule src="https://unpkg.com/ionicons@5.5.2/dist/ionicons/ionicons.js"></script>
    
    <!-- Favicon -->
    <link rel="icon" type="image/webp" href="../assets/logo.webp">
</head>
<body>
    <!-- Sidebar -->
    <div class="sidebar">
        <div class="sidebar-header" style="display: flex; align-items: center; justify-content: space-between;">
            <div style="display: flex; align-items: center;">
                <img src="../assets/logo.webp" alt="COSCA Logo"
                    style="width: 30px; height: 30px; border-radius: 50%; margin-right: 10px;">
                <div>
                    <strong style="font-size: 18px;">SKYLAB BISTRO</strong><br>
                </div>
            </div>
            <button id="closeSidebar" class="close-sidebar" style="display: none;">
                <ion-icon name="close-outline"></ion-icon>
            </button>
        </div>
        <ul class="sidebar-menu">
            <li class="active" data-section="dashboard">
                <ion-icon name="home-outline"></ion-icon> Dashboard
            </li>
            <li data-section="reservations">
                <ion-icon name="calendar-outline"></ion-icon> Reservations
            </li>
            <li data-section="customers">
                <ion-icon name="people-outline"></ion-icon> Customers
            </li>
            <li data-section="services">
                <ion-icon name="settings-outline"></ion-icon> Services
            </li>
            <li data-section="orders">
                <ion-icon name="restaurant-outline"></ion-icon> Orders
            </li>
            <li data-section="tables">
                <ion-icon name="grid-outline"></ion-icon> Table Status
            </li>
            <li data-section="reports">
                <ion-icon name="bar-chart-outline"></ion-icon> Reports
            </li>
        </ul>
        <div class="profile-section">
            <div class="profile-pic"
                tabindex="0"
                style="background-image: url('../uploads/profile/default.png'); background-size: cover; background-position: center; position: relative;">
                <span class="profile-initial" style="font-size:1.2em;color:#fff;font-weight:bold;background:rgba(3,115,63,0.7);border-radius:50%;width:100%;height:100%;display:flex;align-items:center;justify-content:center;position:absolute;top:0;left:0;">
                    <?= strtoupper(substr($_SESSION['username'] ?? 'S', 0, 1)) ?>
                </span>
            </div>
            <div class="profile-info">
                <h3 class="profile-name"><?= htmlspecialchars(substr($_SESSION['username'] ?? 'Staff', 0, 6)) ?></h3>
                <h3 class="profile-role">Staff Member</h3>
            </div>
        </div>
        <div class="logout-section">
            <button id="logoutBtn" class="logout-btn" type="button">
                <ion-icon name="log-out-outline" style="margin-right: 15px;"></ion-icon> Log out
            </button>
        </div>
    </div>

    <!-- Main Content -->
    <div class="main-content">
        <!-- Dashboard Header -->
        <header class="dashboard-header">
            <div class="header-content">
                <button id="mobileMenuToggle" class="mobile-menu-toggle" style="display: none;">
                    <ion-icon name="menu-outline"></ion-icon>
                </button>
                <h1 class="page-title">
                    <ion-icon name="home-outline"></ion-icon>
                    Staff Dashboard
                </h1>
                <p class="page-subtitle">
                    Welcome back, <?= htmlspecialchars($_SESSION['user_name'] ?? 'Staff Member') ?>! 
                    Here's what's happening today.
                </p>
            </div>
            
            <div class="header-actions">
                <button class="btn btn-primary" onclick="openQuickOrder()">
                    <ion-icon name="restaurant-outline"></ion-icon>
                    New Order
                </button>
            </div>
        </header>

        <!-- Content Container -->
        <div id="content-container">
            <!-- Dashboard Content -->
            <section class="dashboard-content">
                <!-- Statistics Cards -->
                <section class="stats-section">
                    <div class="stats-grid">
                        <div class="stat-card">
                            <div class="stat-icon">
                                <ion-icon name="calendar-outline"></ion-icon>
                            </div>
                            <div class="stat-content">
                                <h3 class="stat-value"><?= $dashboardData['today_reservations'] ?? 0 ?></h3>
                                <p class="stat-label">Today's Reservations</p>
                            </div>
                        </div>
                        
                        <div class="stat-card">
                            <div class="stat-icon">
                                <ion-icon name="time-outline"></ion-icon>
                            </div>
                            <div class="stat-content">
                                <h3 class="stat-value"><?= $dashboardData['pending_reservations'] ?? 0 ?></h3>
                                <p class="stat-label">Pending Reservations</p>
                            </div>
                        </div>
                        
                        <div class="stat-card">
                            <div class="stat-icon">
                                <ion-icon name="people-outline"></ion-icon>
                            </div>
                            <div class="stat-content">
                                <h3 class="stat-value"><?= $dashboardData['new_customers'] ?? 0 ?></h3>
                                <p class="stat-label">New Customers Today</p>
                            </div>
                        </div>
                        
                        <div class="stat-card">
                            <div class="stat-icon">
                                <ion-icon name="restaurant-outline"></ion-icon>
                            </div>
                            <div class="stat-content">
                                <h3 class="stat-value"><?= $dashboardData['active_orders'] ?? 0 ?></h3>
                                <p class="stat-label">Active Orders</p>
                            </div>
                        </div>
                    </div>
                </section>

                <div class="content-grid">
                    <!-- Pending Reservations -->
                    <div class="dashboard-card">
                        <div class="card-header">
                            <h3>
                                <ion-icon name="time-outline"></ion-icon>
                                Pending Reservations
                            </h3>
                            <a href="#" onclick="loadSection('reservations')" class="view-all">View All</a>
                        </div>
                        <div class="card-body">
                            <?php if (!empty($pendingReservations)): ?>
                                <div class="reservation-list">
                                    <?php foreach (array_slice($pendingReservations, 0, 5) as $reservation): ?>
                                        <div class="reservation-item">
                                            <div class="reservation-info">
                                                <h4><?= htmlspecialchars($reservation['customer_name']) ?></h4>
                                                <p class="reservation-details">
                                                    <ion-icon name="calendar-outline"></ion-icon>
                                                    <?= date('M d, Y', strtotime($reservation['reservation_date'])) ?>
                                                    <ion-icon name="time-outline"></ion-icon>
                                                    <?= date('g:i A', strtotime($reservation['reservation_time'])) ?>
                                                    <ion-icon name="people-outline"></ion-icon>
                                                    <?= $reservation['party_size'] ?> guests
                                                </p>
                                            </div>
                                            <div class="reservation-actions">
                                                <button class="btn btn-sm btn-success" 
                                                        onclick="approveReservation(<?= $reservation['id'] ?>)">
                                                    Approve
                                                </button>
                                                <button class="btn btn-sm btn-danger" 
                                                        onclick="rejectReservation(<?= $reservation['id'] ?>)">
                                                    Reject
                                                </button>
                                            </div>
                                        </div>
                                    <?php endforeach; ?>
                                </div>
                            <?php else: ?>
                                <p class="no-data">No pending reservations</p>
                            <?php endif; ?>
                        </div>
                    </div>

                    <!-- Today's Reservations -->
                    <div class="dashboard-card">
                        <div class="card-header">
                            <h3>
                                <ion-icon name="calendar-outline"></ion-icon>
                                Today's Schedule
                            </h3>
                            <a href="#" onclick="loadSection('reservations')" class="view-all">View All</a>
                        </div>
                        <div class="card-body">
                            <?php if (!empty($todayReservations)): ?>
                                <div class="schedule-timeline">
                                    <?php foreach (array_slice($todayReservations, 0, 6) as $reservation): ?>
                                        <div class="timeline-item">
                                            <div class="timeline-time">
                                                <?= date('g:i A', strtotime($reservation['reservation_time'])) ?>
                                            </div>
                                            <div class="timeline-content">
                                                <h4><?= htmlspecialchars($reservation['customer_name']) ?></h4>
                                                <p><?= $reservation['party_size'] ?> guests • Table <?= $reservation['table_number'] ?? 'TBD' ?></p>
                                            </div>
                                            <div class="timeline-status">
                                                <span class="status-badge status-<?= strtolower($reservation['status']) ?>">
                                                    <?= ucfirst($reservation['status']) ?>
                                                </span>
                                            </div>
                                        </div>
                                    <?php endforeach; ?>
                                </div>
                            <?php else: ?>
                                <p class="no-data">No reservations scheduled for today</p>
                            <?php endif; ?>
                        </div>
                    </div>

                    <!-- Recent Customers -->
                    <div class="dashboard-card">
                        <div class="card-header">
                            <h3>
                                <ion-icon name="people-outline"></ion-icon>
                                Recent Customers
                            </h3>
                            <a href="#" onclick="loadSection('customers')" class="view-all">View All</a>
                        </div>
                        <div class="card-body">
                            <?php if (!empty($recentCustomers)): ?>
                                <div class="customer-list">
                                    <?php foreach (array_slice($recentCustomers, 0, 5) as $customer): ?>
                                        <div class="customer-item">
                                            <div class="customer-avatar">
                                                <img src="<?= $customer['profile_image'] ?? '../uploads/profile/default.jpg' ?>" 
                                                     alt="<?= htmlspecialchars($customer['name']) ?>">
                                            </div>
                                            <div class="customer-info">
                                                <h4><?= htmlspecialchars($customer['name']) ?></h4>
                                                <p><?= htmlspecialchars($customer['email']) ?></p>
                                                <small>Last visit: <?= date('M d, Y', strtotime($customer['last_visit'])) ?></small>
                                            </div>
                                            <div class="customer-actions">
                                                <button class="btn btn-sm btn-outline" 
                                                        onclick="viewCustomer(<?= $customer['id'] ?>)">
                                                    View
                                                </button>
                                            </div>
                                        </div>
                                    <?php endforeach; ?>
                                </div>
                            <?php else: ?>
                                <p class="no-data">No recent customers</p>
                            <?php endif; ?>
                        </div>
                    </div>

                    <!-- Quick Actions -->
                    <div class="dashboard-card">
                        <div class="card-header">
                            <h3>
                                <ion-icon name="flash-outline"></ion-icon>
                                Quick Actions
                            </h3>
                        </div>
                        <div class="card-body">
                            <div class="quick-actions">
                                <button class="quick-action-btn" onclick="loadSection('reservations')">
                                    <ion-icon name="add-outline"></ion-icon>
                                    <span>New Reservation</span>
                                </button>
                                
                                <button class="quick-action-btn" onclick="openQuickOrder()">
                                    <ion-icon name="restaurant-outline"></ion-icon>
                                    <span>New Order</span>
                                </button>
                                
                                <button class="quick-action-btn" onclick="loadSection('customers')">
                                    <ion-icon name="search-outline"></ion-icon>
                                    <span>Find Customer</span>
                                </button>
                                
                                <button class="quick-action-btn" onclick="loadSection('tables')">
                                    <ion-icon name="grid-outline"></ion-icon>
                                    <span>Table Status</span>
                                </button>
                                
                                <button class="quick-action-btn" onclick="loadSection('services')">
                                    <ion-icon name="time-outline"></ion-icon>
                                    <span>Service Schedule</span>
                                </button>
                                
                                <button class="quick-action-btn" onclick="loadSection('reports')">
                                    <ion-icon name="bar-chart-outline"></ion-icon>
                                    <span>Daily Report</span>
                                </button>
                            </div>
                        </div>
                    </div>
                </div>
            </section>
        </div>
    </div>

    <!-- Include Reusable Logout Modal -->
    <?php 
    $logoutUrl = '../view/logout.php';
    include '../view/logout_modal.php'; 
    ?>

    <!-- JavaScript -->
    <script src="../assets/js/staff-dashboard.js"></script>
    <script>
        // Debug: Check if logout button exists and is clickable
        document.addEventListener('DOMContentLoaded', function() {
            const logoutBtn = document.getElementById('logoutBtn');
            console.log('Staff Dashboard - Logout button found:', logoutBtn);
            
            if (logoutBtn) {
                // Add a simple test click handler
                logoutBtn.addEventListener('click', function(e) {
                    console.log('Staff Dashboard - Logout button clicked directly!');
                });
                
                // Test if the modal exists
                const logoutModal = document.getElementById('logoutModal');
                console.log('Staff Dashboard - Logout modal found:', logoutModal);
                
                if (logoutModal) {
                    // Test modal visibility
                    console.log('Modal display style:', logoutModal.style.display);
                    console.log('Modal classes:', logoutModal.className);
                }
            }
        });
        
        // Mobile menu toggle
        const mobileMenuToggle = document.getElementById('mobileMenuToggle');
        const closeSidebar = document.getElementById('closeSidebar');
        const sidebar = document.querySelector('.sidebar');
        
        mobileMenuToggle.addEventListener('click', function() {
            sidebar.classList.toggle('active');
        });
        
        closeSidebar.addEventListener('click', function() {
            sidebar.classList.remove('active');
        });
        
        // Close sidebar when clicking outside on mobile
        document.addEventListener('click', function(event) {
            if (window.innerWidth <= 768) {
                if (!sidebar.contains(event.target) && !mobileMenuToggle.contains(event.target)) {
                    sidebar.classList.remove('active');
                }
            }
        });
        
        // Sidebar navigation
        const sidebarItems = document.querySelectorAll('.sidebar-menu li');
        sidebarItems.forEach(item => {
            item.addEventListener('click', function() {
                // Remove active class from all items
                sidebarItems.forEach(li => li.classList.remove('active'));
                // Add active class to clicked item
                this.classList.add('active');
                
                // Handle navigation
                const section = this.getAttribute('data-section');
                loadSection(section);
                
                // Close mobile menu after navigation
                if (window.innerWidth <= 768) {
                    sidebar.classList.remove('active');
                }
            });
        });
        
        // Load section content
        function loadSection(section) {
            const contentContainer = document.getElementById('content-container');
            contentContainer.innerHTML = '<div class="loading">Loading...</div>';
            
            // For now, show placeholder content
            // In a real implementation, you would fetch content from the server
            setTimeout(() => {
                if (section === 'dashboard') {
                    location.reload(); // Reload for dashboard
                } else {
                    contentContainer.innerHTML = `
                        <div class="section-content">
                            <h2>${section.charAt(0).toUpperCase() + section.slice(1)} Section</h2>
                            <p>This section is under development. Please check back later.</p>
                        </div>
                    `;
                }
            }, 500);
        }
    </script>
</body>
</html>

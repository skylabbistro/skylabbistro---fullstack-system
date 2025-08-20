<?php
// Start session and validate admin access
session_start();

// Check if user is logged in and is admin
if (!isset($_SESSION['user_id']) || !isset($_SESSION['role']) || $_SESSION['role'] !== 'admin') {
    // Redirect to login page if not admin
    header('Location: ../view/loginpage.php');
    exit();
}

require_once __DIR__ . '/../config/databaseConnector.php';
require_once __DIR__ . '/Dashboards.php';

// Initialize dashboard with error handling
try {
    $dashboard = new Dashboards($conn);
    $totalMenuItems = $dashboard->getTotalMenuItems();
    $todayOrders = $dashboard->getTodayOrders();
    $todayRevenue = $dashboard->getTodayRevenue();
    $avgRating = $dashboard->getAvgRating();
    $popularItems = $dashboard->getPopularItems();
    $recentOrders = $dashboard->getRecentOrders();
} catch (Exception $e) {
    // Handle database errors gracefully
    error_log("Admin Dashboard Error: " . $e->getMessage());
    $totalMenuItems = 0;
    $todayOrders = 0;
    $todayRevenue = 0;
    $avgRating = 'N/A';
    $popularItems = [];
    $recentOrders = [];
}
?>
<link rel="stylesheet" href="../assets/css/admin_dashboard.css">
<div class="dashboard-content">
    <div class="dashboard-header">
        <h1>
            <ion-icon name="home-outline"></ion-icon>
            Dashboard Overview
        </h1>
        <div class="dashboard-subtitle">
            Welcome back, Admin! Here’s a quick summary of today’s activity.
        </div>
    </div>
    <div class="stats-cards improved-stats-cards">
        <div class="card">
            <div class="card-icon"><ion-icon name="clipboard-outline"></ion-icon></div>
            <div class="card-title">Total Menu Items</div>
            <div class="card-value"><?= isset($totalMenuItems) ? $totalMenuItems : 0 ?></div>
        </div>
        <div class="card">
            <div class="card-icon"><ion-icon name="cart-outline"></ion-icon></div>
            <div class="card-title">Today's Orders</div>
            <div class="card-value"><?= isset($todayOrders) ? $todayOrders : 0 ?></div>
        </div>
        <div class="card">
            <div class="card-icon"><ion-icon name="cash-outline"></ion-icon></div>
            <div class="card-title">Today's Revenue</div>
            <div class="card-value">₱<?= isset($todayRevenue) ? number_format($todayRevenue, 2) : '0.00' ?></div>
        </div>
        <div class="card">
            <div class="card-icon"><ion-icon name="star-outline"></ion-icon></div>
            <div class="card-title">Customer Rating</div>
            <div class="card-value"><?= isset($avgRating) ? $avgRating : 'N/A' ?></div>
        </div>
    </div>
    <div class="main-cards improved-main-cards">
        <div class="card">
            <div class="card-header br-tp">
                <h3>Popular Menu Items</h3>
            </div>
            <div class="card-body">
                <table>
                    <thead>
                        <tr>
                            <th>Menu Item</th>
                            <th>Category</th>
                            <th>Orders</th>
                        </tr>
                    </thead>
                    <tbody>
                        <?php if (isset($popularItems) && count($popularItems) > 0): ?>
                            <?php foreach ($popularItems as $item): ?>
                                <tr>
                                    <td><?= htmlspecialchars($item['Dish_Name']) ?></td>
                                    <td><?= htmlspecialchars($item['Category']) ?></td>
                                    <td><?= $item['order_count'] ?></td>
                                </tr>
                            <?php endforeach; ?>
                        <?php else: ?>
                            <tr>
                                <td colspan="3" class="text-center">No menu items found</td>
                            </tr>
                        <?php endif; ?>
                    </tbody>
                </table>
            </div>
        </div>
        <div class="card">
            <div class="card-header br-tp">
                <h3>Recent Orders</h3>
            </div>
            <div class="card-body">
                <table>
                    <thead>
                        <tr>
                            <th>Order ID</th>
                            <th>Customer</th>
                            <th>Status</th>
                        </tr>
                    </thead>
                    <tbody>
                        <?php if (isset($recentOrders) && count($recentOrders) > 0): ?>
                            <?php foreach ($recentOrders as $order): ?>
                                <tr>
                                    <td>#<?= $order['Order_ID'] ?></td>
                                    <td><?= htmlspecialchars($order['customer_name'] ?? 'N/A') ?></td>
                                    <td>
                                        <?php if ($order['Status'] == 'Completed'): ?>
                                            <span style="color: #03733F; background-color: rgba(3, 115, 63, 0.1); padding: 3px 8px; border-radius: 12px;">Completed</span>
                                        <?php elseif ($order['Status'] == 'Processing'): ?>
                                            <span style="color: #F28F16; background-color: rgba(242, 143, 22, 0.1); padding: 3px 8px; border-radius: 12px;">Processing</span>
                                        <?php elseif ($order['Status'] == 'Cancelled'): ?>
                                            <span style="color: #DC3545; background-color: rgba(220, 53, 69, 0.1); padding: 3px 8px; border-radius: 12px;">Cancelled</span>
                                        <?php else: ?>
                                            <span style="color: #495057; background-color: rgba(73, 80, 87, 0.1); padding: 3px 8px; border-radius: 12px;">
                                                <?= htmlspecialchars($order['Status']) ?>
                                            </span>
                                        <?php endif; ?>
                                    </td>
                                </tr>
                            <?php endforeach; ?>
                        <?php else: ?>
                            <tr>
                                <td colspan="3" class="text-center">No recent orders found</td>
                            </tr>
                        <?php endif; ?>
                    </tbody>
                </table>
            </div>
        </div>
    </div>
</div>
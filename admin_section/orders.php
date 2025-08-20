<?php
require_once __DIR__ . '/../config/databaseConnector.php';
require_once __DIR__ . '/Order.php';
$orderObj = new Order($conn);
$orders = $orderObj->getAll();
?>
<link rel="stylesheet" href="../assets/css/orders.css">
<div class="dashboard-content">
    <h1>
        <ion-icon name="cart-outline"></ion-icon>
        Orders
    </h1>
    <div class="card menu-card">
        <h2 class="card-title">All Orders</h2>
        <div class="card-body menu-table-wrapper">
            <table class="menu-table" id="ordersTable">
                <thead>
                    <tr>
                        <th>Order ID</th>
                        <th>Customer</th>
                        <th>Date/Time</th>
                        <th>Status</th>
                        <th>Total</th>
                        <th>Actions</th>
                    </tr>
                </thead>
                <tbody>
                    <?php if (count($orders) > 0): ?>
                        <?php foreach ($orders as $order): ?>
                            <tr>
                                <td>#<?= htmlspecialchars($order['Order_ID']) ?></td>
                                <td><?= htmlspecialchars(trim(($order['First_Name'] ?? '') . ' ' . ($order['Last_Name'] ?? ''))) ?: htmlspecialchars($order['Email']) ?></td>
                                <td><?= htmlspecialchars($order['Order_DateTime']) ?></td>
                                <td><span style="color: #03733F;"><?= htmlspecialchars($order['Status']) ?></span></td>
                                <td>₱<?= number_format($order['Total'], 2) ?></td>
                                <td>
                                    <button class="menu-btn edit-btn">
                                        <ion-icon name="eye-outline"></ion-icon> View
                                    </button>
                                    <button class="menu-btn btn-warning update-btn">
                                        <ion-icon name="create-outline"></ion-icon> Update
                                    </button>
                                </td>
                            </tr>
                        <?php endforeach; ?>
                    <?php else: ?>
                        <tr>
                            <td colspan="6" class="text-center">No orders found</td>
                        </tr>
                    <?php endif; ?>
                </tbody>
            </table>
        </div>
    </div>
</div>
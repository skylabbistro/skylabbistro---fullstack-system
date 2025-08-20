<?php
class OrdersSection
{
    private $conn;
    private $userId;
    public function __construct($conn, $userId)
    {
        $this->conn = $conn;
        $this->userId = $userId;
    }
    public function render()
    {
        ob_start();
        $conn = $this->conn;
        $userId = $this->userId;
        // Fetch customer ID for this user
        $customerId = null;
        $stmt = $conn->prepare("SELECT Customer_ID FROM customer WHERE User_ID = :userId");
        $stmt->bindParam(':userId', $userId);
        $stmt->execute();
        if ($row = $stmt->fetch(PDO::FETCH_ASSOC)) {
            $customerId = $row['Customer_ID'];
        }
        $orders = [];
        if ($customerId) {
            $stmt = $conn->prepare("SELECT o.*, GROUP_CONCAT(m.Dish_Name SEPARATOR ', ') as items
                FROM order_info o
                LEFT JOIN order_item oi ON o.Order_ID = oi.Order_ID
                LEFT JOIN menu_item m ON oi.Menu_Item_ID = m.Menu_Item_ID
                WHERE o.Customer_ID = :customerId
                GROUP BY o.Order_ID
                ORDER BY o.Order_DateTime DESC");
            $stmt->bindParam(':customerId', $customerId);
            $stmt->execute();
            $orders = $stmt->fetchAll(PDO::FETCH_ASSOC);
        }
?>
        <link rel="stylesheet" href="../assets/css/orders.css">
        <div class="dashboard-content">
            <div class="card">
                <div class="card-title">My Orders</div>
                <div style="overflow-x:auto;">
                    <table>
                        <thead>
                            <tr>
                                <th>Order ID</th>
                                <th>Date</th>
                                <th>Items</th>
                                <th>Total</th>
                                <th>Status</th>
                                <th>Actions</th>
                            </tr>
                        </thead>
                        <tbody>
                            <?php if (empty($orders)): ?>
                                <tr>
                                    <td colspan="6" class="text-center">No orders found.</td>
                                </tr>
                            <?php else: ?>
                                <?php foreach ($orders as $order): ?>
                                    <tr>
                                        <td>#<?= $order['Order_ID'] ?></td>
                                        <td><?= date('M d, Y - h:i A', strtotime($order['Order_DateTime'])) ?></td>
                                        <td><?= htmlspecialchars($order['items']) ?></td>
                                        <td>&#8369;<?= number_format($order['Total_Amount'], 2) ?></td>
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
                                        <td>
                                            <a href="#" class="btn btn-warning" aria-label="View Order"><ion-icon name="eye-outline"></ion-icon> View</a>
                                        </td>
                                    </tr>
                                <?php endforeach; ?>
                            <?php endif; ?>
                        </tbody>
                    </table>
                </div>
            </div>
        </div>
<?php
        return ob_get_clean();
    }
}

<?php
class Analytic
{
    private $conn;
    public function __construct($conn)
    {
        $this->conn = $conn;
    }

    // Get total revenue from payment table
    public function getTotalRevenue()
    {
        $stmt = $this->conn->query('SELECT SUM(Amount) as total FROM payment');
        $row = $stmt->fetch(PDO::FETCH_ASSOC);
        return $row['total'] ?? 0;
    }

    // Get total number of orders
    public function getTotalOrders()
    {
        $stmt = $this->conn->query('SELECT COUNT(*) as count FROM order_info');
        $row = $stmt->fetch(PDO::FETCH_ASSOC);
        return $row['count'] ?? 0;
    }

    // Get total number of customers
    public function getTotalCustomers()
    {
        $stmt = $this->conn->query('SELECT COUNT(*) as count FROM customer');
        $row = $stmt->fetch(PDO::FETCH_ASSOC);
        return $row['count'] ?? 0;
    }

    // Get top-selling menu items
    public function getTopMenuItems($limit = 5)
    {
        $limit = (int)$limit; // Sanitize
        $sql = "SELECT m.Dish_Name, COUNT(*) as orders
                FROM order_item oi
                JOIN menu_item m ON oi.Menu_Item_ID = m.Menu_Item_ID
                GROUP BY oi.Menu_Item_ID
                ORDER BY orders DESC
                LIMIT $limit";
        $stmt = $this->conn->prepare($sql);
        $stmt->execute();
        return $stmt->fetchAll(PDO::FETCH_ASSOC);
    }

    // Get customer growth (new users per day)
    public function getCustomerGrowth()
    {
        $stmt = $this->conn->query('SELECT DATE(u.Created_At) as date, COUNT(*) as count FROM users u WHERE u.Role = "user" GROUP BY DATE(u.Created_At) ORDER BY date ASC');
        return $stmt->fetchAll(PDO::FETCH_ASSOC);
    }
}

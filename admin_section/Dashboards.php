<?php
class Dashboards
{
    private $conn;
    public function __construct($conn)
    {
        $this->conn = $conn;
    }
    public function getTotalMenuItems()
    {
        $stmt = $this->conn->query("SELECT COUNT(*) as total FROM menu_item");
        $row = $stmt->fetch(PDO::FETCH_ASSOC);
        return $row['total'] ?? 0;
    }
    public function getTodayOrders()
    {
        $today = date('Y-m-d');
        $stmt = $this->conn->prepare("SELECT COUNT(*) as total FROM order_info WHERE DATE(Order_DateTime) = :today");
        $stmt->execute([':today' => $today]);
        $row = $stmt->fetch(PDO::FETCH_ASSOC);
        return $row['total'] ?? 0;
    }
    public function getTodayRevenue()
    {
        $today = date('Y-m-d');
        $sql = "SELECT COALESCE(SUM(Total_Amount), 0) as revenue 
                FROM invoice i
                JOIN order_info o ON i.Order_ID = o.Order_ID
                WHERE DATE(o.Order_DateTime) = :today";
        $stmt = $this->conn->prepare($sql);
        $stmt->execute([':today' => $today]);
        $row = $stmt->fetch(PDO::FETCH_ASSOC);
        return $row['revenue'] ?? 0;
    }
    public function getAvgRating()
    {
        $stmt = $this->conn->query("SELECT AVG(Rating) as avg_rating FROM feedback");
        $row = $stmt->fetch(PDO::FETCH_ASSOC);
        return $row['avg_rating'] ? number_format($row['avg_rating'], 1) : 'N/A';
    }
    public function getPopularItems($limit = 4)
    {
        $limit = (int)$limit;
        $sql = "SELECT m.Dish_Name, m.Category, COUNT(oi.Order_Item_ID) as order_count
                FROM menu_item m
                JOIN order_item oi ON m.Menu_Item_ID = oi.Menu_Item_ID
                GROUP BY m.Menu_Item_ID
                ORDER BY order_count DESC
                LIMIT $limit";
        $stmt = $this->conn->prepare($sql);
        $stmt->execute();
        return $stmt->fetchAll(PDO::FETCH_ASSOC);
    }
    public function getRecentOrders($limit = 4)
    {
        $limit = (int)$limit;
        $sql = "SELECT o.Order_ID, CONCAT(c.First_Name, ' ', c.Last_Name) as customer_name, o.Status
                FROM order_info o
                LEFT JOIN customer c ON o.Customer_ID = c.Customer_ID
                ORDER BY o.Order_DateTime DESC
                LIMIT $limit";
        $stmt = $this->conn->prepare($sql);
        $stmt->execute();
        return $stmt->fetchAll(PDO::FETCH_ASSOC);
    }
}

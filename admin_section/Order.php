<?php
class Order
{
    private $conn;
    public function __construct($conn)
    {
        $this->conn = $conn;
    }
    public function getAll()
    {
        $sql = "SELECT o.Order_ID, o.Order_DateTime, o.Status, c.First_Name, c.Last_Name, c.Email,
            (SELECT SUM(oi.Quantity * m.Price) FROM order_item oi JOIN menu_item m ON oi.Menu_Item_ID = m.Menu_Item_ID WHERE oi.Order_ID = o.Order_ID) as Total
            FROM order_info o
            LEFT JOIN customer c ON o.Customer_ID = c.Customer_ID
            ORDER BY o.Order_DateTime DESC";
        $stmt = $this->conn->query($sql);
        return $stmt->fetchAll(PDO::FETCH_ASSOC);
    }
    public function getById($id)
    {
        $sql = "SELECT o.*, c.First_Name, c.Last_Name, c.Email FROM order_info o LEFT JOIN customer c ON o.Customer_ID = c.Customer_ID WHERE o.Order_ID = ?";
        $stmt = $this->conn->prepare($sql);
        $stmt->execute([$id]);
        return $stmt->fetch(PDO::FETCH_ASSOC);
    }
    // Add more methods as needed (add, update, delete, etc.)
}

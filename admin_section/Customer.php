<?php
class Customer
{
    private $conn;
    public function __construct($conn)
    {
        $this->conn = $conn;
    }
    public function getAll()
    {
        $sql = "SELECT c.Customer_ID, c.First_Name, c.Last_Name, c.Phone, c.Email, u.Created_At, u.Role, u.Email as User_Email
            FROM customer c
            LEFT JOIN users u ON c.User_ID = u.User_ID
            ORDER BY u.Created_At DESC";
        $stmt = $this->conn->query($sql);
        return $stmt->fetchAll(PDO::FETCH_ASSOC);
    }
    public function getById($id)
    {
        $sql = "SELECT c.*, u.Created_At, u.Role, u.Email as User_Email FROM customer c LEFT JOIN users u ON c.User_ID = u.User_ID WHERE c.Customer_ID = ?";
        $stmt = $this->conn->prepare($sql);
        $stmt->execute([$id]);
        return $stmt->fetch(PDO::FETCH_ASSOC);
    }
    // Add more methods as needed (add, update, deactivate, etc.)
}

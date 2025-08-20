<?php
class Product
{
    private $conn;

    public function __construct($conn)
    {
        $this->conn = $conn;
    }

    // Fetch all products
    public function getAll()
    {
        $sql = "SELECT * FROM menu_item ORDER BY Dish_Name ASC";
        $stmt = $this->conn->query($sql);
        return $stmt->fetchAll(PDO::FETCH_ASSOC);
    }

    // Fetch a single product by ID
    public function getById($id)
    {
        $sql = "SELECT * FROM menu_item WHERE Menu_Item_ID = ?";
        $stmt = $this->conn->prepare($sql);
        $stmt->execute([$id]);
        return $stmt->fetch(PDO::FETCH_ASSOC);
    }
}

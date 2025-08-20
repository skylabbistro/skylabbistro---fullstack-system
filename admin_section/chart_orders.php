<?php
require_once __DIR__ . '/../config/databaseConnector.php';
header('Content-Type: application/json');

$sql = "SELECT DATE(Order_DateTime) as order_date, COUNT(*) as total_orders
        FROM order_info
        GROUP BY order_date
        ORDER BY order_date DESC
        LIMIT 14";
$stmt = $conn->query($sql);
$data = $stmt->fetchAll(PDO::FETCH_ASSOC);

echo json_encode($data);

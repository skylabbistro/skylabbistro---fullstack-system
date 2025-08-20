<?php
require_once __DIR__ . '/../config/databaseConnector.php';
header('Content-Type: application/json');

$sql = "SELECT DATE(Order_DateTime) as order_date, SUM(
    (SELECT SUM(oi.Quantity * m.Price)
     FROM order_item oi
     JOIN menu_item m ON oi.Menu_Item_ID = m.Menu_Item_ID
     WHERE oi.Order_ID = o.Order_ID)
) as total_revenue
FROM order_info o
GROUP BY order_date
ORDER BY order_date DESC
LIMIT 14";
$stmt = $conn->query($sql);
$data = $stmt->fetchAll(PDO::FETCH_ASSOC);

echo json_encode($data);

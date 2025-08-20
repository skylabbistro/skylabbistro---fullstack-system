<?php
require_once '../config/databaseConnector.php';
require_once '../config/authentication.php';
require_once '../user_section/OrdersSection.php';
if (session_status() === PHP_SESSION_NONE) {
    session_start();
}
$userId = $_SESSION['user_id'] ?? null;
$ordersSection = new OrdersSection($conn, $userId);
echo $ordersSection->render();

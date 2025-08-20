<?php
require_once __DIR__ . '/../config/databaseConnector.php';

$category = $_GET['category'] ?? 'All';
$page = max(1, intval($_GET['page'] ?? 1));
$perPage = 6;
$offset = ($page - 1) * $perPage;

// Build query
$params = [];
$sql = "SELECT * FROM menu_item";
if ($category !== 'All') {
    $sql .= " WHERE Category = ?";
    $params[] = $category;
}
$sql .= " ORDER BY Dish_Name ASC LIMIT $perPage OFFSET $offset";

$stmt = $conn->prepare($sql);
$stmt->execute($params);
$products = $stmt->fetchAll(PDO::FETCH_ASSOC);

// Get total count for pagination
$countSql = "SELECT COUNT(*) FROM menu_item";
if ($category !== 'All') {
    $countSql .= " WHERE Category = ?";
}
$countStmt = $conn->prepare($countSql);
$countStmt->execute($params);
$total = $countStmt->fetchColumn();

echo json_encode([
    'products' => $products,
    'total' => $total,
    'perPage' => $perPage,
    'page' => $page
]);

<?php
require_once '../config/databaseConnector.php';
require_once '../user_section/LocationSection.php';
if (session_status() === PHP_SESSION_NONE) {
    session_start();
}
$userId = $_SESSION['user_id'] ?? null;
$locationSection = new LocationSection($conn, $userId);
echo $locationSection->render();

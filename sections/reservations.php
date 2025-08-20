<?php
require_once '../config/databaseConnector.php';
require_once '../user_section/ReservationsSection.php';
if (session_status() === PHP_SESSION_NONE) {
    session_start();
}
$userId = $_SESSION['user_id'] ?? null;
$reservationsSection = new ReservationsSection($conn, $userId);
echo $reservationsSection->render();

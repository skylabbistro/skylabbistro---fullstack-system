<?php

$host = 'localhost';
$user = 'root';
$password = '';
$dbname = 'mini_hotel';

try {
    $conn = new PDO("mysql:host=$host;dbname=$dbname", $user, $password);
    $conn->setAttribute(PDO::ATTR_ERRMODE, PDO::ERRMODE_EXCEPTION);
    //echo "Connected successfully";
} catch (PDOException $e) {
    $date = date('Y-m-d H:i:s');
    $error = "Database Connection failed: " . $e->getMessage();
    file_put_contents(__DIR__ . '/error_log.txt', "[$date] $error\n", FILE_APPEND);
    die($error);
}

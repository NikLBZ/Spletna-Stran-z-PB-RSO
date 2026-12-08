<?php
$host = 'localhost';
$database = 'spletnastran';
$dbUsername = 'root';
$dbPassword = '';

$pdo = new PDO(
    "mysql:host=$host;dbname=$database;charset=utf8mb4",
    $dbUsername,
    $dbPassword
);

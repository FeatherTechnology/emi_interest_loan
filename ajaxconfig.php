<?php
/** @var PDO $pdo */
$timeZoneQry = "SET time_zone = '+5:30' ";

try {
    $pdo = new PDO("mysql:host=localhost;dbname=emi_finance;charset=utf8mb4", "root", "");
    $pdo->setAttribute(PDO::ATTR_ERRMODE, PDO::ERRMODE_EXCEPTION);

    $pdo->exec("SET time_zone = '+5:30'");
} 
catch (PDOException $e) {
    die("Connection Failed: " . $e->getMessage());
}
	
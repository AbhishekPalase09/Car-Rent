<?php
ini_set('display_errors', 1);
ini_set('display_startup_errors', 1);
error_reporting(E_ALL);


// config.php
session_start();

$db_host = 'sql204.infinityfree.com';
$db_name = 'if0_41172261_car_rental';
$db_user = 'if0_41172261';
$db_pass = 'UmPwtSbapTh7wx4'; // change if your MySQL root has password

try {
    $pdo = new PDO(
        "mysql:host=$db_host;dbname=$db_name;charset=utf8mb4",
        $db_user,
        $db_pass,
        [PDO::ATTR_ERRMODE => PDO::ERRMODE_EXCEPTION]
    );
} catch (PDOException $e) {
    die("DB Connection failed: " . $e->getMessage());
}

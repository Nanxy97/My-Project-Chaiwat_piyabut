<?php
$host = "localhost";
$dbname = "registration_system";   // ชื่อฐานข้อมูล
$user = "root";
$pass = "";


$userConn = new PDO("mysql:host=localhost;dbname=registration_system;charset=utf8", "root", "");
$userConn->setAttribute(PDO::ATTR_ERRMODE, PDO::ERRMODE_EXCEPTION);


try {
    $conn = new PDO(
        "mysql:host=$host;dbname=$dbname;charset=utf8",
        $user,
        $pass
    );
    $conn->setAttribute(PDO::ATTR_ERRMODE, PDO::ERRMODE_EXCEPTION);
} catch (PDOException $e) {
    die("Connection failed: " . $e->getMessage());
}
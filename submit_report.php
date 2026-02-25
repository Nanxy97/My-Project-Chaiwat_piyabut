<?php
require_once './auth.php';
require_once './config/db.php';

$title  = $_POST['title'];
$detail = $_POST['detail'];
$userId = $_SESSION['user_id'];

$stmt = $conn->prepare("
    INSERT INTO reports (user_id, title, detail)
    VALUES (?, ?, ?)
");
$stmt->execute([$userId, $title, $detail]);

header("Location: Homepage.php");
exit;

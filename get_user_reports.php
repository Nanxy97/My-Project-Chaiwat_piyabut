<?php
require 'db.php';
session_start();

$user_id = $_SESSION['user_id']; // 🔧 แก้ให้ตรงระบบ login คุณ

$stmt = $pdo->prepare("
    SELECT hardware, status, created_at
    FROM reports
    WHERE user_id = ?
    ORDER BY created_at DESC
    LIMIT 5
");
$stmt->execute([$user_id]);

$result = [];
while ($row = $stmt->fetch(PDO::FETCH_ASSOC)) {
    $result[] = [
        'hardware' => $row['hardware'],
        'status' => $row['status'],
        'created_at' => date('d/m/Y H:i', strtotime($row['created_at']))
    ];
}

echo json_encode($result);

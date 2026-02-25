<?php
require "./config/db-report.php";

$stmt = $conn->prepare("
    SELECT COUNT(*) 
    FROM notifications
    WHERE user_role = 'admin'
    AND is_read = 0
");
$stmt->execute();

$count = $stmt->fetchColumn();

echo json_encode(['count' => $count]);

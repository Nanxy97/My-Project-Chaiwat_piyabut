<?php
session_start();
require "./config/db-report.php";

if (!isset($_SESSION['user_id'])) {
    header("Location: signin.php");
    exit;
}

$userId = $_SESSION['user_id'];
$id = $_GET['id'] ?? null;

if (!$id) {
    header("Location: status.php?delete=error");
    exit;
}

/* ลบได้เฉพาะ
   - งานของตัวเอง
   - status = pending
*/
$stmt = $conn->prepare("
    DELETE FROM reports
    WHERE id = ?
      AND user_id = ?
      AND status = 'pending'
");

$success = $stmt->execute([$id, $userId]);

if ($success && $stmt->rowCount() > 0) {
    header("Location: status.php?delete=success");
} else {
    header("Location: status.php?delete=error");
}
exit;

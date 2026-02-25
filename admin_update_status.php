<?php
session_start();
require "./config/db-report.php";

$report_id = $_POST['report_id'];
$status = $_POST['status'];

/* 1. อัปเดตสถานะ */
$stmt = $conn->prepare("
    UPDATE reports
    SET status = :status
    WHERE id = :report_id
");
$stmt->execute([
    'status' => $status,
    'report_id' => $report_id
]);

/* 2. ดึง user_id ของเจ้าของงาน */
$stmt = $conn->prepare("
    SELECT user_id
    FROM reports
    WHERE id = :report_id
");
$stmt->execute(['report_id' => $report_id]);
$user_id = $stmt->fetchColumn();

/* 3. สร้าง notification ให้ user */
$message = match ($status) {
    'in_progress' => 'เจ้าหน้าที่กำลังดำเนินการซ่อม',
    'completed'   => 'การซ่อมเสร็จสิ้นแล้ว',
    default       => 'สถานะงานซ่อมมีการเปลี่ยนแปลง'
};

$stmt = $conn->prepare("
    INSERT INTO notifications (user_id, role, report_id, message, created_at)
    VALUES (:user_id, 'user', :report_id, :message, NOW())
");

$stmt->execute([
    'user_id' => $user_id,
    'report_id' => $report_id,
    'message' => $message
]);

header("Location: admin_dashboard.php");
exit;
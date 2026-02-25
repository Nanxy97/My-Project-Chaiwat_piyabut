<?php
require "./config/db-report.php";

// ลบงานที่เสร็จสิ้นเกิน 1 นาที
$stmt = $conn->prepare("DELETE FROM reports WHERE status = 'เสร็จสิ้น' AND completed_at <= (NOW() - INTERVAL 1 MINUTE)");
$stmt->execute();
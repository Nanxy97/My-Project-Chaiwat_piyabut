<?php
session_start();
require "./config/db-report.php";

if ($_SERVER['REQUEST_METHOD'] === 'POST') {

    $reportId = $_POST['id'];
    $note = $_POST['note'] ?? '';
    $technicianId = $_SESSION['user_id'];

    try {

        // ป้องกันกดซ้ำ (ช่างทำงานเดิม)
        $check = $conn->prepare("
            SELECT id FROM report_technician 
            WHERE report_id = ?
        ");
        $check->execute([$reportId]);

        if ($check->fetch()) {
            $_SESSION['tech_error'] = "งานนี้ถูกบันทึกแล้ว";
            header("Location: web_technician.php");
            exit;
        }

        // บันทึกว่างานเสร็จ
        $stmt = $conn->prepare("
            INSERT INTO report_technician
            (report_id, technician_id, note, done_at)
            VALUES (?, ?, ?, NOW())
        ");

        $stmt->execute([$reportId, $technicianId, $note]);

        $_SESSION['tech_success'] = true;

    } catch (PDOException $e) {
        $_SESSION['tech_error'] = $e->getMessage();
    }

    header("Location: web_technician.php");
    exit;
}
?>

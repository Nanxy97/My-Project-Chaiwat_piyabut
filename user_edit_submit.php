<?php
session_start();
require "./config/db-report.php";

if (!isset($_SESSION['user_id'])) {
    header("Location: signin.php");
    exit;
}

$userId = $_SESSION['user_id'];

$id          = $_POST['id'];
$report_name = $_POST['report_name'];
$contact     = $_POST['contact'];
$room        = $_POST['room'];
$desk        = $_POST['desk'];
$program     = $_POST['program'] ?? null;
$hardware    = $_POST['hardware'] ?? null;
$detail      = $_POST['detail'];

/* ===============================
   จัดการรูป (ถ้ามีอัปโหลดใหม่)
================================ */
$imageSql = '';
$params = [
    $report_name,
    $contact,
    $room,
    $desk,
    $program,
    $hardware,
    $detail
];

if (!empty($_FILES['image']['name'])) {

    $ext = pathinfo($_FILES['image']['name'], PATHINFO_EXTENSION);
    $newName = uniqid() . '.' . $ext;
    move_uploaded_file($_FILES['image']['tmp_name'], "uploads/" . $newName);

    $imageSql = ", image = ?";
    $params[] = $newName;
}

/* ===============================
   UPDATE (เฉพาะงานตัวเอง + pending)
================================ */
$sql = "
    UPDATE reports SET
        report_name = ?,
        contact     = ?,
        room        = ?,
        desk        = ?,
        program     = ?,
        hardware    = ?,
        detail      = ?
        $imageSql
    WHERE id = ? AND user_id = ? AND status = 'pending'
";

$params[] = $id;
$params[] = $userId;

$stmt = $conn->prepare($sql);
$success = $stmt->execute($params);

if ($success && $stmt->rowCount() > 0) {
    header("Location: status.php?edit=success&t=" . time());
} else {
    header("Location: status.php?edit=error");
}
exit;

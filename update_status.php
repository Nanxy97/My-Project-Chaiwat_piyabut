<?php
require './config/db-report.php';

if ($_SERVER['REQUEST_METHOD'] !== 'POST') {
    exit('invalid');
}

/* =========================
   MODE (status / note)
========================= */
$mode = $_POST['mode'] ?? 'status';
$id = $_POST['id'] ?? null;

if (!$id) exit('no id');


/* =========================
   1) ADMIN NOTE
========================= */
if ($mode === 'note') {

    $note = $_POST['admin_note'] ?? '';

    $stmt = $conn->prepare("
        UPDATE reports 
        SET admin_note = ?
        WHERE id = ?
    ");
    $stmt->execute([$note, $id]);

    echo "success";
    exit;
}


/* =========================
   2) CHANGE STATUS
========================= */

$status = $_POST['status'] ?? null;
if (!$status) exit('no status');


/* ตั้งเวลาเมื่อเสร็จ */
if ($status === 'completed') {

    $stmt = $conn->prepare("
        UPDATE reports 
        SET status = ?, completed_at = NOW(), is_selected = 0
        WHERE id = ?
    ");
    $stmt->execute([$status, $id]);

} else {

    $stmt = $conn->prepare("
        UPDATE reports 
        SET status = ?, completed_at = NULL
        WHERE id = ?
    ");
    $stmt->execute([$status, $id]);
}


/* =========================
   แจ้งเตือน USER
========================= */

/* ดึง user_id ของเจ้าของงาน */
$stmt = $conn->prepare("SELECT user_id FROM reports WHERE id = ?");
$stmt->execute([$id]);
$user = $stmt->fetch(PDO::FETCH_ASSOC);

if ($user) {

    $message = match($status) {
        'pending' => 'งานของคุณถูกตั้งเป็น รอดำเนินการ',
        'in_progress' => 'งานของคุณกำลังดำเนินการซ่อม',
        'completed' => 'งานของคุณซ่อมเสร็จแล้ว กรุณาตรวจสอบ',
        default => 'สถานะงานถูกอัปเดต'
    };

    $stmt = $conn->prepare("
        INSERT INTO notifications (user_id, role, report_id, message)
        VALUES (?, 'user', ?, ?)
    ");

    $stmt->execute([
        $user['user_id'],
        $id,
        $message
    ]);
}

echo "success";
exit;
?>

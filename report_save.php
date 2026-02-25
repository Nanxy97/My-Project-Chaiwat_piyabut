<?php
error_reporting(E_ALL);
ini_set('display_errors', 1);

session_start();
require "./config/db-report.php";


/* เชื่อมฐานข้อมูลผู้ใช้ */
$pdoUser = new PDO(
    "mysql:host=localhost;dbname=registration_system;charset=utf8",
    "root",
    ""
);
$pdoUser->setAttribute(PDO::ATTR_ERRMODE, PDO::ERRMODE_EXCEPTION);
/* ===============================
   0. ตรวจสอบการล็อกอิน
================================ */
if (!isset($_SESSION['user_id'])) {
    header("Location: signin.php");
    exit;
}

$user_id = $_SESSION['user_id'];

/* ===============================
   0.1 ดึงรหัสนักศึกษาจาก users
================================ */
$userStmt = $pdoUser->prepare("SELECT studen_id FROM users WHERE id = ?");
$userStmt->execute([$user_id]);
$userData = $userStmt->fetch(PDO::FETCH_ASSOC);

if (!$userData) {
    die("ไม่พบข้อมูลผู้ใช้ (session ไม่ถูกต้อง)");
}

$student_id = $userData['studen_id'];


/* ===============================
   1. ตรวจสอบข้อมูลที่จำเป็น
================================ */
if (empty($_POST['report_name']) || empty($_POST['room']) || empty($_POST['desk'])) {
    echo "<script>alert('กรุณากรอกข้อมูลให้ครบ');history.back();</script>";
    exit;
}


/* ===============================
   2. ตรวจสอบแจ้งซ้ำ (แยกตาม user)
================================ */
$checkSql = "
    SELECT COUNT(*) 
    FROM reports
    WHERE user_id = :user_id
      AND room = :room
      AND desk = :desk
      AND status IN ('pending', 'in_progress')
";

$checkStmt = $conn->prepare($checkSql);
$checkStmt->execute([
    ':user_id' => $user_id,
    ':room' => $_POST['room'],
    ':desk' => $_POST['desk']
]);

if ($checkStmt->fetchColumn() > 0) {
    echo "<script>
        alert('คุณได้แจ้งซ่อมโต๊ะนี้ไว้แล้ว กรุณารอเจ้าหน้าที่ดำเนินการ');
        window.history.back();
    </script>";
    exit;
}


/* ===============================
   3. อัปโหลดรูป (ปลอดภัย)
================================ */
$imageName = null;

if (!empty($_FILES['image']['name']) && $_FILES['image']['error'] === 0) {

    $allowed = ['jpg', 'jpeg', 'png', 'webp'];
    $ext = strtolower(pathinfo($_FILES['image']['name'], PATHINFO_EXTENSION));

    if (!in_array($ext, $allowed)) {
        echo "<script>alert('อนุญาตเฉพาะไฟล์รูปภาพ jpg, png, webp');history.back();</script>";
        exit;
    }

    if ($_FILES['image']['size'] > 5 * 1024 * 1024) {
        echo "<script>alert('ไฟล์ใหญ่เกิน 5MB');history.back();</script>";
        exit;
    }

    $imageName = time() . "_" . bin2hex(random_bytes(5)) . "." . $ext;
    move_uploaded_file($_FILES['image']['tmp_name'], "uploads/" . $imageName);
}


/* ===============================
   4. บันทึกแจ้งซ่อม
================================ */
$sql = "
    INSERT INTO reports
    (user_id, report_name, contact, room, desk, program, hardware, detail, image, created_at)
    VALUES
    (:user_id, :report_name, :contact, :room, :desk, :program, :hardware, :detail, :image, NOW())
";

$stmt = $conn->prepare($sql);
$stmt->execute([
    ':user_id'     => $user_id,
    ':report_name' => $_POST['report_name'],
    ':contact'     => $student_id,
    ':room'        => $_POST['room'],
    ':desk'        => $_POST['desk'],
    ':program'     => $_POST['program'] ?? null,
    ':hardware'    => $_POST['hardware'] ?? null,
    ':detail'      => $_POST['detail'] ?? null,
    ':image'       => $imageName
]);

$report_id = $conn->lastInsertId();


/* ===============================
   5. แจ้งเตือน ADMIN
================================ */
$conn->prepare("
    INSERT INTO notifications (user_id, role, report_id, message, created_at)
    VALUES (NULL, 'admin', ?, 'มีรายการแจ้งซ่อมใหม่', NOW())
")->execute([$report_id]);


/* ===============================
   6. แจ้งเตือน USER
================================ */
$conn->prepare("
    INSERT INTO notifications (user_id, role, report_id, message, created_at)
    VALUES (?, 'user', ?, 'คุณได้แจ้งซ่อมเรียบร้อยแล้ว', NOW())
")->execute([$user_id, $report_id]);


/* ===============================
   7. เสร็จสิ้น
================================ */
header("Location: status.php?success=1");
exit;
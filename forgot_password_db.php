<?php
session_start();
require_once './config/db.php';

$student_id = $_POST['student_id'];
$password   = $_POST['password'];
$c_password = $_POST['c_password'];

if (empty($student_id) || empty($password) || empty($c_password)) {
    $_SESSION['error'] = 'กรุณากรอกข้อมูลให้ครบ';
    header("location: forgot_password.php");
    exit;
}

if ($password !== $c_password) {
    $_SESSION['error'] = 'รหัสผ่านไม่ตรงกัน';
    header("location: forgot_password.php");
    exit;
}

// 🔍 ตรวจสอบรหัสนักศึกษา
$stmt = $conn->prepare("SELECT id FROM users WHERE email = :student_id");
$stmt->bindParam(":student_id", $student_id);
$stmt->execute();

if ($stmt->rowCount() == 0) {
    $_SESSION['error'] = 'ไม่พบรหัสนักศึกษานี้ในระบบ';
    header("location: forgot_password.php");
    exit;
}

$newPassword = password_hash($password, PASSWORD_DEFAULT);

// 🔄 อัปเดตรหัสผ่าน
$update = $conn->prepare("
    UPDATE users 
    SET password = :password 
    WHERE email = :student_id
");
$update->bindParam(":password", $newPassword);
$update->bindParam(":student_id", $student_id);
$update->execute();

$_SESSION['success'] = 'เปลี่ยนรหัสผ่านเรียบร้อยแล้ว';
header("location: signin.php");
exit;
?>

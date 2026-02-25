<?php
session_start();
require_once __DIR__ . '/config/db.php';

if ($_SERVER["REQUEST_METHOD"] !== "POST") {
    header("location: signin.php");
    exit;
}

$studen_id = trim($_POST['studen_id'] ?? '');
$password = trim($_POST['password'] ?? '');

if ($studen_id === '') {
    $_SESSION['error'] = 'กรุณากรอกรหัสนักศึกษา';
    header("location: signin.php");
    exit;
}

if ($password === '') {
    $_SESSION['error'] = 'กรุณากรอกรหัสผ่าน';
    header("location: signin.php");
    exit;
}

try {

    $stmt = $conn->prepare("
        SELECT id, password, urole 
        FROM users 
        WHERE studen_id = :studen_id
        LIMIT 1
    ");

    $stmt->execute(['studen_id' => $studen_id]);
    $user = $stmt->fetch(PDO::FETCH_ASSOC);

    if (!$user) {
        $_SESSION['error'] = 'ไม่พบบัญชีผู้ใช้';
        header("location: signin.php");
        exit;
    }

    if (!password_verify($password, $user['password'])) {
        $_SESSION['error'] = 'รหัสผ่านไม่ถูกต้อง';
        header("location: signin.php");
        exit;
    }

    // LOGIN SUCCESS
    session_regenerate_id(true);
    $_SESSION['user_id'] = $user['id'];
    $_SESSION['role'] = $user['urole'];

    // redirect ตาม role
    if ($user['urole'] === 'admin') {
        header("location: admin.php");
    } elseif ($user['urole'] === 'technician') {
        header("location: web_technician.php");
    } else {
        header("location: Homepage.php");
    }

    exit;

} catch (PDOException $e) {
    die("Database error: " . $e->getMessage());
}
<?php 

session_start();
require_once './config/db.php';

if (isset($_POST['signup'])) {

    $firstname  = trim($_POST['firstname']);
    $lastname   = trim($_POST['lastname']);
    $studen_id  = trim($_POST['studen_id']); // เปลี่ยนจาก email
    $password   = $_POST['password'];
    $c_password = $_POST['c_password'];
    $urole = 'user';

    // ตรวจสอบข้อมูล
    if (empty($firstname)) {
        $_SESSION['error'] = 'กรุณากรอกชื่อ';
        header("location: signup.php");
        exit();
    } 
    else if (empty($lastname)) {
        $_SESSION['error'] = 'กรุณากรอกนามสกุล';
        header("location: signup.php");
        exit();
    } 
    else if (empty($studen_id)) {
        $_SESSION['error'] = 'กรุณากรอกรหัสนักศึกษา';
        header("location: signup.php");
        exit();
    } 
    else if (empty($password)) {
        $_SESSION['error'] = 'กรุณากรอกรหัสผ่าน';
        header("location: signup.php");
        exit();
    } 
    else if (strlen($password) < 5 || strlen($password) > 20) {
        $_SESSION['error'] = 'รหัสผ่านต้องมีความยาว 5-20 ตัวอักษร';
        header("location: signup.php");
        exit();
    } 
    else if ($password !== $c_password) {
        $_SESSION['error'] = 'รหัสผ่านไม่ตรงกัน';
        header("location: signup.php");
        exit();
    }

    try {

        // เช็ครหัสนักศึกษาซ้ำ
        $check = $conn->prepare("SELECT id FROM users WHERE studen_id = :studen_id LIMIT 1");
        $check->bindParam(":studen_id", $studen_id);
        $check->execute();

        if ($check->fetch()) {
            $_SESSION['warning'] = "มีรหัสนักศึกษานี้อยู่ในระบบแล้ว";
            header("location: signup.php");
            exit();
        }

        // เข้ารหัสผ่าน
        $passwordHash = password_hash($password, PASSWORD_DEFAULT);

        // เพิ่มข้อมูล
        $stmt = $conn->prepare("
            INSERT INTO users(firstname, lastname, studen_id, password, urole) 
            VALUES(:firstname, :lastname, :studen_id, :password, :urole)
        ");

        $stmt->bindParam(":firstname", $firstname);
        $stmt->bindParam(":lastname", $lastname);
        $stmt->bindParam(":studen_id", $studen_id);
        $stmt->bindParam(":password", $passwordHash);
        $stmt->bindParam(":urole", $urole);

        $stmt->execute();

        $_SESSION['success'] = "สมัครสมาชิกเรียบร้อยแล้ว!";
        header("location: signin.php");
        exit();

    } catch(PDOException $e) {
        die("Database error: " . $e->getMessage());
    }
}
?>
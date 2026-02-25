<?php session_start(); ?>
<!DOCTYPE html>
<html lang="th">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
    <link
        href="https://fonts.googleapis.com/css2?family=Mitr:wght@200;300;400;500;600;700&family=Noto+Sans+Thai:wght@100..900&display=swap"
        rel="stylesheet">
    <title>ตั้งรหัสผ่านใหม่</title>
        <link rel="stylesheet" href="css/forgot.css?v=2026-01-28">

</head>

<body class="dot-bg">
<div class="container">
    <h1>ตั้งรหัสผ่านใหม่ 🔑</h1>

    <?php if (isset($_SESSION['error'])) { ?>
        <div class="alert alert-danger">
            <?= $_SESSION['error']; unset($_SESSION['error']); ?>
        </div>
    <?php } ?>

    <?php if (isset($_SESSION['success'])) { ?>
        <div class="alert alert-success">
            <?= $_SESSION['success']; unset($_SESSION['success']); ?>
        </div>
    <?php } ?>

    <form action="forgot_password_db.php" method="post">
        <div class="form-group">
            <label>รหัสนักศึกษา ✉️</label>
            <input type="text" class="form-control" name="student_id" placeholder="กรอกรหัสนักศึกษา">
            
        </div>

        <div class="form-group">
            <label>รหัสผ่านใหม่ 🔐</label>
            <input type="password" name="password" class="form-control"placeholder="กรุณากรอกรหัสผ่านใหม่" required>
        </div>

        <div class="form-group">
            <label>ยืนยันรหัสผ่าน 🔐</label>
            <input type="password" name="c_password" class="form-control" placeholder="กรุณากยืนยันรหัสผ่าน"required>
        </div>

        <button type="submit" class="btn">บันทึกรหัสผ่านใหม่</button>
    </form>

    <p><a href="signin.php">← กลับไปหน้าเข้าสู่ระบบ</a></p>
</div>
</body>
</html>

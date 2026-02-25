<?php session_start(); ?>

<!DOCTYPE html>
<html lang="en">

<head>
    <meta charset="UTF-8">
    <meta http-equiv="X-UA-Compatible" content="IE=edge">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
    <link
        href="https://fonts.googleapis.com/css2?family=Mitr:wght@200;300;400;500;600;700&family=Noto+Sans+Thai:wght@100..900&display=swap"
        rel="stylesheet">
    <title>Login</title>
    <link rel="stylesheet" href="css/singin.css?v=2026-01-28">
</head>

<body class="dot-bg">

    <div class="container">
        <h1 class="">เข้าสู่ระบบ</h1>
        <form action="signin_db.php" method="post">
            <?php if (isset($_SESSION['error'])) { ?>
                <div class="alert alert-danger" role="alert">
                    <?php
                    echo $_SESSION['error'];
                    unset($_SESSION['error']);
                    ?>
                </div>
            <?php } ?>
            <?php if (isset($_SESSION['success'])) { ?>
                <div class="alert alert-success" role="alert">
                    <?php
                    echo $_SESSION['success'];
                    unset($_SESSION['success']);
                    ?>
                </div>
            <?php } ?>

            <div class="form-group">
                <label for="email">รหัสนักศึกษา ✉️</label>
                <input type="text" name="studen_id" class="form-control"placeholder="กรุณากรอกรหัสนักศึกษา">
                
            </div>
            <div class="form-group">
                <label for="password">รหัสผ่าน 🔐</label>
                <input type="password" class="form-control" placeholder="กรุณากรอกรหัสผ่าน" name="password" required>
            </div>
            <p style="margin-top:5px; text-align:Right;">
                <a href="forgot_password.php">ลืมรหัสผ่าน?</a>
            </p>
            <button type="submit" name="signin" class="btn">เข้าสู่ระบบ</button>
        </form>
        <p>ยังไม่เป็นสมาชิกใช่ไหม คลิ๊กที่นี่เพื่อ <a href="signup.php">สมัครสมาชิก</a></p>
    </div>

</body>

</html>
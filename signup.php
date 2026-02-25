<?php

session_start();
require_once './config/db.php';

?>

<!DOCTYPE html>
<html lang="en">

<head>
    <meta charset="UTF-8">
    <meta http-equiv="X-UA-Compatible" content="IE=edge">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
    <link href="https://fonts.googleapis.com/css2?family=Mitr:wght
        @200;300;400;500;600;700&family=Noto+Sans+Thai:wght@100..900&display=swap" rel="stylesheet">
    <link rel="stylesheet" href="css/signup.css?v=2026-01-28">
    <title>สมัครสมาชิก</title>
</head>

<body class="dot-bg">

    <div class="container">
        <h1 class="">สมัครสมาชิก</h1>
        <form action="signup_db.php" method="post">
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
            <?php if (isset($_SESSION['warning'])) { ?>
                <div class="alert alert-warning" role="alert">
                    <?php
                    echo $_SESSION['warning'];
                    unset($_SESSION['warning']);
                    ?>
                </div>
            <?php } ?>

            <div class="form-group">
                <label for="firstname">ชื่อ</label>
                <input type="text" class="form-control" name="firstname" placeholder="กรุณากรอกชื่อ">
            </div>
            <div class="form-group">
                <label for="lastname">นามสกุล</label>
                <input type="text" class="form-control" name="lastname" placeholder="กรุณากรอกนามสกุล">
            </div>
            <div class="form-group">
                <label for="studen_id">รหัสนักศึกษา</label>
                <input type="text" class="form-control" name="studen_id" id="studen_id"
                    placeholder="กรุณากรอกรหัสนักศึกษา" required>
            </div>

            <div class="form-group">
                <label for="password">รหัสผ่าน</label>
                <input type="password" class="form-control" name="password" placeholder="กรุณากรอกรหัสผ่าน">
            </div>
            <div class="form-group">
                <label for="confirm password">ยืนยันรหัสผ่าน</label>
                <input type="password" class="form-control" name="c_password" placeholder="ยืนยันรหัสผ่าน">
            </div>
            <button type="submit" name="signup" class="btn">สมัครสมาชิก</button>

        </form>
        <p>เป็นสมาชิกแล้วใช่ไหม คลิ๊กที่นี่เพื่อ <a href="signin.php">เข้าสู่ระบบ</a></p>
    </div>

</body>

</html>
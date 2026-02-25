<?php
require_once './auth.php';          // ตรวจ login + session_start()
require_once './config/db.php';     // ตัวแปร $conn

// เช็ค session ให้ชัวร์
if (!isset($_SESSION['user_id'])) {
    header("Location: signin.php");
    exit;
}

$userId = $_SESSION['user_id'];
?>
<!DOCTYPE html>
<html lang="th">

<head>
    <meta charset="UTF-8">
    <title>Homepage</title>
    <link href="https://unpkg.com/aos@2.3.1/dist/aos.css" rel="stylesheet">
    <link rel="stylesheet" href="./css/homepage.css">
    <link rel="stylesheet" href="./css/footer.css">
    <link rel="stylesheet" href="./css/navbar.css">


</head>

<body class="dot-bg">

    <header class="main-header">
        <div class="logo-area">
            <button class="menu-toggle" id="menuOpen" aria-label="open menu">
                <img src="img/menu-bar.png" width="30" height="30">
            </button>

            <button class="menu-close" id="menuClose" aria-label="close menu">
                <img src="img/menu-close.png" width="30" height="30">
            </button>

            <a href="#" class="logo-link">
                <img src="img/logo.png" width="70" height="70">
                <span class="logo-text">
                    เว็บไซต์แจ้งซ่อมอุปกรณ์และซอฟต์แวร์คอมพิวเตอร์<br>
                    แผนกเทคโนโลยีสารสนเทศ วิทยาลัยเทคนิคสิงห์บุรี
                </span>
            </a>
        </div>

        <nav class="main-nav" id="mainNav">
            <ul class="nav-list">
                <li class="nav-item"><a href="Homepage.php" class="nav-link">หน้าหลัก</a></li>
                <li class="nav-item"><a href="report.php" class="nav-link">แจ้งซ่อม</a></li>
                <li class="nav-item"><a href="status.php" class="nav-link">ตรวจเช็คสถานะ</a></li>
                <li class="nav-item"><a href="history.php" class="nav-link">ประวัติการแจ้งซ่อม</a></li>
                
            </ul>
        </nav>

        <!-- ✅ ปุ่ม Login / Sign Up -->
        <div class="auth-buttons">
            <?php if (!isset($_SESSION['user_id'])): ?>

                <!-- 🔓 ยังไม่ล็อคอิน -->
                <a href="signin.php" class="btn-login">เข้าสู่ระบบ</a>
                <a href="signup.php" class="btn-signup">สมัครสมาชิก</a>

            <?php else: ?>

                <!-- 🔐 ล็อคอินแล้ว -->
                
                <a href="logout.php" class="btn-logout">ออกจากระบบ</a>

            <?php endif; ?>
        </div>


        <div class="nav-overlay" id="navOverlay"></div>
    </header>


    <div data-aos="fade-right">
        <main>
            <div class="section">
                <?php include 'section.php'; ?>
            </div>
        </main>
    </div>

    <?php include 'footer.php'; ?>
    <script src="https://unpkg.com/aos@2.3.1/dist/aos.js"></script>
    <script>
        AOS.init();
    </script>
</body>

</html>
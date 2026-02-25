
<!DOCTYPE html>
<html lang="en">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
    <link href="https://fonts.googleapis.com/css2?family=Noto+Sans+Thai:wght@100..900&display=swap" rel="stylesheet">
    <title>Document</title>
    <link rel="stylesheet" href="css\navbar.css">
</head>

<body>

    <header class="main-header">
        <div class="logo-area">
            <button class="menu-toggle" id="menuOpen" aria-label="open menu">
                <img src="img/menu-bar.png" width="30" height="30">
            </button>

            <button class="menu-close" id="menuClose" aria-label="close menu">
                <img src="img/menu-close.png" width="30px" height="30pxs">
            </button>


            <a href="#" class="logo-link">
                <img src="img/logo.png" width="70px" height="70px">
                <span class="logo-text">เว็บไซต์แจ้งซ่อมอุปกรณ์และซอฟต์แวร์คอมพิวเตอร์<br>
                    แผนกเทคโนโลยีสารสนเทศ วิทยาลัยเทคนิคสิงห์บุรี
                </span>
            </a>
        </div>

        <nav class="main-nav" id="mainNav">
            <ul class="nav-list">
                <li class="nav-item"><a href="Homepage.php" class="nav-link">งานแจ้งซ่อม</a></li>
                <hr>
                <li class="nav-item"><a href="report.php" class="nav-link">งานที่เสร็จสิ้น</a></li>
            </ul>
        </nav>
        <div class="nav-overlay" id="navOverlay"></div>
    </header>

    <script src="./js/navbar.js"></script>
    <script src="./js/bell.js"></script>

</body>



</html>
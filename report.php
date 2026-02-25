<?php
session_start();

$reportId = $_GET['id'] ?? null;

$pdoUser = new PDO(
    "mysql:host=localhost;dbname=registration_system;charset=utf8",
    "root",
    ""
);
$pdoUser->setAttribute(PDO::ATTR_ERRMODE, PDO::ERRMODE_EXCEPTION);

$pdoReport = new PDO(
    "mysql:host=localhost;dbname=it_repair;charset=utf8",
    "root",
    ""
);
$pdoReport->setAttribute(PDO::ATTR_ERRMODE, PDO::ERRMODE_EXCEPTION);

$busyStmt = $pdoReport->prepare("
    SELECT room, desk 
    FROM reports 
    WHERE status != 'completed'
");
$busyStmt->execute();
$busyList = $busyStmt->fetchAll(PDO::FETCH_ASSOC);

$busyDesks = [];
foreach ($busyList as $b) {
    $busyDesks[$b['room'] . '_' . $b['desk']] = true;
}

if (!isset($_SESSION['user_id'])) {
    header("Location: signin.php");
    exit;
}

$userId = $_SESSION['user_id'];

$userStmt = $pdoUser->prepare("
    SELECT firstname, lastname, studen_id
    FROM users
    WHERE id = ?
");
$userStmt->execute([$userId]);
$user = $userStmt->fetch(PDO::FETCH_ASSOC);

if (!$user) {
    die("ไม่พบข้อมูลผู้ใช้");
}

$fullName  = $user['firstname'] . ' ' . $user['lastname'];
$studentId = $user['studen_id'];

$roomDesks = [
    'IT01' => range(1, 25),
    'IT02' => range(1, 25),
    'IT03' => range(1, 25),
    'IT04' => range(1, 25),
    'IT05' => range(1, 25),
    'IT06' => range(1, 25),
    'IT07' => range(1, 25),
];
?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
    <link href="https://fonts.googleapis.com/css2?family=Mitr:wght@200;300;400;500;600;700&family=Noto+Sans+Thai:wght@100..900&display=swap" rel="stylesheet">
    <link rel="stylesheet" href="css/report.css">
    <link href="https://unpkg.com/aos@2.3.1/dist/aos.css" rel="stylesheet">
    <title>แจ้งปัญหาอุปกรณ์ชำรุด</title>
</head>

<body class="dot-bg">
    <header>
        <?php include 'navbar.php'; ?>
    </header>

    <div data-aos="fade-up">
        <div class="container">
            <section class="center">
                <div class="center-text">
                    <h1>แจ้งปัญหาอุปกรณ์ชำรุด<br>หรือโปรแกรมมีปัญหาได้ที่นี่</h1>
                    <p>
                        กรุณากรอกรายละเอียดของปัญหาที่พบ พร้อมแนบภาพประกอบ (ถ้ามี)<br>
                        ทีมงานจะตรวจสอบและดำเนินการให้โดยเร็วที่สุด 🛠️
                    </p>

                    <form action="report_save.php" method="post" enctype="multipart/form-data">

                        <label>ชื่อผู้แจ้ง</label>
                        <input type="text" name="report_name" value="<?= htmlspecialchars($fullName) ?>" readonly>

                        <label>รหัสนักศึกษา</label>
                        <input type="text" name="contact" value="<?= htmlspecialchars($studentId) ?>" readonly>

                        <label>ห้องเรียน/เลขเครื่อง (หมายเลขอยู่บนเคส เช่น 01)</label>
                        <select name="room" id="room" class="room" required>
                            <option value="">-- เลือกห้องเรียน --</option>
                            <?php foreach ($roomDesks as $room => $desks): ?>
                                <option value="<?= $room ?>">ห้องเรียน <?= $room ?></option>
                            <?php endforeach; ?>
                        </select>

                        <select name="desk" id="desk" class="desk" disabled>
                            <option value="">-- หมายเลขเครื่อง --</option>
                        </select>

                        <label>โปรแกรมที่มีปัญหา</label>
                        <input list="program" name="program" placeholder="กรอกชื่อหรือเลือกโปรแกรมที่มีปัญหา">
                        <datalist id="program">
                            <option value="Adobe AE">
                        </datalist>

                        <label>อุปกรณ์ที่มีปัญหา</label>
                        <input list="hardware" name="hardware" placeholder="กรอกชื่อหรือเลือกอุปกรณ์ที่มีปัญหา">
                        <datalist id="hardware">
                            <option value="mouse">
                        </datalist>

                        <label>รายละเอียดปัญหา</label>
                        <input type="text" name="detail" placeholder="ปัญหาที่พบเจอ">

                        <label for="upload" class="upload-btn">📷 เพิ่มรูปภาพ</label>
                        <input type="file" id="upload" name="image" accept="image/*" style="display: none;">

                        <button type="submit">รายงานปัญหา</button>
                    </form>
                </div>
            </section>
        </div>
    </div>

    <div class="popup" id="popup">
        <div class="popup-content">
            <h2>🔍 ตรวจสอบข้อมูลการแจ้ง</h2>
            <p class="popup-sub">กรุณาตรวจสอบข้อมูลก่อนยืนยันการแจ้งปัญหา</p>

            <div class="popup-grid">
                <div class="row">
                    <span class="label">👤 ชื่อผู้แจ้ง</span>
                    <span class="value" id="preview-name"></span>
                </div>
                <div class="row">
                    <span class="label">📲 รหัสนักศึกษา</span>
                    <span class="value" id="preview-contact"></span>
                </div>
                <div class="row">
                    <span class="label">🏫 ห้องเรียน / หมายเลขเครื่อง</span>
                    <span class="value" id="preview-room"></span>
                </div>
                <div class="row">
                    <span class="label">💻 โปรแกรม</span>
                    <span class="value" id="preview-program"></span>
                </div>
                <div class="row">
                    <span class="label">🖥️ อุปกรณ์</span>
                    <span class="value" id="preview-device"></span>
                </div>
                <div class="row full">
                    <span class="label">📝 รายละเอียดปัญหา</span>
                    <span class="value" id="preview-detail"></span>
                </div>
            </div>

            <div class="popup-image">
                <p>📷 รูปภาพประกอบ</p>
                <img id="preview-image">
            </div>

            <div class="popup-btn">
                <button type="button" id="confirmBtn" class="confirm">✅ ยืนยันการแจ้ง</button>
                <button type="button" id="cancelBtn" class="cancel">✖ ยกเลิก</button>
            </div>
        </div>
    </div>

    <?php include 'footer.php'; ?>

    <script src="https://unpkg.com/aos@2.3.1/dist/aos.js"></script>
    <script>AOS.init();</script>

    <script>
        const form = document.querySelector("form");
        const popup = document.getElementById("popup");
        const confirmBtn = document.getElementById("confirmBtn");
        const cancelBtn = document.getElementById("cancelBtn");

        const previewName = document.getElementById("preview-name");
        const previewContact = document.getElementById("preview-contact");
        const previewRoom = document.getElementById("preview-room");
        const previewProgram = document.getElementById("preview-program");
        const previewDevice = document.getElementById("preview-device");
        const previewDetail = document.getElementById("preview-detail");
        const previewImage = document.getElementById("preview-image");
        const uploadInput = document.getElementById("upload");

        let allowSubmit = false;

        uploadInput.addEventListener("change", function () {
            if (this.files[0]) {
                const reader = new FileReader();
                reader.onload = e => previewImage.src = e.target.result;
                reader.readAsDataURL(this.files[0]);
            } else {
                previewImage.src = "";
            }
        });

        form.addEventListener("submit", function (e) {
            if (allowSubmit) return;

            e.preventDefault();

            const name = form.querySelector('input[name="report_name"]').value;
            const contact = form.querySelector('input[name="contact"]').value;
            const room = document.getElementById("room").value;
            const desk = document.getElementById("desk").value;
            const program = form.querySelector('input[list="program"]').value;
            const device = form.querySelector('input[list="hardware"]').value;
            const detail = form.querySelector('input[name="detail"]').value;

            previewName.textContent = name || "-";
            previewContact.textContent = contact || "-";
            previewRoom.textContent = room + " / " + desk;
            previewProgram.textContent = program || "-";
            previewDevice.textContent = device || "-";
            previewDetail.textContent = detail || "-";

            popup.style.display = "flex";
        });

        confirmBtn.addEventListener("click", function () {
            allowSubmit = true;
            popup.style.display = "none";
            form.submit();
        });

        cancelBtn.addEventListener("click", function () {
            popup.style.display = "none";
        });

        const roomDesks = <?= json_encode($roomDesks) ?>;
        const busyDesks = <?= json_encode(array_keys($busyDesks)) ?>;

        const roomSelect = document.getElementById("room");
        const deskSelect = document.getElementById("desk");

        roomSelect.addEventListener("change", function () {
            const room = this.value;

            deskSelect.innerHTML = '<option value="">-- เลือกหมายเลขเครื่อง --</option>';

            if (!room) {
                deskSelect.disabled = true;
                deskSelect.required = false;
                return;
            }

            deskSelect.disabled = false;
            deskSelect.required = true;

            roomDesks[room].forEach(desk => {
                const key = room + '_' + desk;

                const option = document.createElement("option");
                option.value = desk;
                option.textContent = desk;

                if (busyDesks.includes(key)) {
                    option.disabled = true;
                    option.textContent += " (มีการแจ้งซ่อมแล้ว)";
                }

                deskSelect.appendChild(option);
            });
        });
    </script>
</body>
</html>
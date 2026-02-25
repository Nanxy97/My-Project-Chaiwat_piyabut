<?php
session_start();
require_once './config/db-report.php';
require_once './config/status_helper.php';

if (!isset($_SESSION['user_id'])) {
    header("Location: signin.php");
    exit;
}

$userId = $_SESSION['user_id'];
$role = $_SESSION['role'] ?? 'user';

/* ===== SELECT เฉพาะเสร็จสิ้น ===== */
if ($role === 'admin') {
    $sql = "
        SELECT * FROM reports
        WHERE status = 'completed'
        ORDER BY created_at DESC
    ";
    $stmt = $conn->prepare($sql);
    $stmt->execute();
} else {
    $sql = "
        SELECT * FROM reports
        WHERE user_id = ? AND status = 'completed'
        ORDER BY created_at DESC
    ";
    $stmt = $conn->prepare($sql);
    $stmt->execute([$userId]);
}

$reports = $stmt->fetchAll(PDO::FETCH_ASSOC);
?>

<!DOCTYPE html>
<html lang="en">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <link
        href="https://fonts.googleapis.com/css2?family=Mitr:wght@200;300;400;500;600;700&family=Noto+Sans+Thai:wght@100..900&display=swap"
        rel="stylesheet">
    <link rel="stylesheet" href="css\history.css">
    <?php include 'navbar.php'; ?>
    <title>ประวัติการแจ้งซ่อม</title>
</head>

<body class="dot-bg">

    <div class="table-container">
        <h1>ประวัติการแจ้งซ่อม</h1>
        <p>แสดงเฉพาะรายการที่ดำเนินการเสร็จสิ้นแล้ว</p>

        <?php if (empty($reports)): ?>
            <div class="empty-box">
                ยังไม่มีประวัติการแจ้งซ่อมที่เสร็จสิ้น
            </div>
        <?php else: ?>

            <div class="table-scroll">
                <table class="report-table">
                    <thead>
                        <tr>
                            <th>หมายเลขการแจ้ง</th>
                            <th>ชื่อผู้แจ้ง</th>
                            <th>ชั้นปี/เลขประจำตัวนักศึกษา(3 ตัวท้าย)</th>
                            <th>ห้องเรียน/หมายเลขเครื่องเครื่อง</th>
                            <th>โปรแกรม/อุปกรณ์</th>
                            <th>รายละเอียด</th>
                            <th>สถานะ</th>
                            <th>วันที่แจ้ง</th>
                            <th>รูป</th>
                        </tr>
                    </thead>
                    <tbody>
                        <?php foreach ($reports as $row): ?>
                            <tr>
                                <td data-label="หมายเลขการแจ้ง">
                                    <?= htmlspecialchars($row['id']) ?>
                                </td>

                                <td data-label="ชื่อผู้แจ้ง">
                                    <?= htmlspecialchars($row['report_name']) ?>
                                </td>

                                <td data-label="ข้อมูลติดต่อ">
                                    <?= htmlspecialchars($row['contact'] ?: '-') ?>
                                </td>

                                <td data-label="ห้อง/โต๊ะ">
                                    ห้องเรียน <?= htmlspecialchars($row['room']) ?><br>
                                    หมายเลขเครื่อง <?= htmlspecialchars($row['desk']) ?>
                                </td>

                                <td data-label="โปรแกรม/อุปกรณ์">
                                    <?= htmlspecialchars($row['program'] ?: '-') ?> /
                                    <?= htmlspecialchars($row['hardware'] ?: '-') ?>
                                </td>

                                <td data-label="รายละเอียด" class="cell-detail">
                                    <?= htmlspecialchars($row['detail']) ?>
                                </td>

                                <td data-label="สถานะ">
                                    <span class="status-badge status-completed">
                                        เสร็จสิ้น
                                    </span>
                                </td>

                                <td data-label="วันที่แจ้ง">
                                    <?= date('d/m/Y H:i', strtotime($row['created_at'])) ?>
                                </td>

                                <td data-label="รูป">
                                    <?php if (!empty($row['image'])): ?>
                                        <img src="uploads/<?= htmlspecialchars($row['image']) ?>" class="table-img view-img"
                                            alt="รูปแจ้งซ่อม">
                                    <?php else: ?>
                                        -
                                    <?php endif; ?>
                                </td>

                            </tr>
                        <?php endforeach; ?>
                    </tbody>
                </table>
            </div>


        <?php endif; ?>
    </div>

    <?php include 'footer.php'; ?>
    <div id="imgModal" style="display:none;">
    <div class="img-modal-bg"></div>
    <img id="modalImg">
</div>

</body>
<script>
    document.querySelectorAll(".view-img").forEach(img => {
        img.addEventListener("click", () => {
            document.getElementById("modalImg").src = img.src;
            document.getElementById("imgModal").style.display = "block";
        });
    });

    document.querySelector(".img-modal-bg").addEventListener("click", () => {
        document.getElementById("imgModal").style.display = "none";
    });
</script>

</html>
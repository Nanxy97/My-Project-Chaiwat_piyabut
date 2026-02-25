<?php
session_start();
require "./config/db-report.php";

if (!isset($_SESSION['role']) || $_SESSION['role'] !== 'technician') {
    header("Location: signin.php");
    exit;
}

$sql = "
SELECT 
    id,
    report_name,
    contact,
    room,
    desk,
    program,
    hardware,
    detail,
    technician_done,
    created_at,
    image
FROM reports
WHERE status = 'in_progress'
ORDER BY created_at DESC
";

$stmt = $conn->prepare($sql);
$stmt->execute();
$reports = $stmt->fetchAll(PDO::FETCH_ASSOC);
?>
<!DOCTYPE html>
<html lang="th">

<head>
    <meta charset="UTF-8">
    <title>งานแจ้งซ่อม (ช่าง)</title>

    <link href="https://fonts.googleapis.com/css2?family=Mitr:wght@300;400;500;600&display=swap" rel="stylesheet">
    <link rel="stylesheet" href="./css/web_technician.css">

    <!-- SweetAlert -->


    <?php include 'navbar-technician.php'; ?>
</head>

<body class="dot-bg">

    <h2>📋 งานแจ้งซ่อมสำหรับช่าง</h2>

    <div class="table-scroll">
        <table class="report-table">
            <thead>
                <tr>
                    <th>หมายเลขงาน</th>
                    <th>ชื่อผู้แจ้ง</th>
                    <th>รหัสนักศึกษา</th>
                    <th>ห้อง / เครื่อง</th>
                    <th>โปรแกรม / อุปกรณ์</th>
                    <th>รายละเอียด</th>
                    <th>สถานะ</th>
                    <th>วันที่</th>
                    <th>รูป</th>
                    <th>จัดการ</th>
                </tr>
            </thead>

            <tbody>
                <?php foreach ($reports as $r): ?>
                    <tr>
                        <td><?= $r['id'] ?></td>
                        <td><?= htmlspecialchars($r['report_name']) ?></td>
                        <td><?= htmlspecialchars($r['contact'] ?? '-') ?></td>

                        <td>
                            ห้อง <?= htmlspecialchars($r['room'] ?? '-') ?><br>
                            เครื่อง <?= htmlspecialchars($r['desk'] ?? '-') ?>
                        </td>

                        <td>
                            <?= htmlspecialchars($r['program'] ?? '-') ?> /
                            <?= htmlspecialchars($r['hardware'] ?? '-') ?>
                        </td>

                        <td class="cell-detail">
                            <div class="detail-box" title="<?= htmlspecialchars($r['detail']) ?>">
                                <?= htmlspecialchars($r['detail']) ?>
                            </div>
                        </td>

                        <td>
                            <?php if ($r['technician_done']): ?>
                                <span class="status-badge badge-blue">รอแอดมินตรวจ</span>
                            <?php else: ?>
                                <span class="status-badge badge-orange">อนุมัติงานซ่อม</span>
                            <?php endif; ?>
                        </td>

                        <td><?= date('d/m/Y H:i', strtotime($r['created_at'])) ?></td>

                        <td data-label="รูป">
                            <?php if (!empty($r['image'])): ?>
                                <img src="uploads/<?= htmlspecialchars($r['image']) ?>" class="table-img view-img"
                                    alt="รูปแจ้งซ่อม">
                            <?php else: ?>
                                -
                            <?php endif; ?>
                        </td>



                        <td>
                            <button class="btn btn-toggle" onclick="toggleRow(<?= $r['id'] ?>)">
                                🔧 บันทึกการแจ้ง
                            </button>
                        </td>
                    </tr>

                    <!-- dropdown -->
                    <tr id="row-<?= $r['id'] ?>" class="dropdown-row" style="display:none;">
                        <td colspan="10">
                            <div class="dropdown-box">
                                <h4>งานเลขที่ <?= $r['id'] ?></h4>

                                <p><b>รายละเอียดแจ้ง:</b><br>
                                    <?= nl2br(htmlspecialchars($r['detail'])) ?>
                                </p>

                                <form action="tech_submit.php" method="post" enctype="multipart/form-data">
                                    <input type="hidden" name="id" value="<?= $r['id'] ?>">

                                    <label>รายละเอียดการซ่อม</label>
                                    <textarea name="note" required></textarea>

                                    <label>แนบรูปหลังซ่อม</label>
                                    <input type="file" name="image" accept="image/*" required>

                                    <button type="button" class="btn success" onclick="confirmSubmit(this.form)">
                                        ✅ ส่งงานซ่อมเสร็จ
                                    </button>
                                </form>
                            </div>
                        </td>
                    </tr>
                <?php endforeach; ?>
            </tbody>
        </table>
    </div>

    <!-- แจ้งผลลัพธ์ -->



    <!-- SweetAlert -->
    <script src="https://cdn.jsdelivr.net/npm/sweetalert2@11"></script>

    <script>
        function toggleRow(id) {
            const row = document.getElementById('row-' + id);
            row.style.display = row.style.display === 'table-row' ? 'none' : 'table-row';
        }

        function confirmSubmit(form) {
            Swal.fire({
                title: 'ยืนยันส่งงานซ่อม?',
                text: 'เมื่อส่งแล้ว งานจะเข้าสู่ขั้นตอนตรวจสอบโดยแอดมิน',
                icon: 'question',
                showCancelButton: true,
                confirmButtonText: '✅ ยืนยันส่งงาน',
                cancelButtonText: '❌ ยกเลิก',
                reverseButtons: true
            }).then((result) => {
                if (result.isConfirmed) {
                    Swal.fire({
                        title: 'กำลังส่งข้อมูล...',
                        allowOutsideClick: false,
                        didOpen: () => Swal.showLoading()
                    });
                    form.submit();
                }
            });
        }
    </script>

    <?php if (!empty($_SESSION['tech_success'])): ?>
        <script>
            Swal.fire({
                icon: 'success',
                title: 'ส่งงานสำเร็จ 🎉',
                text: 'ระบบได้บันทึกข้อมูลและรอแอดมินตรวจสอบ',
                timer: 2000,
                showConfirmButton: false
            });
        </script>
        <?php unset($_SESSION['tech_success']); endif; ?>

    <?php if (!empty($_SESSION['tech_error'])): ?>
        <script>
            Swal.fire({
                icon: 'error',
                title: 'เกิดข้อผิดพลาด',
                text: 'ไม่สามารถส่งงานได้ กรุณาลองใหม่อีกครั้ง'
            });
        </script>
        <?php unset($_SESSION['tech_error']); endif; ?>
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
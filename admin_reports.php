<?php
session_start();
require_once "config/db-report.php";

/* ป้องกันเข้าตรง */
if (!isset($_SESSION['role']) || $_SESSION['role'] !== 'admin') {
    header("Location: signin.php");
    exit;
}

$search = $_GET['search'] ?? '';
$status = $_GET['status'] ?? '';

$sql = "SELECT * FROM reports";
$where = [];
$params = [];

/* ค้นหา */
if ($search !== '') {
    $where[] = "(report_name LIKE ? OR hardware LIKE ? OR room LIKE ?)";
    $params[] = "%$search%";
    $params[] = "%$search%";
    $params[] = "%$search%";
}

/* กรองสถานะ */
if ($status !== '') {
    if ($status === 'completed') {
        $where[] = "(status = 'completed' OR technician_done = 1)";
    } else {
        $where[] = "status = ?";
        $params[] = $status;
    }
}

if (!empty($where)) {
    $sql .= " WHERE " . implode(" AND ", $where);
}

$sql .= " ORDER BY created_at DESC";

$stmt = $conn->prepare($sql);
$stmt->execute($params);
$reports = $stmt->fetchAll(PDO::FETCH_ASSOC);
?>






<!DOCTYPE html>
<html lang="en">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
    <link
        href="https://fonts.googleapis.com/css2?family=Mitr:wght@200;300;400;500;600;700&family=Noto+Sans+Thai:wght@100..900&display=swap"
        rel="stylesheet">
    <link rel="stylesheet" href="./css/footer.css">
    <?php include 'navbar-admin.php'; ?>
    <link rel="stylesheet" href="./css/admin_report.css">
    <title>Document</title>
</head>

<body class="dot-bg">
    <div class="table-container">
        <h1>จัดการรายการแจ้งซ่อม</h1>
        <p>สำหรับเจ้าหน้าที่ IT ใช้ปรับสถานะและติดตามการซ่อม</p>

        <form method="get" class="filter-bar">
            <input type="text" name="search" placeholder="ค้นหา ชื่อ / อุปกรณ์ / ห้อง"
                value="<?= htmlspecialchars($_GET['search'] ?? '') ?>">

            <select name="status">
                <option value="">ทุกสถานะ</option>
                <option value="pending" <?= $status == 'pending' ? 'selected' : '' ?>>รอดำเนินการ</option>
                <option value="in_progress" <?= $status == 'in_progress' ? 'selected' : '' ?>>อนุมัติงานซ่อม</option>
                <option value="completed" <?= $status == 'completed' ? 'selected' : '' ?>>เสร็จสิ้น</option>
            </select>


            <button type="submit">ค้นหา</button>
        </form>

        <!-- 📋 ตาราง -->
        <table class="report-table">
            <thead>
                <tr>

                    <th>หมายเลขงาน</th>
                    <th>ชื่อผู้แจ้ง</th>
                    <th>รหัสนักศึกษา</th>
                    <th>ห้องเรียน/หมายเลขเครื่อง</th>
                    <th>โปรแกรม/อุปกรณ์</th>
                    <th>รายละเอียด</th>
                    <th>สถานะ</th>
                    <th>วันที่</th>
                    <th>รูป</th>
                    <th>บันทึกช่าง</th>
                    <th>รายละเอียดช่าง</th>
                    <th>เพิ่มเติม</th>

                </tr>
            </thead>
            <tbody>
                <?php foreach ($reports as $row): ?>
                    <tr>

                        <td><?= htmlspecialchars($row['id']) ?></td>
                        <td><?= htmlspecialchars($row['report_name']) ?></td>
                        <td><?= htmlspecialchars($row['contact'] ?? '-') ?></td>

                        <td>
                            ห้อง <?= htmlspecialchars($row['room']) ?><br>
                            เครื่อง <?= htmlspecialchars($row['desk']) ?>
                        </td>

                        <td>
                            <?= htmlspecialchars($row['program'] ?? '-') ?> /
                            <?= htmlspecialchars($row['hardware'] ?? '-') ?>
                        </td>

                        <td><?= htmlspecialchars($row['detail']) ?></td>

                        <td data-label="เปลี่ยนสถานะ">
                            <div class="status-control">
                                <select class="status-select" data-id="<?= $row['id'] ?>">
                                    <option value="pending" <?= $row['status'] == 'pending' ? 'selected' : '' ?>>รอดำเนินการ
                                    </option>
                                    <option value="in_progress" <?= $row['status'] == 'in_progress' ? 'selected' : '' ?>>กำลังซ่อม
                                    </option>
                                    <option value="completed" <?= $row['status'] == 'completed' ? 'selected' : '' ?>>เสร็จแล้ว
                                    </option>
                                </select>
                            </div>
                        </td>

                        <td><?= date('d/m/Y H:i', strtotime($row['created_at'])) ?></td>

                        <td>
                            <?php if (!empty($row['image'])): ?>
                                <img src="uploads/<?= htmlspecialchars($row['image']) ?>" class="table-img view-img">
                            <?php else: ?>-<?php endif; ?>
                        </td>

                        <td>
                            <?= !empty($row['technician_done']) ? '<span style="color:green">ซ่อมแล้ว</span>' : '-' ?>
                        </td>

                        <td>
                            <?php if (!empty($row['technician_done'])): ?>
                                <button onclick="toggleRow(<?= $row['id'] ?>)">ดู</button>
                            <?php else: ?>-<?php endif; ?>
                        </td>

                        <td>
                            <textarea class="admin-note-input"
                                data-id="<?= $row['id'] ?>"><?= htmlspecialchars($row['admin_note'] ?? '') ?></textarea>
                            <button onclick="saveAdminNote(<?= $row['id'] ?>)">บันทึก</button>
                        </td>
                    </tr>

                    <?php if (!empty($row['technician_done'])): ?>
                        <tr id="row-<?= $row['id'] ?>" style="display:none;background:#f6f6f6">
                            <td colspan="12">
                                <b>รายละเอียดการซ่อม:</b><br>
                                <?= nl2br(htmlspecialchars($row['note'] ?? '-')) ?>
                            </td>
                        </tr>
                    <?php endif; ?>

                <?php endforeach; ?>
            </tbody>

        </table>

    </div>
    <?php include 'footer.php'; ?>
    <div id="imgModal" style="display:none;">
        <div class="img-modal-bg"></div>
        <img id="modalImg">
    </div>
</body>
<script src="https://cdn.jsdelivr.net/npm/sweetalert2@11"></script>
<script>
    document.querySelectorAll('.status-select').forEach(select => {
        select.addEventListener('change', function () {

            const id = this.dataset.id;
            const status = this.value;

            fetch('update_status.php', {
                method: 'POST',
                headers: {
                    'Content-Type': 'application/x-www-form-urlencoded'
                },
                body: `id=${id}&status=${encodeURIComponent(status)}`
            })
                .then(res => res.text())
                .then(data => {
                    if (data.trim() === 'success') {

                        Swal.fire({
                            icon: 'success',
                            title: 'สำเร็จ',
                            text: 'เปลี่ยนสถานะเรียบร้อยแล้ว',
                            timer: 1500,
                            showConfirmButton: false
                        });

                    } else {

                        Swal.fire({
                            icon: 'error',
                            title: 'ไม่สำเร็จ',
                            text: 'ไม่สามารถเปลี่ยนสถานะได้'
                        });

                        console.log(data);
                    }
                })
                .catch(err => {

                    Swal.fire({
                        icon: 'error',
                        title: 'เกิดข้อผิดพลาด',
                        text: 'กรุณาลองใหม่อีกครั้ง'
                    });

                    console.error(err);
                });

        });
    });
</script>
<script>
    function loadNotifications() {
        fetch('count_notifications.php?role=admin')
            .then(res => res.text())
            .then(count => {
                const badge = document.getElementById('notifCount');
                badge.textContent = count;

                if (count > 0) {
                    badge.parentElement.classList.add('bell-shake');
                }
            });
    }

    setInterval(loadNotifications, 5000);
    loadNotifications();
</script>
<script>
    window.addEventListener("focus", () => {
        location.reload();
    }); 
</script>

<script>
    function toggleRow(id) {
        const row = document.getElementById('row-' + id);
        row.style.display = row.style.display === 'table-row' ? 'none' : 'table-row';
    }
</script>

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
<script>
    function saveAdminNote(id) {

        const textarea = document.querySelector(`.admin-note-input[data-id="${id}"]`);
        const note = textarea.value;

        fetch('update_status.php', {
            method: 'POST',
            headers: {
                'Content-Type': 'application/x-www-form-urlencoded'
            },
            body: `id=${id}&admin_note=${encodeURIComponent(note)}&mode=note`
        })
            .then(res => res.text())
            .then(data => {

                if (data.trim() === 'success') {
                    Swal.fire({
                        icon: 'success',
                        title: 'บันทึกแล้ว',
                        timer: 1200,
                        showConfirmButton: false
                    });
                } else {
                    Swal.fire({
                        icon: 'error',
                        title: 'บันทึกไม่ได้'
                    });
                    console.log(data);
                }

            });
    }
</script>


</html>
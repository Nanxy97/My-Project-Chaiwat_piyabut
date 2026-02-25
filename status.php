<?php
session_start();
require "./config/db-report.php";
require "./config/status_helper.php";

if (!isset($_SESSION['user_id'])) {
    header("Location: signin.php");
    exit;
}

$userId = $_SESSION['user_id'];
$role = $_SESSION['role'] ?? 'user';

/* ===============================
   SELECT แยกตาม role
================================ */
if ($role === 'admin') {
    // admin เห็นทั้งหมด (รวมเสร็จสิ้น)
    $sql = "SELECT * FROM reports ORDER BY created_at DESC";
    $stmt = $conn->prepare($sql);
    $stmt->execute();
} else {
    // user เห็นเฉพาะของตัวเอง และไม่แสดงงานที่เสร็จสิ้น
    $sql = "
        SELECT * FROM reports 
        WHERE user_id = ? 
        AND status != 'completed'
        ORDER BY created_at DESC
    ";
    $stmt = $conn->prepare($sql);
    $stmt->execute([$userId]);
}


$reports = $stmt->fetchAll(PDO::FETCH_ASSOC);





$reportId = $_GET['id'] ?? null;

$busyStmt = $conn->prepare("
    SELECT room, desk 
    FROM reports 
    WHERE status != 'completed'
");
$busyStmt->execute();
$busyList = $busyStmt->fetchAll(PDO::FETCH_ASSOC);

// แปลงเป็น array ใช้ง่าย
$busyDesks = [];
foreach ($busyList as $b) {
    $busyDesks[$b['room'] . '_' . $b['desk']] = true;
}
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <?php include 'navbar.php'; ?>
    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
    <link
        href="https://fonts.googleapis.com/css2?family=Mitr:wght@200;300;400;500;600;700&family=Noto+Sans+Thai:wght@100..900&display=swap"
        rel="stylesheet">
    <title>ประวัติการแจ้งซ่อม</title>
    <link rel="stylesheet" href="./css/status.css">
</head>
<body class="dot-bg">
    <div class="table-container">
        <h1>ตรวจเช็คสถานะการแจ้งซ่อม</h1>
        <p>แสดงประวัติการแจ้งซ่อมและสถานะการดำเนินงานทั้งหมด</p>
        <div class="table-scroll">
            <table class="report-table">
                <thead>
                    <tr>
                        <th>หมายเลขการแจ้ง</th>
                        <th>ชื่อผู้แจ้ง</th>
                        <th>รหัสนักศึกษา</th>
                        <th>ห้องเรียน/หมายเลขเครื่อง</th>
                        <th>โปรแกรม/อุปกรณ์</th>
                        <th>รายละเอียด</th>
                        <th>สถานะ</th>
                        <th>วันที่แจ้ง</th>
                        <th>รูป</th>
                        <th>แก้ไข</th>
                        <th>เพิ่มเติมจากแอดมิน</th>
                    </tr>
                </thead>
                <tbody>
                    <?php foreach ($reports as $row): ?>
                        <tr>
                            <td data-label="หมายเลขการแจ้ง"><?= htmlspecialchars($row['id']) ?></td>
                            <td data-label="ชื่อผู้แจ้ง"><?= htmlspecialchars($row['report_name']) ?></td>
                            <td data-label="ข้อมูลติดต่อ"><?= htmlspecialchars($row['contact']) ?></td>
                            <td data-label="ห้อง/โต๊ะ">
                                ห้องเรียน <?= htmlspecialchars($row['room']) ?><br>
                                หมายเลขเครื่อง <?= htmlspecialchars($row['desk']) ?>
                            </td>
                            <td data-label="อุปกรณ์">
                                <?= htmlspecialchars($row['program'] ?: '-') ?> /
                                <?= htmlspecialchars($row['hardware'] ?: '-') ?>
                            </td>
                            <td data-label="รายละเอียด" class="cell-detail">
                                <?= htmlspecialchars($row['detail']) ?>
                            </td>
                            <td data-label="สถานะ">
                                <span class="status-badge status-<?= htmlspecialchars($row['status']) ?>">
                                    <?= statusThai($row['status']) ?>
                                </span>
                            </td>
                            <td data-label="วันที่แจ้ง">
                                <?= date('d/m/Y H:i', strtotime($row['created_at'])) ?>
                            </td>
                            <td data-label="รูป">
                                <?php if (!empty($row['image'])): ?>
                                    <img
                                        src="uploads/<?= htmlspecialchars($row['image']) ?>"
                                        class="table-img view-img"
                                        alt="รูปแจ้งซ่อม"
                                    >
                                <?php else: ?>
                                    -
                                <?php endif; ?>
                            </td>
                           <td>
                                <?php if ($row['status'] === 'pending'): ?>
                                    <div style="display:flex; gap:8px; flex-wrap:wrap;">
                                        <button class="btn-edit-lg" onclick="toggleEdit(<?= $row['id'] ?>)">
                                            ✏️ แก้ไข
                                        </button>

                                        <button class="btn-delete-lg" onclick="confirmDelete(<?= $row['id'] ?>)">
                                            🗑️ ยกเลิกการแจ้ง
                                        </button>
                                    </div>
                                <?php else: ?>
                                    -
                                <?php endif; ?>
                            </td>
                            <td data-label="ข้อความจากเจ้าหน้าที่">
    <?php if (!empty($row['admin_note'])): ?>
        <div class="admin-reply-box">
            <div class="reply-title">💬 ข้อความจากแอดมิน</div>
            <div class="reply-text">
                <?= nl2br(htmlspecialchars($row['admin_note'])) ?>
            </div>
            <?php if (!empty($row['completed_at'])): ?>
                <div class="reply-time">
                    <?= date('d/m/Y H:i', strtotime($row['completed_at'])) ?>
                </div>
            <?php endif; ?>
        </div>
    <?php else: ?>
        <span class="waiting-reply">ไม่มีข้อความจากแอดมิน</span>
    <?php endif; ?>
</td>
                        </tr>
                        <!-- dropdown แก้ไข -->
                        <tr id="edit-<?= $row['id'] ?>" style="display:none;">
                            <td colspan="10">
                                <div class="edit-box">

                                    <form action="user_edit_submit.php" method="post" enctype="multipart/form-data">
                                        <input type="hidden" name="id" value="<?= $row['id'] ?>">

                                        <div class="edit-grid">

                                            <div>
                                                <label>ชื่อผู้แจ้ง</label>
                                                <input type="text" name="report_name"
                                                    value="<?= htmlspecialchars($row['report_name']) ?>" required>
                                            </div>

                                            <div>
                                                <label>ชั้นปี/เลขประจำตัวนักศึกษา(3 ตัวท้าย)</label>
                                                <input type="text" name="contact"
                                                    value="<?= htmlspecialchars($row['contact']) ?>" required>
                                            </div>

                                            <div>
                                                <label>ห้องเรียน/เลขเครื่อง (หมายเลขอยู่บนเคส เช่น 01)</label>
                                                <select name="room" class="room-select" required
                                                    data-current="<?= $row['room'] ?>">
                                                    <option value="">-- เลือกห้องเรียน --</option>
                                                    <?php foreach ($roomDesks as $room => $desks): ?>
                                                        <option value="<?= $room ?>" <?= $room == $row['room'] ? 'selected' : '' ?>>
                                                            ห้องเรียน <?= $room ?>
                                                        </option>
                                                    <?php endforeach; ?>
                                                </select>

                                               <select name="desk" class="desk-select" required data-current="<?= $row['desk'] ?>">
                                                    <option value="">-- หมายเลขเครื่อง --</option>
                                                    <?php foreach ($roomDesks[$row['room']] as $desk): ?>
                                                        <option value="<?= $desk ?>" <?= $desk == $row['desk'] ? 'selected' : '' ?>>
                                                            <?= $desk ?>
                                                        </option>
                                                    <?php endforeach; ?>
                                                </select>
                                            </div>
                                            <div>
                                                <label>โปรแกรม</label>
                                                <input type="text" name="program" value="<?= $row['program'] ?>">
                                            </div>

                                            <div>
                                                <label>อุปกรณ์</label>
                                                <input type="text" name="hardware" value="<?= $row['hardware'] ?>">
                                            </div>

                                            <div class="full">
                                                <label>รายละเอียด</label>
                                                <textarea name="detail"
                                                    required><?= htmlspecialchars($row['detail']) ?></textarea>
                                            </div>
                                            <div class="full">
                                                <label>เปลี่ยนรูป (ถ้ามี)</label>
                                                <input type="file" name="image" accept="image/*">
                                            </div>
                                        </div>

                                        <button type="button" class="btn-save-lg" onclick="confirmEdit(this.form)">
                                            💾 บันทึกการแก้ไข
                                        </button>

                                    </form>
                                </div>
                            </td>
                        </tr>

                    <?php endforeach; ?>
                </tbody>
            </table>
        </div>
    </div>
    <?php include 'footer.php'; ?>
    <div id="imgModal" style="display:none;">
    <div class="img-modal-bg"></div>
    <img id="modalImg">
</div>

</body>
<script src="https://cdn.jsdelivr.net/npm/sweetalert2@11"></script>
<script>
    const roomDesks = <?= json_encode($roomDesks) ?>;
    const busyDesks = <?= json_encode($busyDesks) ?>;
</script>

<script>
    document.addEventListener("DOMContentLoaded", function () {

        const params = new URLSearchParams(window.location.search);

        if (params.get("success") === "1") {

            Swal.fire({
                icon: 'success',
                title: 'สำเร็จ',
                text: 'รายงานปัญหาเรียบร้อยแล้ว',
                timer: 1800,
                showConfirmButton: false
            });


            window.history.replaceState({}, document.title, window.location.pathname);
        }

    });
</script>
<script>
    function toggleEdit(id) {
        const row = document.getElementById('edit-' + id);
        row.style.display = row.style.display === 'table-row'
            ? 'none'
            : 'table-row';
    }

    function confirmEdit(form) {
        Swal.fire({
            title: 'ยืนยันการแก้ไข?',
            text: 'คุณต้องการแก้ไขรายละเอียดการแจ้งซ่อมนี้หรือไม่',
            icon: 'warning',
            showCancelButton: true,
            confirmButtonText: '✅ ยืนยัน',
            cancelButtonText: '❌ ยกเลิก'
        }).then((result) => {
            if (result.isConfirmed) {
                form.submit();
            }
        });s
    }
</script>
<script>
    const params = new URLSearchParams(window.location.search);

    if (params.get("edit") === "success") {
        Swal.fire({
            icon: 'success',
            title: 'แก้ไขสำเร็จ 🎉',
            text: 'ระบบบันทึกข้อมูลเรียบร้อยแล้ว',
            timer: 1800,
            showConfirmButton: false
        });
    }

    if (params.get("edit") === "error") {
        Swal.fire({
            icon: 'error',
            title: 'ไม่สามารถแก้ไขได้',
            text: 'งานนี้อาจถูกดำเนินการแล้ว'
        });
    }
</script>
<script>
    document.addEventListener("DOMContentLoaded", function () {

    document.querySelectorAll('.room-select').forEach(roomSelect => {

        const currentRoom = roomSelect.dataset.current;
        const grid = roomSelect.closest('.edit-grid');
        const deskSelect = grid.querySelector('.desk-select');
        const currentDesk = deskSelect.dataset.current;

        if (currentRoom) {
            roomSelect.value = currentRoom;
            loadDeskOptions(roomSelect, currentDesk);
        }

        roomSelect.addEventListener('change', function () {
            loadDeskOptions(this, null);
        });
    });

    function loadDeskOptions(roomSelect, selectedDesk) {
        const grid = roomSelect.closest('.edit-grid');
        const deskSelect = grid.querySelector('.desk-select');
        const room = roomSelect.value;

        deskSelect.innerHTML = '<option value="">-- เลือกหมายเลขเครื่อง --</option>';

        if (!room) return;

        roomDesks[room].forEach(desk => {
            const key = room + '_' + desk;
            const option = document.createElement('option');
            option.value = desk;
            option.textContent = desk;

            if (busyDesks[key] && desk !== selectedDesk) {
                option.disabled = true;
                option.textContent += ' (มีการแจ้งซ่อมแล้ว)';
            }

            if (desk === selectedDesk) {
                option.selected = true;
            }

            deskSelect.appendChild(option);
        });
    }

});

</script>
<script>
function confirmDelete(id) {
    Swal.fire({
        title: 'ยกเลิกการแจ้งนี้?',
        text: 'ข้อมูลการแจ้งจะถูกยกเลิก',
        icon: 'warning',
        showCancelButton: true,
        confirmButtonText: '🗑️ ยกเลิก',
        cancelButtonText: 'ยกเลิก'
    }).then((result) => {
        if (result.isConfirmed) {
            window.location.href = 'user_delete_report.php?id=' + id;
        }
    });
}
</script>
<script>
const params = new URLSearchParams(window.location.search);

if (params.get("delete") === "success") {
    Swal.fire({
        icon: 'success',
        title: 'ยกเลิกเรียบร้อย',
        text: 'การแจ้งซ่อมถูกยกเลิกแล้ว',
        timer: 1800,
        showConfirmButton: false
    });
}

if (params.get("delete") === "error") {
    Swal.fire({
        icon: 'error',
        title: 'ไม่สามารถลบได้',
        text: 'งานนี้อาจถูกดำเนินการแล้ว'
    });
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

</html>
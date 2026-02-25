<?php
// 🔹 เชื่อมฐานข้อมูล (ใช้ไฟล์ของนาย)
require "../config/db-report.php";

/*
=====================================
ดึงข้อมูลสรุป (นายต้องแก้ SQL ได้)
=====================================
*/

// จำนวนการแจ้งทั้งหมด
$total = $conn->query("SELECT COUNT(*) FROM reports")->fetchColumn();

// งานค้าง
$pending = $conn->query("SELECT COUNT(*) FROM reports WHERE status='รอดำเนินการ'")->fetchColumn();

// งานกำลังทำ
$doing = $conn->query("SELECT COUNT(*) FROM reports WHERE status='กำลังดำเนินการ'")->fetchColumn();

// งานเสร็จ
$done = $conn->query("SELECT COUNT(*) FROM reports WHERE status='เสร็จสิ้น'")->fetchColumn();

// แจ้งล่าสุด 5 รายการ
$recent = $conn->query("SELECT * FROM reports ORDER BY created_at DESC LIMIT 5")->fetchAll(PDO::FETCH_ASSOC);

// งานเร่งด่วน
$urgent = $conn->query("
    SELECT * FROM reports 
    WHERE priority IN ('ด่วน','ด่วนมาก')
    ORDER BY created_at DESC
    LIMIT 5
")->fetchAll(PDO::FETCH_ASSOC);

$sql = "SELECT * FROM reports WHERE is_selected = 1 ORDER BY created_at DESC";
$selectedTasks = $conn->query($sql)->fetchAll();

?>

<!DOCTYPE html>
<html lang="th">

<head>
    <meta charset="UTF-8">
    <title>Admin Dashboard</title>
    <link rel="stylesheet" href="dashboard.css">
</head>

<body>

    <div class="dashboard">

        <!-- 🔹 การ์ดสรุป 4 ช่อง -->
        <div class="cards">
            <div class="card">
                <p>การแจ้งทั้งหมด</p>
                <h2><?= $total ?></h2>
            </div>
            <div class="card orange">
                <p>รอดำเนินการ</p>
                <h2><?= $pending ?></h2>
            </div>
            <div class="card blue">
                <p>กำลังดำเนินการ</p>
                <h2><?= $doing ?></h2>
            </div>
            <div class="card green">
                <p>เสร็จสิ้น</p>
                <h2><?= $done ?></h2>
            </div>
        </div>

        <!-- 🔹 ตารางแจ้งล่าสุด -->
        <div class="box">
            <h3>รายการแจ้งซ่อมล่าสุด</h3>
            <table>
                <tr>
                    <th>ชื่อ</th>
                    <th>อุปกรณ์</th>
                    <th>ความเร่งด่วน</th>
                    <th>สถานะ</th>
                    <th>วันที่</th>
                </tr>

                <?php foreach ($recent as $r): ?>
                    <tr>
                        <td><?= htmlspecialchars($r['report_name']) ?></td>
                        <td><?= htmlspecialchars($r['hardware']) ?></td>
                        <td><?= htmlspecialchars($r['priority']) ?></td>
                        <td><?= htmlspecialchars($r['status']) ?></td>
                        <td><?= $r['created_at'] ?></td>
                    </tr>
                <?php endforeach; ?>
            </table>
        </div>
        <div class="box">
            <h3>งานที่เลือกจะทำ 📌</h3>
            <ul class="urgent-list">
                <?php foreach ($selectedTasks as $task): ?>
                    <li>
                        <strong><?= htmlspecialchars($task['hardware']) ?></strong><br>
                        <?= htmlspecialchars($task['detail']) ?>
                    </li>
                <?php endforeach; ?>
            </ul>
        </div>
                    

        <!-- 🔹 งานเร่งด่วน -->
        <div class="box">
            <h3>งานเร่งด่วน</h3>
            <ul class="urgent-list">
                <?php foreach ($urgent as $u): ?>
                    <li>
                        <strong><?= htmlspecialchars($u['hardware']) ?></strong>
                        <span><?= htmlspecialchars($u['room']) ?> | <?= $u['created_at'] ?></span>
                    </li>
                <?php endforeach; ?>
            </ul>
        </div>

        <!-- 🔹 ภาพรวมสถานะงาน (Placeholder) -->
        <div class="box">
            <h3>ภาพรวมสถานะงาน</h3>
            <p style="color:#888">
                (ส่วนนี้สามารถต่อกราฟ Chart.js ภายหลังได้)
            </p>
        </div>

    </div>

</body>

</html>
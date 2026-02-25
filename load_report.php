
<link rel="stylesheet" href="./css/load_report.css">
<?php

require_once "./config/db-report.php";

$status = $_GET['status'];

$sql = "SELECT * FROM reports";
if ($status != "all") {
    $sql .= " WHERE status = ?";
    $stmt = $conn->prepare($sql);
    $stmt->execute([$status]);
} else {
    $stmt = $conn->prepare($sql);
    $stmt->execute();
}

$reports = $stmt->fetchAll();

if (!$reports) {
    echo "<p>ไม่พบข้อมูล</p>";
    exit;
}

foreach ($reports as $row) {

    // แปลงสถานะให้คนอ่านเข้าใจ
    switch ($row['status']) {
        case 'pending':
            $statusText = 'รอดำเนินการ';
            break;
        case 'in_progress':
            $statusText = 'กำลังดำเนินการ';
            break;
        case 'completed':
            $statusText = 'เสร็จสิ้น';
            break;
        default:
            $statusText = 'ปิดงานเรียบร้อย';
    }

    echo "
<div class='modal-details-container'>
    <div class='detail-header'>
        <div class='detail-row'>
            <div class='detail-item'>
                <span class='label'>ชื่อผู้แจ้ง:</span>
                <span class='value'>{$row['report_name']}</span>
            </div>
            <div class='detail-item'>
                <span class='label'>วันที่แจ้ง:</span>
                <span class='value'>{$row['created_at']}</span>
            </div>
        </div>
    </div>

    <div class='detail-grid'>
        <div class='grid-item'><b>รหัสนักศึกษา:</b> {$row['contact']}</div>
        <div class='grid-item'><b>ตำแหน่ง:</b> ห้องเรียน {$row['room']} / หมายเลขเครื่อง {$row['desk']}</div>
        <div class='grid-item'><b>โปรแกรมหรือระบบเสียหาย:</b> {$row['program']}</div>
        <div class='grid-item'><b>อุปกรณ์:</b> {$row['hardware']}</div>
        <div class='grid-item'><b>สถานะ:</b> <span class='status-text'>{$statusText}</span></div>
    </div>

    <div class='detail-fulltext'>
        <label>รายละเอียดปัญหา:</label>
        <p>{$row['detail']}</p>
    </div>

    <div class='detail-footer'>
        <div class='completion-date'>วันที่เสร็จสิ้น: " . ($row['completed_at'] ?? '-') . "</div>";
        
        if (!empty($row['image'])) {
            echo "
            <div class='image-preview'>
                <label>รูปภาพประกอบ:</label>
                <a href='uploads/{$row['image']}' target='_blank'>
                    <img src='uploads/{$row['image']}' alt='Issue Image'>
                </a>
            </div>";
        }
echo "
    </div>
</div>";
}



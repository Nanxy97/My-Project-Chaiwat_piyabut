<?php
require 'vendor/autoload.php';
require './config/db-report.php';

use Dompdf\Dompdf;
use Dompdf\Options;

/* =========================
   ตั้งค่า Dompdf
========================= */
$options = new Options();
$options->set('isRemoteEnabled', true);
$options->set('defaultFont', 'sarabun');
$options->setChroot(__DIR__);

$dompdf = new Dompdf($options);

/* =========================
   รับรูปกราฟ
========================= */
$chart1 = $_POST['chartImage'] ?? null;
if (!$chart1)
    exit("No chart image");

/* =========================
   ปีปัจจุบัน
========================= */
$year = date('Y');
$thaiYear = $year + 543;

/* =========================
   Query สรุปทั้งปี
========================= */
$stmt = $conn->prepare("
    SELECT 
        MONTH(created_at) as m,
        COUNT(*) as total,
        SUM(CASE WHEN technician_done=1 THEN 1 ELSE 0 END) as done
    FROM reports
    WHERE YEAR(created_at)=:year
    GROUP BY MONTH(created_at)
");
$stmt->execute(['year' => $year]);
$data = $stmt->fetchAll(PDO::FETCH_ASSOC);

/* =========================
   เตรียมข้อมูล 12 เดือน
========================= */
$months = [
    1 => "มกราคม",
    2 => "กุมภาพันธ์",
    3 => "มีนาคม",
    4 => "เมษายน",
    5 => "พฤษภาคม",
    6 => "มิถุนายน",
    7 => "กรกฎาคม",
    8 => "สิงหาคม",
    9 => "กันยายน",
    10 => "ตุลาคม",
    11 => "พฤศจิกายน",
    12 => "ธันวาคม"
];

$summary = [];
foreach ($months as $i => $name) {
    $summary[$i] = ['name' => $name, 'total' => 0, 'done' => 0, 'remain' => 0];
}

foreach ($data as $row) {
    $m = (int) $row['m'];
    $total = (int) $row['total'];
    $done = (int) $row['done'];
    $summary[$m]['total'] = $total;
    $summary[$m]['done'] = $done;
    $summary[$m]['remain'] = $total - $done;
}

/* =========================
   Path ฟอนต์ + โลโก้
========================= */
$fontRegular = realpath('fonts/Sarabun-Regular.ttf');
$fontBold = realpath('fonts/Sarabun-Bold.ttf');
$logoPath = realpath('img/logo.png');

/* =========================
   สร้างตาราง HTML
========================= */
$tableRows = '';
foreach ($summary as $m) {
    $tableRows .= "
    <tr>
        <td>{$m['name']}</td>
        <td>{$m['total']}</td>
        <td>{$m['done']}</td>
        <td>{$m['remain']}</td>
    </tr>";
}

/* =========================
   HTML PDF
========================= */
$html = '
<meta http-equiv="Content-Type" content="text/html; charset=utf-8"/>

<style>
@font-face { font-family:sarabun; src:url("' . $fontRegular . '"); }
@font-face { font-family:sarabun; src:url("' . $fontBold . '"); font-weight:bold; }

body{font-family:sarabun;font-size:16px;margin:40px;color:#333;}
.header{text-align:center;margin-bottom:20px;}
.logo{width:200px;margin-bottom:10px;}
.section-title{font-size:18px;font-weight:bold;margin-top:25px;border-bottom:1px solid #ccc;padding-bottom:5px;}
table{width:100%;border-collapse:collapse;margin-top:15px;}
th,td{border:1px solid #999;padding:10px;text-align:center;}
th{background:#f2f2f2;}
.footer{margin-top:40px;font-size:12px;text-align:right;color:#777;}
.chart img{width:100%;}
</style>

<div class="header">
    <img src="' . $logoPath . '" class="logo">
    <h2>รายงานสถิติการแจ้งซ่อมประจำปี ' . $thaiYear . '</h2>
    <h3>เว็บไซต์แจ้งซ่อมอุปกรณ์และซอฟต์แวร์คอมพิวเตอร์<br>
     แผนกเทคโนโลยีสารสนเทศ วิทยาลัยเทคนิคสิงห์บุรี</h3>
    <div>แผนกเทคโนโลยีสารสนเทศ วิทยาลัยเทคนิคสิงห์บุรี</div>
    <div>วันที่ออกรายงาน: ' . date("d/m/Y") . '</div>
</div>

<div class="section-title">กราฟภาพรวมทั้งปี</div>
<div class="chart">
    <img src="' . $chart1 . '">
</div>

<div class="section-title">ตารางสรุปข้อมูลรายเดือน</div>
<table>
<tr>
    <th>เดือน</th>
    <th>จำนวนแจ้งซ่อม</th>
    <th>เสร็จสิ้น</th>
    <th>คงเหลือ</th>
</tr>
' . $tableRows . '
</table>

<div class="footer">เอกสารนี้ถูกสร้างโดยระบบอัตโนมัติ</div>
';

/* =========================
   สร้าง PDF
========================= */
$dompdf->loadHtml($html, 'UTF-8');
$dompdf->setPaper('A4', 'portrait');
$dompdf->render();

$filename = "รายงานสรุปประจำปี_" . $thaiYear . ".pdf";
$dompdf->stream($filename, ["Attachment" => true]);

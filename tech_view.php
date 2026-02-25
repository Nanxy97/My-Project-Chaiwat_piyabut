<?php
require "./config/db-report.php";
$id = $_GET['id'];

$stmt = $conn->prepare("SELECT * FROM reports WHERE id=?");
$stmt->execute([$id]);
$report = $stmt->fetch();
?>

<h3>งานเลขที่ <?= $report['id'] ?></h3>

<p><b>รายละเอียด:</b> <?= htmlspecialchars($report['detail']) ?></p>

<form action="tech_submit.php" method="post" enctype="multipart/form-data">
<input type="hidden" name="id" value="<?= $id ?>">

<textarea name="note" placeholder="รายละเอียดการซ่อม" required></textarea>

<input type="file" name="image" accept="image/*" required>

<button type="submit">✅ ส่งงานซ่อมเสร็จ</button>
</form>

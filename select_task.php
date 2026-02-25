<?php
require "./config/db-report.php";

$id = $_POST['id'] ?? null;
if (!$id)
    exit;


$stmt = $conn->prepare("SELECT is_selected FROM reports WHERE id = ?");
$stmt->execute([$id]);
$current = $stmt->fetchColumn();


$new = ($current == 1) ? 0 : 1;

$update = $conn->prepare("UPDATE reports SET is_selected = ? WHERE id = ?");
$update->execute([$new, $id]);

header("Location: admin_reports.php");
exit;


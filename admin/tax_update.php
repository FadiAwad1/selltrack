<?php
require_once '../includes/auth.php';
require_once '../config/db.php';

$id = $_POST['tax_id'] ?? null;
$name = $_POST['tax_name'] ?? '';
$rate = $_POST['tax_rate'] ?? 0;
$desc = $_POST['description'] ?? '';

if (!$id || !$name) die("❌ بيانات ناقصة.");

$stmt = $conn->prepare("UPDATE taxes SET tax_name = ?, tax_rate = ?, description = ? WHERE tax_id = ?");
$stmt->execute([$name, $rate, $desc, $id]);

header("Location: taxes.php?updated=1");
exit();

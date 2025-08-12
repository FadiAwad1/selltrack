<?php
require_once '../includes/auth.php';
require_once '../config/db.php';

$name = $_POST['tax_name'] ?? '';
$rate = $_POST['tax_rate'] ?? 0;
$desc = $_POST['description'] ?? '';

if (!$name || $rate === '') {
  die("❌ يجب إدخال الاسم والنسبة.");
}

$stmt = $conn->prepare("INSERT INTO taxes (tax_name, tax_rate, description) VALUES (?, ?, ?)");
$stmt->execute([$name, $rate, $desc]);

header("Location: taxes.php?added=1");
exit();

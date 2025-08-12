<?php
require_once '../includes/auth.php';
require_once '../config/db.php';

$name = $_POST['name'] ?? '';
$description = $_POST['description'] ?? '';
$is_active = $_POST['is_active'] ?? 1;

if (!$name) {
  die("❌ اسم الماركة مطلوب.");
}

$stmt = $conn->prepare("INSERT INTO brands (name, description, is_active) VALUES (?, ?, ?)");
$stmt->execute([$name, $description, $is_active]);

header("Location: brands.php?added=1");
exit();

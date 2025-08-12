<?php
require_once '../includes/auth.php';
require_once '../config/db.php';

$name = $_POST['name'] ?? '';
$desc = $_POST['description'] ?? '';
$active = $_POST['is_active'] ?? 1;

if (!$name) die("❌ الاسم مطلوب.");

$stmt = $conn->prepare("INSERT INTO categories (name, description, is_active) VALUES (?, ?, ?)");
$stmt->execute([$name, $desc, $active]);

header("Location: categories.php?added=1");
exit();

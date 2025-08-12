<?php
require_once '../includes/auth.php';
require_once '../config/db.php';

$id = $_POST['category_id'] ?? null;
$name = $_POST['name'] ?? '';
$desc = $_POST['description'] ?? '';
$active = $_POST['is_active'] ?? 1;

if (!$id || !$name) die("❌ بيانات ناقصة.");

$stmt = $conn->prepare("UPDATE categories SET name = ?, description = ?, is_active = ? WHERE category_id = ?");
$stmt->execute([$name, $desc, $active, $id]);

header("Location: categories.php?updated=1");
exit();

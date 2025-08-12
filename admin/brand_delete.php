<?php
require_once '../includes/auth.php';
require_once '../config/db.php';

$id = $_GET['id'] ?? null;
if (!$id) die("رقم غير صالح.");

$stmt = $conn->prepare("DELETE FROM brands WHERE brand_id = ?");
$stmt->execute([$id]);

header("Location: brands.php?deleted=1");
exit();

<?php
require_once '../includes/auth.php';
require_once '../config/db.php';

$id = $_GET['id'] ?? null;
if (!$id) die("رقم غير صالح.");

$stmt = $conn->prepare("DELETE FROM suppliers WHERE supplier_id = ?");
$stmt->execute([$id]);

header("Location: suppliers.php?deleted=1");
exit();

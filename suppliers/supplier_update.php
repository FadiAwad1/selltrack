<?php
require_once '../includes/auth.php';
require_once '../config/db.php';

$id = $_POST['supplier_id'] ?? null;
$name = $_POST['name'] ?? '';
$phone = $_POST['phone'] ?? '';
$email = $_POST['email'] ?? '';
$address = $_POST['address'] ?? '';

if (!$id || !$name) die("❌ بيانات ناقصة.");

$stmt = $conn->prepare("UPDATE suppliers SET name = ?, phone = ?, email = ?, address = ? WHERE supplier_id = ?");
$stmt->execute([$name, $phone, $email, $address, $id]);

header("Location: suppliers.php?updated=1");
exit();

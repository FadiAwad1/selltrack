<?php
require_once '../includes/auth.php';
require_once '../config/db.php';

$name = $_POST['name'] ?? '';
$phone = $_POST['phone'] ?? '';
$email = $_POST['email'] ?? '';
$address = $_POST['address'] ?? '';

if (!$name) die("❌ اسم المورد مطلوب.");

$stmt = $conn->prepare("INSERT INTO suppliers (name, phone, email, address) VALUES (?, ?, ?, ?)");
$stmt->execute([$name, $phone, $email, $address]);

header("Location: suppliers.php?added=1");
exit();

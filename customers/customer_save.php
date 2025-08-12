<?php
require_once '../includes/auth.php';
require_once '../config/db.php';

$name = $_POST['name'] ?? '';
$phone = $_POST['phone'] ?? '';
$email = $_POST['email'] ?? '';
$address = $_POST['address'] ?? '';

if (!$name) die("❌ اسم العميل مطلوب.");

$stmt = $conn->prepare("INSERT INTO customers (name, phone, email, address) VALUES (?, ?, ?, ?)");
$stmt->execute([$name, $phone, $email, $address]);

header("Location: customers.php?added=1");
exit();

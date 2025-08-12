<?php
require_once '../includes/auth.php';
require_once '../config/db.php';

$id = $_POST['customer_id'] ?? null;
$name = $_POST['name'] ?? '';
$phone = $_POST['phone'] ?? '';
$email = $_POST['email'] ?? '';
$address = $_POST['address'] ?? '';

if (!$id || !$name) die("❌ بيانات ناقصة.");

$stmt = $conn->prepare("UPDATE customers SET name = ?, phone = ?, email = ?, address = ? WHERE customer_id = ?");
$stmt->execute([$name, $phone, $email, $address, $id]);

header("Location: customers.php?updated=1");
exit();

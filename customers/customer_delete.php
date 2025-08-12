<?php
require_once '../includes/auth.php';
require_once '../config/db.php';

$id = $_GET['id'] ?? null;
if (!$id) die("رقم غير صالح.");

$stmt = $conn->prepare("DELETE FROM customers WHERE customer_id = ?");
$stmt->execute([$id]);

header("Location: customers.php?deleted=1");
exit();

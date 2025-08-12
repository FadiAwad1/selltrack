<?php
require_once '../includes/auth.php';
require_once '../config/db.php';

$method_name = $_POST['method_name'] ?? '';
$is_active = $_POST['is_active'] ?? 1;

$stmt = $conn->prepare("INSERT INTO payment_methods (method_name, is_active) VALUES (?, ?)");
$stmt->execute([$method_name, $is_active]);

header("Location: payment_methods.php");
exit();

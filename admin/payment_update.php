<?php
require_once '../includes/auth.php';
require_once '../config/db.php';

$id = $_POST['id'];
$name = $_POST['method_name'];
$active = $_POST['is_active'];

$stmt = $conn->prepare("UPDATE payment_methods SET method_name = ?, is_active = ? WHERE payment_method_id = ?");
$stmt->execute([$name, $active, $id]);

header("Location: payment_methods.php");
exit();

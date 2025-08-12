<?php
require_once '../includes/auth.php';
require_once '../config/db.php';

$id = $_GET['id'] ?? null;
if ($id) {
  $stmt = $conn->prepare("DELETE FROM payment_methods WHERE payment_method_id = ?");
  $stmt->execute([$id]);
}

header("Location: payment_methods.php");
exit();

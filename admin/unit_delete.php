<?php
require_once '../includes/auth.php';
require_once '../config/db.php';

$unit_id = $_GET['id'] ?? null;
if (!$unit_id) {
  die("رقم الوحدة غير موجود.");
}

try {
  $stmt = $conn->prepare("DELETE FROM units WHERE unit_id = ?");
  $stmt->execute([$unit_id]);

  header("Location: units.php?deleted=1");
  exit();

} catch (PDOException $e) {
  die("فشل الحذف: " . $e->getMessage());
}

<?php
require_once '../includes/auth.php';
require_once '../config/db.php';

$unit_id = $_POST['unit_id'] ?? null;
$unit_name = $_POST['unit_name'] ?? '';
$description = $_POST['description'] ?? null;

if (!$unit_id || !$unit_name) {
  die("❌ يجب إدخال اسم الوحدة.");
}

try {
  $stmt = $conn->prepare("UPDATE units SET unit_name = :unit_name, description = :description WHERE unit_id = :unit_id");
  $stmt->execute([
    ':unit_name' => $unit_name,
    ':description' => $description,
    ':unit_id' => $unit_id
  ]);

  header("Location: units.php?updated=1");
  exit();

} catch (PDOException $e) {
  die("خطأ في تحديث الوحدة: " . $e->getMessage());
}

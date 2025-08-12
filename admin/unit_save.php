<?php
require_once '../includes/auth.php';
require_once '../config/db.php';

// استقبال البيانات
$unit_name = $_POST['unit_name'] ?? '';
$description = $_POST['description'] ?? null;

if (!$unit_name) {
  die("❌ يجب إدخال اسم الوحدة.");
}

try {
  $stmt = $conn->prepare("INSERT INTO units (unit_name, description) VALUES (:unit_name, :description)");
  $stmt->execute([
    ':unit_name' => $unit_name,
    ':description' => $description
  ]);

  header("Location: units.php?added=1");
  exit();

} catch (PDOException $e) {
  die("فشل في إضافة الوحدة: " . $e->getMessage());
}

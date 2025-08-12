<?php
require_once '../includes/auth.php';
require_once '../config/db.php';

$user_id = $_GET['id'] ?? null;
if (!$user_id) {
  die("رقم المستخدم غير موجود.");
}

// جلب الحالة الحالية
$stmt = $conn->prepare("SELECT is_active FROM users WHERE user_id = ?");
$stmt->execute([$user_id]);
$user = $stmt->fetch();

if (!$user) {
  die("المستخدم غير موجود.");
}

// عكس الحالة (0 ↔ 1)
$new_status = $user['is_active'] ? 0 : 1;

// تحديث الحالة
$stmt = $conn->prepare("UPDATE users SET is_active = ? WHERE user_id = ?");
$stmt->execute([$new_status, $user_id]);

header("Location: users.php?status=1");
exit();

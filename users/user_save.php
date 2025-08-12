<?php
require_once '../includes/auth.php';
require_once '../config/db.php';

// استقبال البيانات من النموذج
$username = $_POST['username'] ?? '';
$password = $_POST['password'] ?? '';
$role = $_POST['role'] ?? '';
$email = $_POST['email'] ?? null;
$phone = $_POST['phone'] ?? null;
$is_active = $_POST['is_active'] ?? 1;

// تحقق أساسي
if (!$username || !$password || !$role) {
  die("يجب إدخال اسم المستخدم وكلمة المرور والدور.");
}

// تشفير كلمة المرور
$hashed_password = password_hash($password, PASSWORD_BCRYPT);

try {
  $stmt = $conn->prepare("INSERT INTO users 
      (username, password, role, email, phone, is_active) 
      VALUES 
      (:username, :password, :role, :email, :phone, :is_active)");

  $stmt->execute([
    ':username' => $username,
    ':password' => $hashed_password,
    ':role'     => $role,
    ':email'    => $email,
    ':phone'    => $phone,
    ':is_active'=> $is_active
  ]);

  header("Location: users.php?added=1");
  exit();

} catch (PDOException $e) {
  die("حدث خطأ أثناء إضافة المستخدم: " . $e->getMessage());
}

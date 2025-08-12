<?php
require_once '../includes/auth.php';
require_once '../config/db.php';

$user_id = $_POST['user_id'] ?? null;
$username = $_POST['username'] ?? '';
$password = $_POST['password'] ?? null;
$role = $_POST['role'] ?? '';
$email = $_POST['email'] ?? null;
$phone = $_POST['phone'] ?? null;
$is_active = $_POST['is_active'] ?? 1;

if (!$user_id || !$username || !$role) {
  die("بيانات غير مكتملة");
}

try {
  // نجهز التحديث بدون الباسورد
  $sql = "UPDATE users SET 
            username = :username,
            role = :role,
            email = :email,
            phone = :phone,
            is_active = :is_active";

  // إذا تم إدخال كلمة مرور جديدة
  if (!empty($password)) {
    $sql .= ", password = :password";
    $updatePassword = true;
  } else {
    $updatePassword = false;
  }

  $sql .= " WHERE user_id = :user_id";

  $stmt = $conn->prepare($sql);

  $params = [
    ':username'   => $username,
    ':role'       => $role,
    ':email'      => $email,
    ':phone'      => $phone,
    ':is_active'  => $is_active,
    ':user_id'    => $user_id
  ];

  if ($updatePassword) {
    $params[':password'] = password_hash($password, PASSWORD_BCRYPT);
  }

  $stmt->execute($params);

  header("Location: users.php?updated=1");
  exit();

} catch (PDOException $e) {
  die("فشل التحديث: " . $e->getMessage());
}

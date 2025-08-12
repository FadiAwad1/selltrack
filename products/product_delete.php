<?php
require_once '../includes/auth.php';
require_once '../config/db.php';

$product_id = $_GET['id'] ?? null;

if (!$product_id) {
  die("رقم المنتج غير موجود.");
}

// جلب الصورة (إن وجدت)
$stmt = $conn->prepare("SELECT image FROM products WHERE product_id = ?");
$stmt->execute([$product_id]);
$product = $stmt->fetch();

if (!$product) {
  die("المنتج غير موجود.");
}

// حذف الصورة من المجلد
if ($product['image'] && file_exists('../' . $product['image'])) {
  unlink('../' . $product['image']);
}

// حذف المنتج من قاعدة البيانات
$stmt = $conn->prepare("DELETE FROM products WHERE product_id = ?");
$stmt->execute([$product_id]);

header("Location: products.php?deleted=1");
exit();

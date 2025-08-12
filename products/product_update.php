<?php
require_once '../includes/auth.php';
require_once '../config/db.php';

if (!isset($_POST['product_id'])) {
  die("رقم المنتج غير موجود");
}

$product_id       = $_POST['product_id'];
$name             = $_POST['name'] ?? '';
$description      = $_POST['description'] ?? '';
$price            = $_POST['price'] ?? 0;
$purchase_price   = $_POST['purchase_price'] ?? 0;
$quantity         = $_POST['quantity'] ?? 0;
$category_id      = $_POST['category_id'] ?: null;
$brand_id         = $_POST['brand_id'] ?: null;
$unit_id          = $_POST['unit_id'] ?: null;
$tax_id           = $_POST['tax_id'] ?: null;
$barcode          = $_POST['barcode'] ?? '';
$serial_number    = $_POST['serial_number'] ?? '';
$is_active        = $_POST['is_active'] ?? 1;

// جلب الصورة الحالية
$stmt = $conn->prepare("SELECT image FROM products WHERE product_id = ?");
$stmt->execute([$product_id]);
$existing = $stmt->fetch();
$image_path = $existing['image'] ?? null;

// التعامل مع صورة جديدة
if (isset($_FILES['image']) && $_FILES['image']['error'] == 0) {
  $image_name = time() . '_' . basename($_FILES['image']['name']);
  $target_dir = '../assets/images/products/';
  $target_file = $target_dir . $image_name;

  $ext = strtolower(pathinfo($target_file, PATHINFO_EXTENSION));
  $allowed_exts = ['jpg', 'jpeg', 'png', 'gif'];

  if (in_array($ext, $allowed_exts)) {
    if (!is_dir($target_dir)) {
      mkdir($target_dir, 0777, true);
    }

    move_uploaded_file($_FILES['image']['tmp_name'], $target_file);
    $image_path = 'assets/images/products/' . $image_name;

    // حذف القديمة (اختياري)
    if ($existing['image'] && file_exists('../' . $existing['image'])) {
      unlink('../' . $existing['image']);
    }
  }
}

try {
  $sql = "UPDATE products SET 
            name = :name,
            description = :description,
            price = :price,
            purchase_price = :purchase_price,
            quantity = :quantity,
            category_id = :category_id,
            brand_id = :brand_id,
            unit_id = :unit_id,
            tax_id = :tax_id,
            barcode = :barcode,
            serial_number = :serial_number,
            is_active = :is_active,
            image = :image
          WHERE product_id = :product_id";

  $stmt = $conn->prepare($sql);
  $stmt->execute([
    ':name'           => $name,
    ':description'    => $description,
    ':price'          => $price,
    ':purchase_price' => $purchase_price,
    ':quantity'       => $quantity,
    ':category_id'    => $category_id,
    ':brand_id'       => $brand_id,
    ':unit_id'        => $unit_id,
    ':tax_id'         => $tax_id,
    ':barcode'        => $barcode,
    ':serial_number'  => $serial_number,
    ':is_active'      => $is_active,
    ':image'          => $image_path,
    ':product_id'     => $product_id
  ]);

  header("Location: products.php?updated=1");
  exit();

} catch (PDOException $e) {
  die("فشل في تحديث المنتج: " . $e->getMessage());
}

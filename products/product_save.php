<?php
require_once '../includes/auth.php';
require_once '../config/db.php';

// استلام البيانات من النموذج
$name            = $_POST['name'] ?? '';
$description     = $_POST['description'] ?? '';
$price           = $_POST['price'] ?? 0;
$purchase_price  = $_POST['purchase_price'] ?? 0;
$quantity        = $_POST['quantity'] ?? 0;
$category_id     = $_POST['category_id'] ?: null;
$brand_id        = $_POST['brand_id'] ?: null;
$unit_id         = $_POST['unit_id'] ?: null;
$tax_id          = $_POST['tax_id'] ?: null;
$barcode         = $_POST['barcode'] ?? '';
$serial_number   = $_POST['serial_number'] ?? '';
$is_active       = $_POST['is_active'] ?? 1;

// التعامل مع الصورة
$image_path = null;
if (isset($_FILES['image']) && $_FILES['image']['error'] == 0) {
    $image_name = time() . '_' . basename($_FILES['image']['name']);
    $target_dir = '../assets/images/products/';
    $target_file = $target_dir . $image_name;

    // التحقق من الامتداد
    $ext = strtolower(pathinfo($target_file, PATHINFO_EXTENSION));
    $allowed_exts = ['jpg', 'jpeg', 'png', 'gif'];

    if (in_array($ext, $allowed_exts)) {
        if (!is_dir($target_dir)) {
            mkdir($target_dir, 0777, true);
        }

        move_uploaded_file($_FILES['image']['tmp_name'], $target_file);
        $image_path = 'assets/images/products/' . $image_name;
    }
}

try {
    $sql = "INSERT INTO products 
        (name, description, price, purchase_price, quantity, category_id, brand_id, unit_id, tax_id, barcode, serial_number, is_active, image)
        VALUES 
        (:name, :description, :price, :purchase_price, :quantity, :category_id, :brand_id, :unit_id, :tax_id, :barcode, :serial_number, :is_active, :image)";
    
    $stmt = $conn->prepare($sql);
    $stmt->execute([
        ':name'            => $name,
        ':description'     => $description,
        ':price'           => $price,
        ':purchase_price'  => $purchase_price,
        ':quantity'        => $quantity,
        ':category_id'     => $category_id,
        ':brand_id'        => $brand_id,
        ':unit_id'         => $unit_id,
        ':tax_id'          => $tax_id,
        ':barcode'         => $barcode,
        ':serial_number'   => $serial_number,
        ':is_active'       => $is_active,
        ':image'           => $image_path
    ]);

    header("Location: products.php?success=1");
    exit();

} catch (PDOException $e) {
    die("خطأ أثناء حفظ المنتج: " . $e->getMessage());
}

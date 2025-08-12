<?php
include '../config/db.php';
session_start();

$sale_id = $_GET['id'] ?? null;
if (!$sale_id) die("رقم الفاتورة غير موجود");

try {
    $conn->beginTransaction();

    // استرجاع الكميات قبل الحذف
    $stmt = $conn->prepare("SELECT * FROM sales_details WHERE sale_id = ?");
    $stmt->execute([$sale_id]);
    $details = $stmt->fetchAll();

    foreach ($details as $item) {
        $conn->prepare("UPDATE products SET quantity = quantity - ? WHERE product_id = ?")
            ->execute([$item['quantity'], $item['product_id']]);
    }

    // حذف التفاصيل ثم الفاتورة
    $conn->prepare("DELETE FROM sales_details WHERE sale_id = ?")->execute([$sale_id]);
    $conn->prepare("DELETE FROM sales WHERE sale_id = ?")->execute([$sale_id]);

    $conn->commit();
    header("Location: sales_list.php?deleted=1");
    exit;
} catch (Exception $e) {
    $conn->rollBack();
    die("فشل الحذف: " . $e->getMessage());
}

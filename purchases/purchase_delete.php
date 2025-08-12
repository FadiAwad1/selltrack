<?php
include '../config/db.php';
session_start();

$purchase_id = $_GET['id'] ?? null;
if (!$purchase_id) die("رقم الفاتورة غير موجود");

try {
    $conn->beginTransaction();

    // استرجاع الكميات قبل الحذف
    $stmt = $conn->prepare("SELECT * FROM purchase_details WHERE purchase_id = ?");
    $stmt->execute([$purchase_id]);
    $details = $stmt->fetchAll();

    foreach ($details as $item) {
        $conn->prepare("UPDATE products SET quantity = quantity - ? WHERE product_id = ?")
            ->execute([$item['quantity'], $item['product_id']]);
    }

    // حذف التفاصيل ثم الفاتورة
    $conn->prepare("DELETE FROM purchase_details WHERE purchase_id = ?")->execute([$purchase_id]);
    $conn->prepare("DELETE FROM purchases WHERE purchase_id = ?")->execute([$purchase_id]);

    $conn->commit();
    header("Location: purchase_list.php?deleted=1");
    exit;
} catch (Exception $e) {
    $conn->rollBack();
    die("فشل الحذف: " . $e->getMessage());
}

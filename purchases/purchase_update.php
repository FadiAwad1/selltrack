<?php
include '../config/db.php';
session_start();

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    try {
        $purchase_id = $_POST['purchase_id'];
        $supplier_id = $_POST['supplier_id'];
        $payment_method_id = $_POST['payment_method_id'];
        $purchase_date = $_POST['purchase_date'];
        $notes = $_POST['notes'] ?? '';
        $user_id = $_SESSION['user_id'] ?? 1;
        $products = json_decode($_POST['product_data'], true);

        if (!$purchase_id || empty($products)) {
            die("بيانات ناقصة.");
        }

        $total_amount = array_sum(array_map(fn($item) => $item['quantity'] * $item['unit_price'], $products));

        $conn->beginTransaction();

        // 1. تحديث الفاتورة
        $stmt = $conn->prepare("UPDATE purchases SET supplier_id=?, payment_method_id=?, purchase_date=?, total_amount=?, notes=? WHERE purchase_id=?");
        $stmt->execute([$supplier_id, $payment_method_id, $purchase_date, $total_amount, $notes, $purchase_id]);

        // 2. استرجاع الكميات القديمة
        $oldDetails = $conn->prepare("SELECT * FROM purchase_details WHERE purchase_id = ?");
        $oldDetails->execute([$purchase_id]);
        foreach ($oldDetails as $item) {
            $conn->prepare("UPDATE products SET quantity = quantity - ? WHERE product_id = ?")
                ->execute([$item['quantity'], $item['product_id']]);
        }

        // 3. حذف التفاصيل القديمة
        $conn->prepare("DELETE FROM purchase_details WHERE purchase_id = ?")->execute([$purchase_id]);

        // 4. إضافة التفاصيل الجديدة وتحديث المخزون
        $insertDetail = $conn->prepare("INSERT INTO purchase_details (purchase_id, product_id, quantity, unit_price, total_price) VALUES (?, ?, ?, ?, ?)");
        $updateQty = $conn->prepare("UPDATE products SET quantity = quantity + ? WHERE product_id = ?");

        foreach ($products as $item) {
            $insertDetail->execute([$purchase_id, $item['product_id'], $item['quantity'], $item['unit_price'], $item['quantity'] * $item['unit_price']]);
            $updateQty->execute([$item['quantity'], $item['product_id']]);
        }

        $conn->commit();
        header("Location: purchase_list.php?updated=1");
        exit;
    } catch (Exception $e) {
        $conn->rollBack();
        die("فشل التحديث: " . $e->getMessage());
    }
} else {
    die("طلب غير صالح.");
}

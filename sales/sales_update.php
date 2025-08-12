<?php
include '../config/db.php';
session_start();

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    try {
        $sale_id = $_POST['sale_id'];
        $customer_id = $_POST['customer_id'];
        $payment_method_id = $_POST['payment_method_id'];
        $sale_date = $_POST['sale_date'];
        $notes = $_POST['notes'] ?? '';
        $user_id = $_SESSION['user_id'] ?? 1;
        $products = json_decode($_POST['product_data'], true);

        if (!$sale_id || empty($products)) {
            die("بيانات ناقصة.");
        }

        $total_amount = array_sum(array_map(fn($item) => $item['quantity'] * $item['unit_price'], $products));

        $conn->beginTransaction();

        // 1. تحديث الفاتورة
        $stmt = $conn->prepare("UPDATE sales SET customer_id=?, payment_method_id=?, sale_date=?, total_amount=?, notes=? WHERE sale_id=?");
        $stmt->execute([$customer_id, $payment_method_id, $sale_date, $total_amount, $notes, $sale_id]);

        // 2. استرجاع الكميات القديمة
        $oldDetails = $conn->prepare("SELECT * FROM sales_details WHERE sale_id = ?");
        $oldDetails->execute([$sale_id]);
        foreach ($oldDetails as $item) {
            $conn->prepare("UPDATE products SET quantity = quantity - ? WHERE product_id = ?")
                ->execute([$item['quantity'], $item['product_id']]);
        }

        // 3. حذف التفاصيل القديمة
        $conn->prepare("DELETE FROM sales_details WHERE sale_id = ?")->execute([$sale_id]);

        // 4. إضافة التفاصيل الجديدة وتحديث المخزون
        $insertDetail = $conn->prepare("INSERT INTO sales_details (sale_id, product_id, quantity, unit_price, total_price) VALUES (?, ?, ?, ?, ?)");
        $updateQty = $conn->prepare("UPDATE products SET quantity = quantity + ? WHERE product_id = ?");

        foreach ($products as $item) {
            $insertDetail->execute([$sale_id, $item['product_id'], $item['quantity'], $item['unit_price'], $item['quantity'] * $item['unit_price']]);
            $updateQty->execute([$item['quantity'], $item['product_id']]);
        }

        $conn->commit();
        header("Location: sale_list.php?updated=1");
        exit;
    } catch (Exception $e) {
        $conn->rollBack();
        die("فشل التحديث: " . $e->getMessage());
    }
} else {
    die("طلب غير صالح.");
}

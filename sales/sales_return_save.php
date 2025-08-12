<?php
session_start();
include '../config/db.php';

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    try {
        $sale_id = $_POST['sale_id'];
        $return_date = $_POST['return_date'] ?? date('Y-m-d');
        $reason = $_POST['reason'] ?? '';
        $user_id = $_SESSION['user_id'] ?? null;
        $products = $_POST['products'] ?? [];

        if (!$user_id) {
            die("المستخدم غير معروف.");
        }

        if (empty($sale_id) || empty($products)) {
            die("البيانات ناقصة.");
        }

        // حساب الإجمالي
        $total_amount = 0;
        foreach ($products as $item) {
            $qty = (int) $item['quantity'];
            $unit_price = (float) $item['unit_price'];
            if ($qty > 0) {
                $total_amount += $qty * $unit_price;
            }
        }

        if ($total_amount <= 0) {
            die("لم يتم تحديد أي منتجات للمرتجع.");
        }

        $conn->beginTransaction();

        // 1. إدخال سجل المرتجع
        $stmt = $conn->prepare("
            INSERT INTO returns (sale_id, return_date, total_amount, reason, user_id)
            VALUES (?, ?, ?, ?, ?)
        ");
        $stmt->execute([$sale_id, $return_date, $total_amount, $reason, $user_id]);
        $return_id = $conn->lastInsertId();

        // 2. تفاصيل المرتجع (يجب أن يكون جدول sale_return_details موجود)
        $insertDetail = $conn->prepare("
            INSERT INTO sale_return_details (return_id, product_id, quantity, unit_price, total_price)
            VALUES (?, ?, ?, ?, ?)
        ");
        $updateProduct = $conn->prepare("UPDATE products SET quantity = quantity + ? WHERE product_id = ?");

        foreach ($products as $item) {
            $qty = (int) $item['quantity'];
            $unit_price = (float) $item['unit_price'];
            $product_id = $item['product_id'];

            if ($qty <= 0) continue;

            $total = $qty * $unit_price;
            $insertDetail->execute([$return_id, $product_id, $qty, $unit_price, $total]);
            $updateProduct->execute([$qty, $product_id]);
        }

        $conn->commit();
        header("Location: sales_return_list.php?success=1");
        exit;

    } catch (Exception $e) {
        $conn->rollBack();
        die("فشل في حفظ المرتجع: " . $e->getMessage());
    }
} else {
    die("طلب غير صالح.");
}

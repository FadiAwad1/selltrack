<?php
include '../config/db.php';
include '../includes/auth.php';
session_start();
if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    try {
        $customer_id = $_POST['customer_id'];
        $payment_method_id = $_POST['payment_method_id'];
        $sale_date = $_POST['sale_date'] ?? date('Y-m-d');
        $note = $_POST['note'] ?? '';
        $user_id = $_SESSION['user_id'] ?? null;
        if (!$user_id) {
            die("لم يتم التعرف على المستخدم.");
        }

        $products_json = $_POST['product_data'] ?? '[]';
        $products = json_decode($products_json, true);

        if (empty($products)) {
            die("لم يتم إدخال أي منتجات.");
        }
        $invoice_number = 'INV-' . date('YmdHis'); // مثال: INV-20250728150900
        $total_amount = array_sum(array_map(fn($item) => $item['quantity'] * $item['unit_price'], $products));

        $conn->beginTransaction();

        $stmt = $conn->prepare("INSERT INTO sales (sale_date, customer_id, total_amount, payment_method_id, user_id, invoice_number, note)
                        VALUES (?, ?, ?, ?, ?, ?, ?)");
$stmt->execute([
    $sale_date,
    $customer_id,
    $total_amount,
    $payment_method_id,
    $user_id,
    $invoice_number, // تمت إضافته هنا
    $note
]);


        $sale_id = $conn->lastInsertId();

        $stmtDetail = $conn->prepare("INSERT INTO sales_details (sale_id, product_id, quantity, unit_price, total_price) VALUES (?, ?, ?, ?, ?)");
        $stmtUpdateQty = $conn->prepare("UPDATE products SET quantity = quantity - ? WHERE product_id = ?");

        foreach ($products as $item) {
            $product_id = $item['product_id'];
            $quantity = $item['quantity'];
            $unit_price = $item['unit_price'];
            $total_price = $quantity * $unit_price;

            $stmtDetail->execute([$sale_id, $product_id, $quantity, $unit_price, $total_price]);
            $stmtUpdateQty->execute([$quantity, $product_id]);
        }

        $conn->commit();

        header("Location: sales_list.php?success=1");
        exit;
    } catch (Exception $e) {
        $conn->rollBack();
        die("فشل الحفظ: " . $e->getMessage());
    }
} else {
    die("طريقة الطلب غير صحيحة.");
}

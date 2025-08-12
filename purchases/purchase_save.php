<?php
include '../config/db.php';
require_once '../includes/auth.php';

$invoice_number = 'PUR-' . date('YmdHis');
    // توليد رقم الفاتورة بشكل تلقائي (مثلاً: PUR-00001)
    $stmtMax = $conn->query("SELECT MAX(purchase_id) as max_id FROM purchases");
    $maxIdRow = $stmtMax->fetch(PDO::FETCH_ASSOC);
    $nextId = ($maxIdRow['max_id'] ?? 0) + 1;
    $invoice_number = 'PUR-' . str_pad($nextId, 5, '0', STR_PAD_LEFT);

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    try {
        // اجلب البيانات من النموذج
        $supplier_id = $_POST['supplier_id'];
        $payment_method_id = $_POST['payment_method_id'];
        $purchase_date = $_POST['purchase_date'] ?? date('Y-m-d');
        $notes = $_POST['notes'] ?? '';
        $user_id = $_SESSION['user_id'] ?? null;
        if (!$user_id) {
            die("لم يتم التعرف على المستخدم.");
            }

        $products_json = $_POST['product_data'] ?? '[]';
        $products = json_decode($products_json, true);

        if (empty($products)) {
            die("لم يتم إدخال أي منتجات.");
        }

        // حساب الإجمالي الكلي
        $total_amount = array_sum(array_map(fn($item) => $item['quantity'] * $item['unit_price'], $products));

        // ابدأ المعاملة
        $conn->beginTransaction();

        // 1. إدخال الفاتورة في جدول purchases
        $stmt = $conn->prepare("INSERT INTO purchases (purchase_date, supplier_id, total_amount, payment_method_id, user_id, notes, invoice_number) VALUES (?, ?, ?, ?, ?, ?, ?)");
$stmt->execute([$purchase_date, $supplier_id, $total_amount, $payment_method_id, $user_id, $notes, $invoice_number]);


        $purchase_id = $conn->lastInsertId();

        // 2. إدخال المنتجات في جدول purchase_details
        $stmtDetail = $conn->prepare("INSERT INTO purchase_details (purchase_id, product_id, quantity, unit_price, total_price) VALUES (?, ?, ?, ?, ?)");

        // 3. تحديث الكمية في جدول المنتجات
        $stmtUpdateQty = $conn->prepare("UPDATE products SET quantity = quantity + ? WHERE product_id = ?");

        foreach ($products as $item) {
            $product_id = $item['product_id'];
            $quantity = $item['quantity'];
            $unit_price = $item['unit_price'];
            $total_price = $quantity * $unit_price;

            $stmtDetail->execute([$purchase_id, $product_id, $quantity, $unit_price, $total_price]);
            $stmtUpdateQty->execute([$quantity, $product_id]);
        }

        // تأكيد المعاملة
        $conn->commit();

        // ✅ نجاح
        header("Location: purchase_list.php?success=1&invoice=" . urlencode($invoice_number));

        exit;
    } catch (Exception $e) {
        $conn->rollBack();
        die("فشل الحفظ: " . $e->getMessage());
    }
} else {
    die("طريقة الطلب غير صحيحة.");
}

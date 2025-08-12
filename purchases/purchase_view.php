<?php
include '../config/db.php';
include '../includes/header.php';

// تحقق من وجود رقم الفاتورة
if (!isset($_GET['id'])) {
    die("رقم الفاتورة غير موجود.");
}

$purchase_id = $_GET['id'];

// جلب بيانات الفاتورة
$stmt = $conn->prepare("
    SELECT p.*, s.name AS supplier_name, u.username, m.method_name
    FROM purchases p
    LEFT JOIN suppliers s ON p.supplier_id = s.supplier_id
    LEFT JOIN users u ON p.user_id = u.user_id
    LEFT JOIN payment_methods m ON p.payment_method_id = m.payment_method_id
    WHERE p.purchase_id = ?
");
$stmt->execute([$purchase_id]);
$invoice = $stmt->fetch();

if (!$invoice) {
    die("الفاتورة غير موجودة.");
}

// جلب تفاصيل المنتجات
$stmt = $conn->prepare("
    SELECT pd.*, pr.name AS product_name
    FROM purchase_details pd
    JOIN products pr ON pd.product_id = pr.product_id
    WHERE pd.purchase_id = ?
");
$stmt->execute([$purchase_id]);
$details = $stmt->fetchAll();
?>

<div class="container mt-4">
    <style>
@media print {
    .btn, .no-print {
        display: none !important;
    }

    body {
        direction: rtl;
        font-family: 'Tahoma', sans-serif;
    }

    table {
        width: 100%;
        border-collapse: collapse;
    }

    table th, table td {
        border: 1px solid #333;
        padding: 8px;
    }
}
</style>

    <h2>تفاصيل فاتورة الشراء رقم: <?= $invoice['purchase_id'] ?></h2>
    <hr>

    <div class="row mb-3">
        <div class="col-md-4"><strong>المورد:</strong> <?= $invoice['supplier_name'] ?></div>
        <div class="col-md-4"><strong>تاريخ الشراء:</strong> <?= $invoice['purchase_date'] ?></div>
        <div class="col-md-4"><strong>المستخدم:</strong> <?= $invoice['username'] ?></div>
    </div>
    <div class="row mb-3">
        <div class="col-md-4"><strong>طريقة الدفع:</strong> <?= $invoice['method_name'] ?></div>
        <div class="col-md-8"><strong>ملاحظات:</strong> <?= $invoice['notes'] ?></div>
    </div>

    <h5 class="mt-4">المنتجات</h5>
    <table class="table table-bordered text-center align-middle" style="direction: rtl;">
        <thead class="table-light">
            <tr>
                <th>المنتج</th>
                <th>الكمية</th>
                <th>سعر الشراء</th>
                <th>الإجمالي</th>
            </tr>
        </thead>
        <tbody>
            <?php foreach($details as $item): ?>
                <tr>
                    <td><?= $item['product_name'] ?></td>
                    <td><?= $item['quantity'] ?></td>
                    <td><?= number_format($item['unit_price'], 2) ?></td>
                    <td><?= number_format($item['total_price'], 2) ?></td>
                </tr>
            <?php endforeach; ?>
        </tbody>
        <tfoot>
            <tr>
                <th colspan="3" class="text-end">الإجمالي الكلي:</th>
                <th><?= number_format($invoice['total_amount'], 2) ?></th>
            </tr>
        </tfoot>
    </table>

    <a href="purchase_list.php" class="btn btn-secondary">عودة لقائمة الفواتير</a>
    <button onclick="window.print()" class="btn btn-outline-primary me-2">🖨️ طباعة</button>

</div>

<?php include '../includes/footer.php'; ?>

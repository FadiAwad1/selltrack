<?php
session_start();
if (!isset($_SESSION['user_id'])) {
    header("Location: ../login.php");
    exit();
}
include '../includes/header.php';
include '../config/db.php';

// جلب المنتجات
$stmt = $conn->query("
    SELECT name, quantity, purchase_price, price
    FROM products
    WHERE is_active = 1
    ORDER BY name
");
$products = $stmt->fetchAll(PDO::FETCH_ASSOC);

// إجماليات
$total_qty = 0;
$total_value = 0;
?>


<div class="container mt-4">
    <h3 class="mb-4">تقرير المخزون الحالي</h3>

    <!-- زر طباعة -->
    <?php if ($products): ?>
    <div class="text-end mb-3">
        <button onclick="window.print()" class="btn btn-dark">
            <i class="fas fa-print"></i> طباعة
        </button>
    </div>
    <?php endif; ?>

    <div class="table-responsive">
        <table class="table table-bordered text-center">
            <thead class="table-dark">
                <tr>
                    <th>اسم المنتج</th>
                    <th>الكمية</th>
                    <th>سعر الشراء</th>
                    <th>سعر البيع</th>
                    <th>قيمة المخزون</th>
                </tr>
            </thead>
            <tbody>
                <?php if ($products): ?>
                    <?php foreach ($products as $p): 
                        $line_value = $p['quantity'] * $p['purchase_price'];
                        $total_qty += $p['quantity'];
                        $total_value += $line_value;
                    ?>
                        <tr>
                            <td><?= htmlspecialchars($p['name']) ?></td>
                            <td><?= $p['quantity'] ?></td>
                            <td><?= number_format($p['purchase_price'], 2) ?></td>
                            <td><?= number_format($p['price'], 2) ?></td>
                            <td><?= number_format($line_value, 2) ?></td>
                        </tr>
                    <?php endforeach; ?>
                    <tr class="fw-bold bg-light">
                        <td>الإجمالي</td>
                        <td><?= $total_qty ?></td>
                        <td colspan="2">-</td>
                        <td><?= number_format($total_value, 2) ?></td>
                    </tr>
                <?php else: ?>
                    <tr>
                        <td colspan="5">لا توجد منتجات مسجلة حاليًا.</td>
                    </tr>
                <?php endif; ?>
            </tbody>
        </table>
    </div>
</div>

<!-- تنسيق للطباعة -->
<style>
@media print {
    .btn, form, .navbar, .sidebar, .back-btn {
        display: none !important;
    }
    table {
        direction: rtl;
    }
    th {
        background-color: #eee !important;
        -webkit-print-color-adjust: exact;
    }
}
</style>

<?php
session_start();
if (!isset($_SESSION['user_id'])) {
    header("Location: ../login.php");
    exit();
}
include '../includes/header.php';
include '../config/db.php';

$from_date = $_GET['from'] ?? date('Y-m-01');
$to_date = $_GET['to'] ?? date('Y-m-d');
$keyword = $_GET['keyword'] ?? '';

// جلب النتائج
$stmt = $conn->prepare("
    SELECT s.sale_date, s.invoice_number, c.name AS customer_name, p.name AS product_name,
           sd.quantity, sd.unit_price, sd.total_price
    FROM sales_details sd
    JOIN sales s ON sd.sale_id = s.sale_id
    JOIN products p ON sd.product_id = p.product_id
    LEFT JOIN customers c ON s.customer_id = c.customer_id
    WHERE DATE(s.sale_date) BETWEEN :from AND :to
    AND (p.name LIKE :keyword OR p.barcode LIKE :keyword)
    ORDER BY s.sale_date DESC
");
$stmt->execute([
    'from' => $from_date,
    'to' => $to_date,
    'keyword' => '%' . $keyword . '%'
]);
$rows = $stmt->fetchAll(PDO::FETCH_ASSOC);
?>


<div class="container mt-4">
    <h3 class="mb-4">تقرير مبيعات منتج</h3>

    <!-- نموذج البحث -->
    <form class="row g-3 mb-4" method="get">
        <div class="col-md-3">
            <label class="form-label">اسم المنتج أو الباركود:</label>
            <input type="text" name="keyword" class="form-control" value="<?= htmlspecialchars($keyword) ?>" required>
        </div>
        <div class="col-md-3">
            <label class="form-label">من تاريخ:</label>
            <input type="date" name="from" class="form-control" value="<?= htmlspecialchars($from_date) ?>">
        </div>
        <div class="col-md-3">
            <label class="form-label">إلى تاريخ:</label>
            <input type="date" name="to" class="form-control" value="<?= htmlspecialchars($to_date) ?>">
        </div>
        <div class="col-md-3 d-flex align-items-end">
            <button type="submit" class="btn btn-primary w-100"><i class="fas fa-search"></i> بحث</button>
        </div>
    </form>

    <!-- زر طباعة -->
    <div class="text-end mb-3">
        <button onclick="window.print()" class="btn btn-dark">
            <i class="fas fa-print"></i> طباعة
        </button>
    </div>

    <!-- جدول النتائج -->
    <div class="table-responsive">
        <table class="table table-bordered text-center">
            <thead class="table-dark">
                <tr>
                    <th>التاريخ</th>
                    <th>رقم الفاتورة</th>
                    <th>العميل</th>
                    <th>المنتج</th>
                    <th>الكمية</th>
                    <th>سعر الوحدة</th>
                    <th>الإجمالي</th>
                </tr>
            </thead>
            <tbody>
                <?php if ($rows): ?>
                    <?php foreach ($rows as $r): ?>
                        <tr>
                            <td><?= date('Y-m-d', strtotime($r['sale_date'])) ?></td>
                            <td><?= htmlspecialchars($r['invoice_number']) ?></td>
                            <td><?= htmlspecialchars($r['customer_name']) ?></td>
                            <td><?= htmlspecialchars($r['product_name']) ?></td>
                            <td><?= $r['quantity'] ?></td>
                            <td><?= number_format($r['unit_price'], 2) ?></td>
                            <td><?= number_format($r['total_price'], 2) ?></td>
                        </tr>
                    <?php endforeach; ?>
                <?php else: ?>
                    <tr>
                        <td colspan="7">لا توجد نتائج مطابقة</td>
                    </tr>
                <?php endif; ?>
            </tbody>
        </table>
    </div>
</div>

<!-- CSS للطباعة -->
<style>
@media print {
    form, .btn, .navbar, .sidebar, .back-btn {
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

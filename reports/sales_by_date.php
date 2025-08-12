<?php
session_start();
if (!isset($_SESSION['user_id'])) {
    header("Location: ../login.php");
    exit();
}

include '../includes/header.php';
include '../config/db.php';

// التواريخ الافتراضية
$from_date = $_GET['from'] ?? date('Y-m-01');
$to_date   = $_GET['to'] ?? date('Y-m-d');

// استعلام المبيعات
$stmt = $conn->prepare("
    SELECT s.sale_date, s.invoice_number, c.name AS customer_name, s.total_amount, s.paid_amount, s.discount
    FROM sales s
    LEFT JOIN customers c ON s.customer_id = c.customer_id
    WHERE DATE(s.sale_date) BETWEEN :from_date AND :to_date
    ORDER BY s.sale_date DESC
");
$stmt->execute(['from_date' => $from_date, 'to_date' => $to_date]);
$sales = $stmt->fetchAll(PDO::FETCH_ASSOC);
?>
<?php
$total_amount_sum = 0;
$paid_amount_sum = 0;

foreach ($sales as $row) {
    $total_amount_sum += $row['total_amount'];
    $paid_amount_sum += $row['paid_amount'];
}
?>

<div class="container mt-4">
    <h3 class="mb-4">تقرير المبيعات حسب التاريخ</h3>
    <!-- زر الطباعة -->
         <div class="mb-3 text-end">
            <button onclick="window.print()" class="btn btn-dark">
                <i class="fas fa-print"></i> طباعة التقرير
            </button>
        </div>

    <!-- فلتر التواريخ -->
    <form class="row g-3 mb-4" method="get">
        <div class="col-md-3">
            <label for="from" class="form-label">من تاريخ:</label>
            <input type="date" name="from" id="from" class="form-control" value="<?= htmlspecialchars($from_date) ?>">
        </div>
        <div class="col-md-3">
            <label for="to" class="form-label">إلى تاريخ:</label>
            <input type="date" name="to" id="to" class="form-control" value="<?= htmlspecialchars($to_date) ?>">
        </div>
        <div class="col-md-3 d-flex align-items-end">
            <button type="submit" class="btn btn-primary w-100">عرض</button>
        </div>
        
    </form>

    <!-- جدول النتائج -->
    <div class="table-responsive">
        <table class="table table-bordered table-striped text-center">
            <thead class="table-dark">
                <tr>
                    <th>التاريخ</th>
                    <th>رقم الفاتورة</th>
                    <th>العميل</th>
                    <th>الإجمالي</th>
                    <th>المدفوع</th>
                    <th>الخصم</th>
                </tr>
            </thead>
            <tbody>
                <?php if ($sales): ?>
                    <?php foreach ($sales as $row): ?>
                        <tr>
                            <td><?= date('Y-m-d', strtotime($row['sale_date'])) ?></td>
                            <td><?= htmlspecialchars($row['invoice_number']) ?></td>
                            <td><?= htmlspecialchars($row['customer_name'] ?? 'بدون اسم') ?></td>
                            <td><?= number_format($row['total_amount'], 2) ?></td>
                            <td><?= number_format($row['paid_amount'], 2) ?></td>
                            <td><?= number_format($row['discount'], 2) ?></td>
                        </tr>
                    <?php endforeach; ?>
                    <tr class="fw-bold bg-light">
    <td colspan="3">الإجمالي</td>
    <td><?= number_format($total_amount_sum, 2) ?></td>
    <td><?= number_format($paid_amount_sum, 2) ?></td>
    <td>-</td>
</tr>

                <?php else: ?>
                    <tr>
                        <td colspan="6">لا توجد مبيعات في هذه الفترة</td>
                    </tr>
                <?php endif; ?>
            </tbody>
        </table>
    </div>
</div>

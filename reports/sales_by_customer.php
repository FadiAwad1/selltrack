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
$to_date = $_GET['to'] ?? date('Y-m-d');
$customer_id = $_GET['customer_id'] ?? '';

// جلب قائمة العملاء
$customers = $conn->query("SELECT customer_id, name FROM customers ORDER BY name")->fetchAll(PDO::FETCH_ASSOC);

// جلب بيانات الفواتير لهذا العميل
$rows = [];
if ($customer_id) {
    $stmt = $conn->prepare("
        SELECT s.sale_date, s.invoice_number, s.total_amount, s.paid_amount, s.discount, s.note
        FROM sales s
        WHERE s.customer_id = :cid AND DATE(s.sale_date) BETWEEN :from AND :to
        ORDER BY s.sale_date DESC
    ");
    $stmt->execute([
        'cid' => $customer_id,
        'from' => $from_date,
        'to' => $to_date
    ]);
    $rows = $stmt->fetchAll(PDO::FETCH_ASSOC);
}
?>


<div class="container mt-4">
    <h3 class="mb-4">تقرير مبيعات عميل</h3>

    <!-- نموذج الفلترة -->
    <form class="row g-3 mb-4" method="get">
        <div class="col-md-4">
            <label class="form-label">اختر العميل:</label>
            <select name="customer_id" class="form-select" required>
                <option value="">-- اختر عميل --</option>
                <?php foreach ($customers as $c): ?>
                    <option value="<?= $c['customer_id'] ?>" <?= ($customer_id == $c['customer_id']) ? 'selected' : '' ?>>
                        <?= htmlspecialchars($c['name']) ?>
                    </option>
                <?php endforeach; ?>
            </select>
        </div>
        <div class="col-md-3">
            <label class="form-label">من تاريخ:</label>
            <input type="date" name="from" class="form-control" value="<?= htmlspecialchars($from_date) ?>">
        </div>
        <div class="col-md-3">
            <label class="form-label">إلى تاريخ:</label>
            <input type="date" name="to" class="form-control" value="<?= htmlspecialchars($to_date) ?>">
        </div>
        <div class="col-md-2 d-flex align-items-end">
            <button type="submit" class="btn btn-primary w-100"><i class="fas fa-search"></i> عرض</button>
        </div>
    </form>

    <!-- زر طباعة -->
    <?php if ($rows): ?>
    <div class="text-end mb-3">
        <button onclick="window.print()" class="btn btn-dark">
            <i class="fas fa-print"></i> طباعة
        </button>
    </div>
    <?php endif; ?>

    <!-- جدول النتائج -->
    <div class="table-responsive">
        <table class="table table-bordered text-center">
            <thead class="table-dark">
                <tr>
                    <th>التاريخ</th>
                    <th>رقم الفاتورة</th>
                    <th>الإجمالي</th>
                    <th>المدفوع</th>
                    <th>الخصم</th>
                    <th>ملاحظات</th>
                </tr>
            </thead>
            <tbody>
                <?php if ($rows): ?>
                    <?php
                    $sum_total = $sum_paid = $sum_discount = 0;
                    foreach ($rows as $r):
                        $sum_total += $r['total_amount'];
                        $sum_paid += $r['paid_amount'];
                        $sum_discount += $r['discount'];
                    ?>
                        <tr>
                            <td><?= date('Y-m-d', strtotime($r['sale_date'])) ?></td>
                            <td><?= htmlspecialchars($r['invoice_number']) ?></td>
                            <td><?= number_format($r['total_amount'], 2) ?></td>
                            <td><?= number_format($r['paid_amount'], 2) ?></td>
                            <td><?= number_format($r['discount'], 2) ?></td>
                            <td><?= htmlspecialchars($r['note']) ?></td>
                        </tr>
                    <?php endforeach; ?>
                    <tr class="fw-bold bg-light">
                        <td colspan="2">الإجمالي</td>
                        <td><?= number_format($sum_total, 2) ?></td>
                        <td><?= number_format($sum_paid, 2) ?></td>
                        <td><?= number_format($sum_discount, 2) ?></td>
                        <td>-</td>
                    </tr>
                <?php else: ?>
                    <tr>
                        <td colspan="6">لا توجد فواتير لهذا العميل في الفترة المحددة.</td>
                    </tr>
                <?php endif; ?>
            </tbody>
        </table>
    </div>
</div>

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

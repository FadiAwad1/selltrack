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
$supplier_id = $_GET['supplier_id'] ?? '';

// جلب قائمة الموردين
$suppliers = $conn->query("SELECT supplier_id, name FROM suppliers ORDER BY name")->fetchAll(PDO::FETCH_ASSOC);

// جلب بيانات الفواتير لهذا المورد
$rows = [];
if ($supplier_id) {
    $stmt = $conn->prepare("
        SELECT p.purchase_id, p.purchase_date, p.total_amount, pm.method_name, p.notes
        FROM purchases p
        LEFT JOIN payment_methods pm ON p.payment_method_id = pm.payment_method_id
        WHERE p.supplier_id = :sid AND DATE(p.purchase_date) BETWEEN :from AND :to
        ORDER BY p.purchase_date DESC
    ");
    $stmt->execute([
        'sid' => $supplier_id,
        'from' => $from_date,
        'to' => $to_date
    ]);
    $rows = $stmt->fetchAll(PDO::FETCH_ASSOC);
}
?>

<div class="container mt-4">
    <h3 class="mb-4">تقرير المشتريات حسب المورد</h3>

    <!-- نموذج الفلترة -->
    <form class="row g-3 mb-4" method="get">
        <div class="col-md-4">
            <label class="form-label">اختر المورد:</label>
            <select name="supplier_id" class="form-select" required>
                <option value="">-- اختر مورد --</option>
                <?php foreach ($suppliers as $s): ?>
                    <option value="<?= $s['supplier_id'] ?>" <?= ($supplier_id == $s['supplier_id']) ? 'selected' : '' ?>>
                        <?= htmlspecialchars($s['name']) ?>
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

    <!-- زر الطباعة -->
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
                    <th>طريقة الدفع</th>
                    <th>ملاحظات</th>
                </tr>
            </thead>
            <tbody>
                <?php
                $total_sum = 0;
                if ($rows):
                    foreach ($rows as $r):
                        $total_sum += $r['total_amount'];
                ?>
                    <tr>
                        <td><?= date('Y-m-d', strtotime($r['purchase_date'])) ?></td>
                        <td><?= $r['purchase_id'] ?></td>
                        <td><?= number_format($r['total_amount'], 2) ?></td>
                        <td><?= htmlspecialchars($r['method_name'] ?? '-') ?></td>
                        <td><?= htmlspecialchars($r['notes'] ?? '-') ?></td>
                    </tr>
                <?php endforeach; ?>
                    <tr class="fw-bold bg-light">
                        <td colspan="2">الإجمالي</td>
                        <td><?= number_format($total_sum, 2) ?></td>
                        <td colspan="2">-</td>
                    </tr>
                <?php else: ?>
                    <tr>
                        <td colspan="5">لا توجد مشتريات لهذا المورد في الفترة المحددة.</td>
                    </tr>
                <?php endif; ?>
            </tbody>
        </table>
    </div>
</div>

<!-- طباعة مرتبة -->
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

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

// استعلام المصروفات
$stmt = $conn->prepare("
    SELECT e.expense_type, e.amount, e.expense_date, e.description, u.username
    FROM expenses e
    LEFT JOIN users u ON e.user_id = u.user_id
    WHERE DATE(e.expense_date) BETWEEN :from AND :to
    ORDER BY e.expense_date DESC
");
$stmt->execute(['from' => $from_date, 'to' => $to_date]);
$expenses = $stmt->fetchAll(PDO::FETCH_ASSOC);

?>
<div class="container mt-4">
    <h3 class="mb-4">تقرير المصروفات</h3>

    <!-- نموذج الفلترة -->
    <form class="row g-3 mb-4" method="get">
        <div class="col-md-4">
            <label class="form-label">من تاريخ:</label>
            <input type="date" name="from" class="form-control" value="<?= htmlspecialchars($from_date) ?>">
        </div>
        <div class="col-md-4">
            <label class="form-label">إلى تاريخ:</label>
            <input type="date" name="to" class="form-control" value="<?= htmlspecialchars($to_date) ?>">
        </div>
        <div class="col-md-4 d-flex align-items-end">
            <button type="submit" class="btn btn-primary w-100"><i class="fas fa-search"></i> عرض</button>
        </div>
    </form>

    <!-- زر طباعة -->
    <?php if ($expenses): ?>
    <div class="text-end mb-3">
        <button onclick="window.print()" class="btn btn-dark">
            <i class="fas fa-print"></i> طباعة
        </button>
    </div>
    <?php endif; ?>

    <!-- جدول المصروفات -->
    <div class="table-responsive">
        <table class="table table-bordered text-center">
            <thead class="table-dark">
                <tr>
                    <th>نوع المصروف</th>
                    <th>المبلغ</th>
                    <th>التاريخ</th>
                    <th>المستخدم</th>
                    <th>الوصف</th>
                </tr>
            </thead>
            <tbody>
                <?php
                $total_amount = 0;
                if ($expenses):
                    foreach ($expenses as $e):
                        $total_amount += $e['amount'];
                ?>
                    <tr>
                        <td><?= htmlspecialchars($e['expense_type']) ?></td>
                        <td><?= number_format($e['amount'], 2) ?></td>
                        <td><?= date('Y-m-d', strtotime($e['expense_date'])) ?></td>
                        <td><?= htmlspecialchars($e['username'] ?? '-') ?></td>
                        <td><?= htmlspecialchars($e['description'] ?? '-') ?></td>
                    </tr>
                <?php endforeach; ?>
                    <tr class="fw-bold bg-light">
                        <td>الإجمالي</td>
                        <td><?= number_format($total_amount, 2) ?></td>
                        <td colspan="3">-</td>
                    </tr>
                <?php else: ?>
                    <tr>
                        <td colspan="5">لا توجد مصروفات في هذه الفترة.</td>
                    </tr>
                <?php endif; ?>
            </tbody>
        </table>
    </div>
</div>

<!-- تنسيق للطباعة -->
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

<?php
include '../config/db.php';
session_start();

// جلب كل المصروفات مع نوعها
$sql = "SELECT e.*, u.username FROM expenses e 
        LEFT JOIN users u ON e.user_id = u.user_id 
        ORDER BY e.expense_date DESC";
$stmt = $conn->query($sql);
$expenses = $stmt->fetchAll(PDO::FETCH_ASSOC);
?>

<?php include '../includes/header.php'; ?>

<div class="container mt-4">
    <div class="d-flex justify-content-between align-items-center mb-4">
        <h3><i class="fas fa-money-bill-wave"></i> قائمة المصروفات</h3>
        <div>
            <a href="expense_add.php" class="btn btn-primary">
                <i class="fas fa-plus"></i> إضافة مصروف
            </a>
            <a href="expense_types_add.php" class="btn btn-secondary">
                <i class="fas fa-tags"></i> نوع مصروف جديد
            </a>
        </div>
    </div>

    <table class="table table-bordered table-hover text-center">
        <thead class="thead-dark">
            <tr>
                <th>#</th>
                <th>نوع المصروف</th>
                <th>المبلغ</th>
                <th>الوصف</th>
                <th>التاريخ</th>
                <th>المستخدم</th>
            </tr>
        </thead>
        <tbody>
            <?php foreach ($expenses as $index => $expense): ?>
                <tr>
                    <td><?= $index + 1 ?></td>
                    <td><?= htmlspecialchars($expense['expense_type']) ?></td>
                    <td><?= number_format($expense['amount'], 2) ?></td>
                    <td><?= htmlspecialchars($expense['description']) ?></td>
                    <td><?= $expense['expense_date'] ?></td>
                    <td><?= htmlspecialchars($expense['username']) ?></td>
                </tr>
            <?php endforeach; ?>
            <?php if (count($expenses) === 0): ?>
                <tr><td colspan="6">لا توجد مصروفات حالياً.</td></tr>
            <?php endif; ?>
        </tbody>
    </table>
</div>

<?php include '../includes/footer.php'; ?>

<?php
include '../config/db.php';
include '../includes/header.php';

// جلب المرتجعات من قاعدة البيانات
$returns = $conn->query("
    SELECT r.return_id, r.return_date, r.total_amount, r.reason, u.username, s.name AS customer_name
    FROM returns r
    LEFT JOIN sales p ON r.sale_id = p.sale_id
    LEFT JOIN customers s ON p.customer_id = s.customer_id
    LEFT JOIN users u ON r.user_id = u.user_id
    ORDER BY r.return_date DESC
")->fetchAll();
?>

<div class="container mt-4">
    <h2>قائمة مرتجعات المبيعات</h2>

    <?php if (isset($_GET['success'])): ?>
        <div class="alert alert-success">تم حفظ المرتجع بنجاح.</div>
    <?php endif; ?>

    <a href="sales_return_add.php" class="btn btn-primary mb-3">+ إضافة مرتجع جديد</a>

    <table class="table table-bordered table-striped text-center align-middle">
        <thead class="table-light">
            <tr>
                <th>رقم المرتجع</th>
                <th>التاريخ</th>
                <th>العميل</th>
                <th>الإجمالي</th>
                <th>المستخدم</th>
                <th>السبب</th>
                <th>الإجراءات</th>
            </tr>
        </thead>
        <tbody>
            <?php foreach ($returns as $row): ?>
                <tr>
                    <td><?= $row['return_id'] ?></td>
                    <td><?= $row['return_date'] ?></td>
                    <td><?= $row['customer_name'] ?? '-' ?></td>
                    <td><?= number_format($row['total_amount'], 2) ?></td>
                    <td><?= $row['username'] ?></td>
                    <td><?= $row['reason'] ?></td>
                    <td>
                        <a href="sale_return_view.php?id=<?= $row['return_id'] ?>" class="btn btn-info btn-sm">عرض</a>
                        <!-- <a href="sale_return_delete.php?id=..." class="btn btn-danger btn-sm">حذف</a> -->
                    </td>
                </tr>
            <?php endforeach; ?>
        </tbody>
    </table>
</div>

<?php include '../includes/footer.php'; ?>

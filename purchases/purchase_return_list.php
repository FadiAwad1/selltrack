<?php
include '../config/db.php';
include '../includes/header.php';

// جلب المرتجعات من قاعدة البيانات
$returns = $conn->query("
    SELECT r.return_id, r.return_date, r.total_amount, r.reason, u.username, s.name AS supplier_name
    FROM purchase_returns r
    LEFT JOIN purchases p ON r.purchase_id = p.purchase_id
    LEFT JOIN suppliers s ON p.supplier_id = s.supplier_id
    LEFT JOIN users u ON r.user_id = u.user_id
    ORDER BY r.return_date DESC
")->fetchAll();
?>

<div class="container mt-4">
    <h2>قائمة مرتجعات الشراء</h2>

    <?php if (isset($_GET['success'])): ?>
        <div class="alert alert-success">تم حفظ المرتجع بنجاح.</div>
    <?php endif; ?>

    <a href="purchase_return_add.php" class="btn btn-primary mb-3">+ إضافة مرتجع جديد</a>

    <table class="table table-bordered table-striped text-center align-middle">
        <thead class="table-light">
            <tr>
                <th>رقم المرتجع</th>
                <th>التاريخ</th>
                <th>المورد</th>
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
                    <td><?= $row['supplier_name'] ?? '-' ?></td>
                    <td><?= number_format($row['total_amount'], 2) ?></td>
                    <td><?= $row['username'] ?></td>
                    <td><?= $row['reason'] ?></td>
                    <td>
                        <a href="purchase_return_view.php?id=<?= $row['return_id'] ?>" class="btn btn-info btn-sm">عرض</a>
                        <!-- <a href="purchase_return_delete.php?id=..." class="btn btn-danger btn-sm">حذف</a> -->
                    </td>
                </tr>
            <?php endforeach; ?>
        </tbody>
    </table>
</div>
<?php if (isset($_GET['success'])): ?>
    <div class="alert alert-success">
        تم حفظ الفاتورة بنجاح
        <?php if (isset($_GET['invoice'])): ?>
            - رقم الفاتورة: <strong><?= htmlspecialchars($_GET['invoice']) ?></strong>
        <?php endif; ?>
    </div>
<?php endif; ?>


<?php include '../includes/footer.php'; ?>

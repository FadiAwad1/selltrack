<?php
include '../config/db.php';
include '../includes/header.php';

// قراءة الفلاتر
$search = $_GET['search'] ?? '';
$supplier_filter = $_GET['supplier_id'] ?? '';
$date_filter = $_GET['purchase_date'] ?? '';

// تجهيز الاستعلام الأساسي
$sql = "
    SELECT p.purchase_id, p.purchase_date, s.name AS supplier_name, p.total_amount
    FROM purchases p
    LEFT JOIN suppliers s ON p.supplier_id = s.supplier_id
    WHERE 1
";

// تطبيق الفلاتر إذا وجدت
$params = [];
if (!empty($search)) {
    $sql .= " AND (p.purchase_id LIKE :search OR s.name LIKE :search)";
    $params[':search'] = "%$search%";
}
if (!empty($supplier_filter)) {
    $sql .= " AND p.supplier_id = :supplier_id";
    $params[':supplier_id'] = $supplier_filter;
}
if (!empty($date_filter)) {
    $sql .= " AND DATE(p.purchase_date) = :purchase_date";
    $params[':purchase_date'] = $date_filter;
}

$sql .= " ORDER BY p.purchase_date DESC";

$stmt = $conn->prepare($sql);
$stmt->execute($params);
$purchases = $stmt->fetchAll();

// جلب أسماء الموردين للفلاتر
$suppliers = $conn->query("SELECT supplier_id, name FROM suppliers")->fetchAll();
?>

<div class="container mt-4">
    <div class="d-flex justify-content-between align-items-center mb-3">
        <h2>فواتير المشتريات</h2>
        <a href="purchase_add.php" class="btn btn-success">+ إضافة فاتورة</a>
    </div>

    <form method="get" class="row g-2 mb-4">
        <div class="col-md-3">
            <input type="text" name="search" class="form-control" placeholder="بحث برقم الفاتورة أو اسم المورد" value="<?= htmlspecialchars($search) ?>">
        </div>
        <div class="col-md-3">
            <select name="supplier_id" class="form-select">
                <option value="">جميع الموردين</option>
                <?php foreach($suppliers as $supplier): ?>
                    <option value="<?= $supplier['supplier_id'] ?>" <?= $supplier['supplier_id'] == $supplier_filter ? 'selected' : '' ?>>
                        <?= $supplier['name'] ?>
                    </option>
                <?php endforeach; ?>
            </select>
        </div>
        <div class="col-md-3">
            <input type="date" name="purchase_date" class="form-control" value="<?= htmlspecialchars($date_filter) ?>">
        </div>
        <div class="col-md-3">
            <button class="btn btn-primary w-100">تصفية</button>
        </div>
    </form>

    <table class="table table-bordered table-hover">
        <thead>
            <tr>
                <th>رقم الفاتورة</th>
                <th>التاريخ</th>
                <th>المورد</th>
                <th>الإجمالي</th>
                <th>إجراءات</th>
            </tr>
        </thead>
        <tbody>
            <?php if (count($purchases) == 0): ?>
                <tr><td colspan="5" class="text-center">لا توجد فواتير</td></tr>
            <?php else: ?>
                <?php foreach($purchases as $purchase): ?>
                <tr>
                    <td><?= $purchase['purchase_id'] ?></td>
                    <td><?= $purchase['purchase_date'] ?></td>
                    <td><?= $purchase['supplier_name'] ?></td>
                    <td><?= number_format($purchase['total_amount'], 2) ?></td>
                    <td>
                        <a href="purchase_view.php?id=<?= $purchase['purchase_id'] ?>" class="btn btn-info btn-sm">عرض</a>
                        <a href="purchase_edit.php?id=<?= $purchase['purchase_id'] ?>" class="btn btn-warning btn-sm">تعديل</a>
                        <a href="purchase_delete.php?id=<?= $purchase['purchase_id'] ?>" class="btn btn-danger btn-sm" onclick="return confirm('هل أنت متأكد من الحذف؟')">حذف</a>
                    </td>
                </tr>
                <?php endforeach; ?>
            <?php endif; ?>
        </tbody>
    </table>
</div>

<?php include '../includes/footer.php'; ?>

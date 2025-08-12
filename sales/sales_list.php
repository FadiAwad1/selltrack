<?php
include '../config/db.php';
include '../includes/header.php';

// قراءة الفلاتر
$search = $_GET['search'] ?? '';
$customer_filter = $_GET['customer_id'] ?? '';
$date_filter = $_GET['sale_date'] ?? '';

// تجهيز الاستعلام الأساسي
$sql = "
    SELECT p.sale_id, p.sale_date, s.name AS customer_name, p.total_amount
    FROM sales p
    LEFT JOIN customers s ON p.customer_id = s.customer_id
    WHERE 1
";

// تطبيق الفلاتر إذا وجدت
$params = [];
if (!empty($search)) {
    $sql .= " AND (p.sale_id LIKE :search OR s.name LIKE :search)";
    $params[':search'] = "%$search%";
}
if (!empty($customer_filter)) {
    $sql .= " AND p.customer_id = :customer_id";
    $params[':customer_id'] = $customer_filter;
}
if (!empty($date_filter)) {
    $sql .= " AND DATE(p.sale_date) = :sale_date";
    $params[':sale_date'] = $date_filter;
}

$sql .= " ORDER BY p.sale_date DESC";

$stmt = $conn->prepare($sql);
$stmt->execute($params);
$sales = $stmt->fetchAll();

// جلب أسماء العميلين للفلاتر
$customers = $conn->query("SELECT customer_id, name FROM customers")->fetchAll();
?>

<div class="container mt-4">
    <div class="d-flex justify-content-between align-items-center mb-3">
        <h2>فواتير المبيعات</h2>
        <a href="sales_add.php" class="btn btn-success">+ إضافة فاتورة</a>
    </div>

    <form method="get" class="row g-2 mb-4">
        <div class="col-md-3">
            <input type="text" name="search" class="form-control" placeholder="بحث برقم الفاتورة أو اسم العميل" value="<?= htmlspecialchars($search) ?>">
        </div>
        <div class="col-md-3">
            <select name="customer_id" class="form-select">
                <option value="">جميع العميلين</option>
                <?php foreach($customers as $customer): ?>
                    <option value="<?= $customer['customer_id'] ?>" <?= $customer['customer_id'] == $customer_filter ? 'selected' : '' ?>>
                        <?= $customer['name'] ?>
                    </option>
                <?php endforeach; ?>
            </select>
        </div>
        <div class="col-md-3">
            <input type="date" name="sale_date" class="form-control" value="<?= htmlspecialchars($date_filter) ?>">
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
                <th>العميل</th>
                <th>الإجمالي</th>
                <th>إجراءات</th>
            </tr>
        </thead>
        <tbody>
            <?php if (count($sales) == 0): ?>
                <tr><td colspan="5" class="text-center">لا توجد فواتير</td></tr>
            <?php else: ?>
                <?php foreach($sales as $sale): ?>
                <tr>
                    <td><?= $sale['sale_id'] ?></td>
                  <td><?= date('Y-m-d', strtotime($sale['sale_date'])) ?></td>
                    <td><?= $sale['customer_name'] ?></td>
                    <td><?= number_format($sale['total_amount'], 2) ?></td>
                    <td>
                        <a href="sales_view.php?id=<?= $sale['sale_id'] ?>" class="btn btn-info btn-sm">عرض</a>
                        <a href="sales_edit.php?id=<?= $sale['sale_id'] ?>" class="btn btn-warning btn-sm">تعديل</a>
                        <a href="sales_delete.php?id=<?= $sale['sale_id'] ?>" class="btn btn-danger btn-sm" onclick="return confirm('هل أنت متأكد من الحذف؟')">حذف</a>
                    </td>
                </tr>
                <?php endforeach; ?>
            <?php endif; ?>
        </tbody>
    </table>
</div>

<?php include '../includes/footer.php'; ?>

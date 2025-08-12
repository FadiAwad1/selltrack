<?php
include '../config/db.php';
include '../includes/header.php';

$return_id = $_GET['id'] ?? null;
if (!$return_id) die("رقم المرتجع غير موجود");

// جلب بيانات المرتجع
$stmt = $conn->prepare("
    SELECT r.*, s.name AS customer_name
    FROM returns r
    LEFT JOIN sales sa ON r.sale_id = sa.sale_id
    LEFT JOIN customers s ON sa.customer_id = s.customer_id
    WHERE r.return_id = ?
");
$stmt->execute([$return_id]);
$return = $stmt->fetch();

if (!$return) die("المرتجع غير موجود");

// جلب تفاصيل المرتجع
$stmt = $conn->prepare("
    SELECT d.*, p.name
    FROM sale_return_details d
    JOIN products p ON d.product_id = p.product_id
    WHERE d.return_id = ?
");
$stmt->execute([$return_id]);
$details = $stmt->fetchAll();
?>

<div class="container mt-4">
    <h3>تفاصيل مرتجع المبيعات رقم <?= $return['return_id'] ?></h3>

    <div class="mb-3">
        <strong>العميل:</strong> <?= $return['customer_name'] ?? 'غير محدد' ?><br>
        <strong>تاريخ المرتجع:</strong> <?= date('Y-m-d', strtotime($return['return_date'])) ?><br>
        <strong>إجمالي المرتجع:</strong> <?= number_format($return['total_amount'], 2) ?><br>
        <strong>السبب:</strong> <?= $return['reason'] ?>
    </div>

    <h5>المنتجات المرتجعة</h5>
    <table class="table table-bordered text-center align-middle">
        <thead class="table-light">
            <tr>
                <th>المنتج</th>
                <th>الكمية المرتجعة</th>
                <th>سعر الوحدة</th>
                <th>الإجمالي</th>
            </tr>
        </thead>
        <tbody>
            <?php foreach ($details as $item): ?>
                <tr>
                    <td><?= $item['name'] ?></td>
                    <td><?= $item['quantity'] ?></td>
                    <td><?= number_format($item['unit_price'], 2) ?></td>
                    <td><?= number_format($item['total_price'], 2) ?></td>
                </tr>
            <?php endforeach; ?>
        </tbody>
    </table>

    <a href="sales_return_list.php" class="btn btn-secondary mt-3">العودة للقائمة</a>
</div>

<?php include '../includes/footer.php'; ?>

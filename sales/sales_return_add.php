<?php
include '../config/db.php';
include '../includes/header.php';

// جلب فواتير الشراء
$sales = $conn->query("
    SELECT p.sale_id, p.sale_date, s.name AS customer_name
    FROM sales p
    LEFT JOIN customers s ON p.customer_id = s.customer_id
    ORDER BY p.sale_date DESC
")->fetchAll();
?>

<div class="container mt-4">
    <h2>إضافة مرتجع بيع</h2>

    <form method="post" action="sales_return_save.php">
        <div class="row mb-3">
            <div class="col-md-6">
                <label>اختر فاتورة البيع</label>
                <select name="sale_id" id="sale_id" class="form-select" required>
                    <option value="">-- اختر الفاتورة --</option>
                    <?php foreach ($sales as $sale): ?>
                        <option value="<?= $sale['sale_id'] ?>">
                            <?= "فاتورة #{$sale['sale_id']} - {$sale['customer_name']} - {$sale['sale_date']}" ?>
                        </option>
                    <?php endforeach; ?>
                </select>
            </div>

            <div class="col-md-6">
                <label>تاريخ المرتجع</label>
                <input type="date" name="return_date" class="form-control" value="<?= date('Y-m-d') ?>" required>
            </div>
        </div>

        <div id="productList">
            <!-- يتم تحميل المنتجات من الفاتورة المختارة هنا عبر AJAX -->
        </div>

        <div class="mb-3">
            <label>سبب المرتجع</label>
            <textarea name="reason" class="form-control" placeholder="مثلاً: منتج تالف، أو خطأ في الطلب..."></textarea>
        </div>

        <button type="submit" class="btn btn-success w-100">حفظ المرتجع</button>
    </form>
</div>

<script src="sales_return.js"></script>
<?php include '../includes/footer.php'; ?>

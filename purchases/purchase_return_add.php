<?php
include '../config/db.php';
include '../includes/header.php';

// جلب فواتير الشراء
$purchases = $conn->query("
    SELECT p.purchase_id, p.purchase_date, s.name AS supplier_name
    FROM purchases p
    LEFT JOIN suppliers s ON p.supplier_id = s.supplier_id
    ORDER BY p.purchase_date DESC
")->fetchAll();
?>

<div class="container mt-4">
    <h2>إضافة مرتجع شراء</h2>

    <form method="post" action="purchase_return_save.php">
        <div class="row mb-3">
            <div class="col-md-6">
                <label>اختر فاتورة الشراء</label>
                <select name="purchase_id" id="purchase_id" class="form-select" required>
                    <option value="">-- اختر الفاتورة --</option>
                    <?php foreach ($purchases as $purchase): ?>
                        <option value="<?= $purchase['purchase_id'] ?>">
                            <?= "فاتورة #{$purchase['purchase_id']} - {$purchase['supplier_name']} - {$purchase['purchase_date']}" ?>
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

<script src="purchase_return.js"></script>
<?php include '../includes/footer.php'; ?>

<?php
include '../config/db.php';
include '../includes/header.php';


// جلب الموردين
$suppliers = $conn->query("SELECT supplier_id, name FROM suppliers")->fetchAll();

// جلب طرق الدفع
$payments = $conn->query("SELECT payment_method_id, method_name FROM payment_methods")->fetchAll();
?>
<div class="container mt-4">
    <h2>إضافة فاتورة شراء</h2>

    <form id="purchaseForm" method="post" action="purchase_save.php">
        <div class="row mb-3">
            <div class="col-md-4">
                <label>المورد</label>
                <select name="supplier_id" class="form-select" required>
                    <option value="">-- اختر المورد --</option>
                    <?php foreach($suppliers as $s): ?>
                        <option value="<?= $s['supplier_id'] ?>"><?= $s['name'] ?></option>
                    <?php endforeach; ?>
                </select>
            </div>

            <div class="col-md-4">
                <label>طريقة الدفع</label>
                <select name="payment_method_id" class="form-select" required>
                    <option value="">-- اختر طريقة الدفع --</option>
                    <?php foreach($payments as $p): ?>
                        <option value="<?= $p['payment_method_id'] ?>"><?= $p['method_name'] ?></option>
                    <?php endforeach; ?>
                </select>
            </div>

            <div class="col-md-4">
                <label>تاريخ الشراء</label>
                <input type="date" name="purchase_date" class="form-control" value="<?= date('Y-m-d') ?>" required>
            </div>
        </div>

        <hr>

        <h5>المنتجات</h5>

        <div class="input-group mb-3">
            <input type="text" id="productInput" class="form-control" placeholder="أدخل SKU أو اسم المنتج">
            <button type="button" id="addProductBtn" class="btn btn-primary">إضافة المنتج</button>
        </div>

        <table class="table table-bordered" id="productsTable">
            <thead>
                <tr>
                    <th>المنتج</th>
                    <th>الكمية</th>
                    <th>سعر الشراء</th>
                    <th>الإجمالي</th>
                    <th>إزالة</th>
                </tr>
            </thead>
            <tbody></tbody>
            <tfoot>
                <tr>
                    <th colspan="3" class="text-end">الإجمالي الكلي:</th>
                    <th id="grandTotal">0.00</th>
                    <th></th>
                </tr>
            </tfoot>
        </table>

        <div class="mb-3">
            <label>ملاحظات</label>
            <textarea name="notes" class="form-control"></textarea>
        </div>

        <input type="hidden" name="product_data" id="product_data">
        <button type="submit" class="btn btn-success w-100">حفظ الفاتورة</button>
    </form>
</div>
<?php
$products = $conn->query("SELECT product_id, name, barcode, purchase_price FROM products WHERE is_active = 1")->fetchAll();
?>

<script>
    const allProducts = <?= json_encode($products) ?>;
</script>

<script src="purchase_form.js"></script>
<?php include '../includes/footer.php'; ?>

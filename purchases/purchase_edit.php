<?php
include '../config/db.php';
include '../includes/header.php';

$purchase_id = $_GET['id'] ?? null;
if (!$purchase_id) die("رقم الفاتورة غير موجود");

// بيانات الفاتورة
$stmt = $conn->prepare("SELECT * FROM purchases WHERE purchase_id = ?");
$stmt->execute([$purchase_id]);
$invoice = $stmt->fetch();
if (!$invoice) die("الفاتورة غير موجودة");

// التفاصيل
$stmt = $conn->prepare("
    SELECT pd.*, p.name, p.barcode
    FROM purchase_details pd
    JOIN products p ON pd.product_id = p.product_id
    WHERE pd.purchase_id = ?
");
$stmt->execute([$purchase_id]);
$details = $stmt->fetchAll(PDO::FETCH_ASSOC);

// الموردين وطرق الدفع
$suppliers = $conn->query("SELECT supplier_id, name FROM suppliers")->fetchAll();
$payments = $conn->query("SELECT payment_method_id, method_name FROM payment_methods")->fetchAll();
$products = $conn->query("SELECT product_id, name, barcode, purchase_price FROM products WHERE is_active = 1")->fetchAll();
?>

<script>
    const allProducts = <?= json_encode($products, JSON_UNESCAPED_UNICODE) ?>;
    const existingProducts = <?= json_encode($details, JSON_UNESCAPED_UNICODE) ?>;
</script>

<div class="container mt-4">
    <h2>تعديل فاتورة الشراء رقم <?= $purchase_id ?></h2>

    <form id="purchaseForm" method="post" action="purchase_update.php">
        <input type="hidden" name="purchase_id" value="<?= $purchase_id ?>">

        <div class="row mb-3">
            <div class="col-md-4">
                <label>المورد</label>
                <select name="supplier_id" class="form-select" required>
                    <?php foreach($suppliers as $s): ?>
                        <option value="<?= $s['supplier_id'] ?>" <?= $s['supplier_id'] == $invoice['supplier_id'] ? 'selected' : '' ?>>
                            <?= $s['name'] ?>
                        </option>
                    <?php endforeach; ?>
                </select>
            </div>

            <div class="col-md-4">
                <label>طريقة الدفع</label>
                <select name="payment_method_id" class="form-select" required>
                    <?php foreach($payments as $p): ?>
                        <option value="<?= $p['payment_method_id'] ?>" <?= $p['payment_method_id'] == $invoice['payment_method_id'] ? 'selected' : '' ?>>
                            <?= $p['method_name'] ?>
                        </option>
                    <?php endforeach; ?>
                </select>
            </div>

            <div class="col-md-4">
                <label>تاريخ الشراء</label>
                <input type="date" name="purchase_date" class="form-control" value="<?= substr($invoice['purchase_date'], 0, 10) ?>" required>
            </div>
        </div>

        <hr>

        <h5>المنتجات</h5>
        <div class="input-group mb-3">
            <input type="text" id="productInput" class="form-control" placeholder="أدخل SKU أو اسم المنتج">
            <button type="button" id="addProductBtn" class="btn btn-primary">إضافة المنتج</button>
        </div>

        <div class="table-responsive">
            <table class="table table-bordered text-center align-middle" style="direction: rtl;" id="productsTable">
                <thead class="table-light">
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
        </div>

        <div class="mb-3">
            <label>ملاحظات</label>
            <textarea name="notes" class="form-control"><?= $invoice['notes'] ?></textarea>
        </div>

        <input type="hidden" name="product_data" id="product_data">
        <button type="submit" class="btn btn-warning w-100">تحديث الفاتورة</button>
    </form>
</div>

<script src="purchase_form.js"></script>

<script>
    products = existingProducts.map(item => ({
        product_id: item.product_id,
        name: item.name,
        quantity: parseInt(item.quantity),
        unit_price: parseFloat(item.unit_price),
        total_price: parseFloat(item.total_price)
    }));
    renderTable();
</script>

<?php include '../includes/footer.php'; ?>

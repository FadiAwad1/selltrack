<?php
include '../config/db.php';
include '../includes/header.php';

$sale_id = $_GET['id'] ?? null;
if (!$sale_id) die("رقم الفاتورة غير موجود");

// بيانات الفاتورة
$stmt = $conn->prepare("SELECT * FROM sales WHERE sale_id = ?");
$stmt->execute([$sale_id]);
$invoice = $stmt->fetch();
if (!$invoice) die("الفاتورة غير موجودة");

// التفاصيل
$stmt = $conn->prepare("
    SELECT pd.*, p.name, p.barcode
    FROM sales_details pd
    JOIN products p ON pd.product_id = p.product_id
    WHERE pd.sale_id = ?
");
$stmt->execute([$sale_id]);
$details = $stmt->fetchAll(PDO::FETCH_ASSOC);

// العميلين وطرق الدفع
$customers = $conn->query("SELECT customer_id, name FROM customers")->fetchAll();
$payments = $conn->query("SELECT payment_method_id, method_name FROM payment_methods")->fetchAll();
$products = $conn->query("SELECT product_id, name, barcode, price AS sale_price FROM products WHERE is_active = 1")->fetchAll();
?>

<script>
    const allProducts = <?= json_encode($products, JSON_UNESCAPED_UNICODE) ?>;
    const existingProducts = <?= json_encode($details, JSON_UNESCAPED_UNICODE) ?>;
</script>

<div class="container mt-4">
    <h2>تعديل فاتورة البيع رقم <?= $sale_id ?></h2>

    <form id="saleForm" method="post" action="sale_update.php">
        <input type="hidden" name="sale_id" value="<?= $sale_id ?>">

        <div class="row mb-3">
            <div class="col-md-4">
                <label>العميل</label>
                <select name="customer_id" class="form-select" required>
                    <?php foreach($customers as $s): ?>
                        <option value="<?= $s['customer_id'] ?>" <?= $s['customer_id'] == $invoice['customer_id'] ? 'selected' : '' ?>>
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
                <label>تاريخ البيع</label>
                <input type="date" name="sale_date" class="form-control" value="<?= substr($invoice['sale_date'], 0, 10) ?>" required>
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
                        <th>سعر البيع</th>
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
            <textarea name="note" class="form-control"><?= $invoice['note'] ?></textarea>
        </div>

        <input type="hidden" name="product_data" id="product_data">
        <button type="submit" class="btn btn-warning w-100">تحديث الفاتورة</button>
    </form>
</div>

<script src="sale_form.js"></script>

<script>
  const allProducts = <?= json_encode($products, JSON_UNESCAPED_UNICODE) ?>;
  const existingProducts = <?= json_encode($details, JSON_UNESCAPED_UNICODE) ?>;
</script>

<script src="sale_form.js"></script>

<script>
    document.addEventListener("DOMContentLoaded", function () {
        products = existingProducts.map(item => ({
            product_id: item.product_id,
            name: item.name,
            quantity: parseInt(item.quantity),
            unit_price: parseFloat(item.unit_price),
            total_price: parseFloat(item.total_price)
        }));
        renderTable();
    });
</script>


<?php include '../includes/footer.php'; ?>

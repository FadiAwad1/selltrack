<?php session_start(); ?>


<?php
include '../config/db.php';
include '../includes/header.php';

// جلب العملاء
$customers = $conn->query("SELECT customer_id, name FROM customers")->fetchAll();

// جلب طرق الدفع
$payments = $conn->query("SELECT payment_method_id, method_name FROM payment_methods")->fetchAll();
?>
<div class="container mt-4">
    <h2>إضافة فاتورة بيع</h2>

    <form id="saleForm" method="post" action="sales_save.php">
        <div class="row mb-3">
            <div class="col-md-4">
                <label>العميل</label>
                <div class="input-group">
                    <select name="customer_id" id="customerSelect" class="form-select" required>
                        <option value="">-- اختر العميل --</option>
                        <?php foreach($customers as $s): ?>
                            <option value="<?= $s['customer_id'] ?>"><?= $s['name'] ?></option>
                        <?php endforeach; ?>
                    </select>
                    <button type="button" class="btn btn-outline-secondary" data-bs-toggle="modal" data-bs-target="#addCustomerModal">
                        +
                    </button>
                </div>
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
                <label>تاريخ البيع</label>
                <input type="date" name="sale_date" class="form-control" value="<?= date('Y-m-d') ?>" required>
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

        <div class="mb-3">
            <label>ملاحظات</label>
            <textarea name="notes" class="form-control"></textarea>
        </div>

        <input type="hidden" name="product_data" id="product_data">
        <button type="submit" class="btn btn-success w-100">حفظ الفاتورة</button>
    </form>
</div>

<!-- Modal: إضافة عميل جديد -->
<div class="modal fade" id="addCustomerModal" tabindex="-1" aria-labelledby="addCustomerModalLabel" aria-hidden="true">
  <div class="modal-dialog modal-dialog-centered">
    <div class="modal-content">
      <form id="customerForm">
        <div class="modal-header">
          <h5 class="modal-title" id="addCustomerModalLabel">إضافة عميل جديد</h5>
          <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="إغلاق"></button>
        </div>
        <div class="modal-body">
          <div class="mb-3">
            <label class="form-label">الاسم</label>
            <input type="text" name="name" class="form-control" required>
          </div>
          <div class="mb-3">
            <label class="form-label">الهاتف</label>
            <input type="text" name="phone" class="form-control">
          </div>
          <div class="mb-3">
            <label class="form-label">البريد الإلكتروني</label>
            <input type="email" name="email" class="form-control">
          </div>
          <div class="mb-3">
            <label class="form-label">العنوان</label>
            <textarea name="address" class="form-control"></textarea>
          </div>
        </div>
        <div class="modal-footer">
          <button type="submit" class="btn btn-primary">حفظ العميل</button>
        </div>
      </form>
    </div>
  </div>
</div>

<?php
$products = $conn->query("SELECT product_id, name, barcode, price AS sale_price FROM products WHERE is_active = 1")->fetchAll();
?>

<script>
    const allProducts = <?= json_encode($products) ?>;

    document.getElementById('customerForm').addEventListener('submit', function(e) {
        e.preventDefault();
        const formData = new FormData(this);

        fetch('customer_ajax_add.php', {
            method: 'POST',
            body: formData
        })
        .then(res => res.json())
        .then(response => {
            if (response.status === 'success') {
                const newOption = document.createElement('option');
                newOption.value = response.id;
                newOption.textContent = response.name;
                document.getElementById('customerSelect').appendChild(newOption);
                document.getElementById('customerSelect').value = response.id;

                const modal = bootstrap.Modal.getInstance(document.getElementById('addCustomerModal'));
                modal.hide();
                this.reset();
            } else {
                alert('حدث خطأ: ' + (response.message ?? 'غير معروف'));
            }
        })
        .catch(() => alert('فشل الاتصال بالخادم'));
    });
</script>


<script src="sales_form.js"></script>
<?php include '../includes/footer.php'; ?>

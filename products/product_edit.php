<?php
require_once '../includes/auth.php';
require_once '../includes/header.php';
require_once '../config/db.php';

$product_id = $_GET['id'] ?? null;
if (!$product_id) die("رقم المنتج غير موجود");

// جلب بيانات المنتج
$stmt = $conn->prepare("SELECT * FROM products WHERE product_id = ?");
$stmt->execute([$product_id]);
$product = $stmt->fetch();
if (!$product) die("المنتج غير موجود");

// جلب البيانات المرتبطة
$categories = $conn->query("SELECT * FROM categories WHERE is_active = 1")->fetchAll();
$brands     = $conn->query("SELECT * FROM brands WHERE is_active = 1")->fetchAll();
$units      = $conn->query("SELECT * FROM units")->fetchAll();
$taxes      = $conn->query("SELECT * FROM taxes")->fetchAll();
?>

<div class="container mt-5">
  <h4 class="mb-4">تعديل منتج</h4>

  <form action="product_update.php" method="POST" enctype="multipart/form-data">
    <input type="hidden" name="product_id" value="<?= $product['product_id'] ?>">

    <div class="row mb-3">
      <div class="col-md-6">
        <label class="form-label">اسم المنتج</label>
        <input type="text" name="name" class="form-control" value="<?= htmlspecialchars($product['name']) ?>" required>
      </div>
      <div class="col-md-6">
        <label class="form-label">الباركود</label>
        <input type="text" name="barcode" class="form-control" value="<?= $product['barcode'] ?>">
      </div>
    </div>

    <div class="mb-3">
      <label class="form-label">الوصف</label>
      <textarea name="description" class="form-control"><?= htmlspecialchars($product['description']) ?></textarea>
    </div>

    <div class="row mb-3">
      <div class="col-md-4">
        <label class="form-label">سعر البيع</label>
        <input type="number" name="price" class="form-control" step="0.01" value="<?= $product['price'] ?>">
      </div>
      <div class="col-md-4">
        <label class="form-label">السعر الشرائي</label>
        <input type="number" name="purchase_price" class="form-control" step="0.01" value="<?= $product['purchase_price'] ?>">
      </div>
      <div class="col-md-4">
        <label class="form-label">الكمية</label>
        <input type="number" name="quantity" class="form-control" value="<?= $product['quantity'] ?>">
      </div>
    </div>

    <div class="row mb-3">
      <div class="col-md-4">
        <label class="form-label">الرقم التسلسلي</label>
        <input type="text" name="serial_number" class="form-control" value="<?= $product['serial_number'] ?>">
      </div>

      <div class="col-md-4">
        <label class="form-label">التصنيف</label>
        <select name="category_id" class="form-select">
          <option value="">-- اختر --</option>
          <?php foreach($categories as $cat): ?>
            <option value="<?= $cat['category_id'] ?>" <?= $product['category_id'] == $cat['category_id'] ? 'selected' : '' ?>>
              <?= htmlspecialchars($cat['name']) ?>
            </option>
          <?php endforeach; ?>
        </select>
      </div>

      <div class="col-md-4">
        <label class="form-label">الماركة</label>
        <select name="brand_id" class="form-select">
          <option value="">-- اختر --</option>
          <?php foreach($brands as $brand): ?>
            <option value="<?= $brand['brand_id'] ?>" <?= $product['brand_id'] == $brand['brand_id'] ? 'selected' : '' ?>>
              <?= htmlspecialchars($brand['name']) ?>
            </option>
          <?php endforeach; ?>
        </select>
      </div>
    </div>

    <div class="row mb-3">
      <div class="col-md-4">
        <label class="form-label">الوحدة</label>
        <select name="unit_id" class="form-select">
          <option value="">-- اختر --</option>
          <?php foreach($units as $unit): ?>
            <option value="<?= $unit['unit_id'] ?>" <?= $product['unit_id'] == $unit['unit_id'] ? 'selected' : '' ?>>
              <?= htmlspecialchars($unit['unit_name']) ?>
            </option>
          <?php endforeach; ?>
        </select>
      </div>

      <div class="col-md-4">
        <label class="form-label">الضريبة</label>
        <select name="tax_id" class="form-select">
          <option value="">-- لا يوجد --</option>
          <?php foreach($taxes as $tax): ?>
            <option value="<?= $tax['tax_id'] ?>" <?= $product['tax_id'] == $tax['tax_id'] ? 'selected' : '' ?>>
              <?= htmlspecialchars($tax['tax_name']) ?> (<?= $tax['tax_rate'] ?>%)
            </option>
          <?php endforeach; ?>
        </select>
      </div>

      <div class="col-md-4">
        <label class="form-label">الحالة</label>
        <select name="is_active" class="form-select">
          <option value="1" <?= $product['is_active'] ? 'selected' : '' ?>>مفعل</option>
          <option value="0" <?= !$product['is_active'] ? 'selected' : '' ?>>غير مفعل</option>
        </select>
      </div>
    </div>

    <div class="mb-3">
      <label class="form-label">تغيير صورة المنتج (اختياري)</label>
      <input type="file" name="image" class="form-control">
      <?php if ($product['image']): ?>
        <small class="text-muted d-block mt-1">الصورة الحالية:</small>
        <img src="../<?= $product['image'] ?>" alt="صورة المنتج" width="100">
      <?php endif; ?>
    </div>

    <div class="text-end">
      <button type="submit" class="btn btn-selltrack-primary">
        <i class="fa fa-save"></i> حفظ التعديلات
      </button>
    </div>
  </form>
</div>

<?php require_once '../includes/footer.php'; ?>

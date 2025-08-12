<?php
require_once '../includes/auth.php';
require_once '../includes/header.php';
require_once '../config/db.php';

// جلب البيانات المرتبطة
$categories = $conn->query("SELECT * FROM categories WHERE is_active = 1")->fetchAll();
$brands     = $conn->query("SELECT * FROM brands WHERE is_active = 1")->fetchAll();
$units      = $conn->query("SELECT * FROM units")->fetchAll();
$taxes      = $conn->query("SELECT * FROM taxes")->fetchAll();
?>

<div class="container mt-5">
  <h4 class="mb-4">إضافة منتج جديد</h4>

  <form action="product_save.php" method="POST" enctype="multipart/form-data">
    <div class="row mb-3">
      <div class="col-md-6">
        <label class="form-label">اسم المنتج</label>
        <input type="text" name="name" class="form-control" required>
      </div>

      <div class="col-md-6">
        <label class="form-label">الباركود</label>
        <input type="text" name="barcode" class="form-control">
      </div>
    </div>

    <div class="mb-3">
      <label class="form-label">الوصف</label>
      <textarea name="description" class="form-control" rows="2"></textarea>
    </div>

    <div class="row mb-3">
      <div class="col-md-4">
        <label class="form-label">سعر البيع</label>
        <input type="number" name="price" class="form-control" step="0.01" required>
      </div>

      <div class="col-md-4">
        <label class="form-label">السعر الشرائي</label>
        <input type="number" name="purchase_price" class="form-control" step="0.01">
      </div>

      <div class="col-md-4">
        <label class="form-label">الكمية</label>
        <input type="number" name="quantity" class="form-control" value="0">
      </div>
    </div>

    <div class="row mb-3">
      <div class="col-md-4">
        <label class="form-label">الرقم التسلسلي</label>
        <input type="text" name="serial_number" class="form-control">
      </div>

      <div class="col-md-4">
        <label class="form-label">التصنيف</label>
        <select name="category_id" class="form-select">
          <option value="">-- اختر --</option>
          <?php foreach($categories as $cat): ?>
            <option value="<?= $cat['category_id'] ?>"><?= htmlspecialchars($cat['name']) ?></option>
          <?php endforeach; ?>
        </select>
      </div>

      <div class="col-md-4">
        <label class="form-label">الماركة</label>
        <select name="brand_id" class="form-select">
          <option value="">-- اختر --</option>
          <?php foreach($brands as $brand): ?>
            <option value="<?= $brand['brand_id'] ?>"><?= htmlspecialchars($brand['name']) ?></option>
          <?php endforeach; ?>
        </select>
      </div>
    </div>

    <div class="row mb-3">
      <div class="col-md-4">
        <label class="form-label">وحدة القياس</label>
        <select name="unit_id" class="form-select">
          <option value="">-- اختر --</option>
          <?php foreach($units as $unit): ?>
            <option value="<?= $unit['unit_id'] ?>"><?= htmlspecialchars($unit['unit_name']) ?></option>
          <?php endforeach; ?>
        </select>
      </div>

      <div class="col-md-4">
        <label class="form-label">الضريبة</label>
        <select name="tax_id" class="form-select">
          <option value="">-- لا يوجد --</option>
          <?php foreach($taxes as $tax): ?>
            <option value="<?= $tax['tax_id'] ?>"><?= htmlspecialchars($tax['tax_name']) ?> (<?= $tax['tax_rate'] ?>%)</option>
          <?php endforeach; ?>
        </select>
      </div>

      <div class="col-md-4">
        <label class="form-label">صورة المنتج</label>
        <input type="file" name="image" class="form-control">
      </div>
    </div>

    <div class="mb-3">
      <label class="form-label">الحالة</label>
      <select name="is_active" class="form-select">
        <option value="1" selected>مفعل</option>
        <option value="0">غير مفعل</option>
      </select>
    </div>

    <div class="text-end">
      <button type="submit" class="btn btn-selltrack-primary">
        <i class="fa fa-save"></i> حفظ المنتج
      </button>
    </div>
  </form>
</div>

<?php require_once '../includes/footer.php'; ?>

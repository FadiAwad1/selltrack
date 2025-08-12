<?php
require_once '../includes/auth.php';
require_once '../includes/header.php';
?>

<div class="container mt-5">
  <h4 class="mb-4">إضافة طريقة دفع</h4>

  <form action="payment_save.php" method="POST">
    <div class="mb-3">
      <label class="form-label">اسم الطريقة</label>
      <input type="text" name="method_name" class="form-control" required>
    </div>

    <div class="mb-3">
      <label class="form-label">الحالة</label>
      <select name="is_active" class="form-select">
        <option value="1" selected>مفعلة</option>
        <option value="0">معطلة</option>
      </select>
    </div>

    <div class="text-end">
      <button type="submit" class="btn btn-selltrack-primary"><i class="fa fa-save"></i> حفظ</button>
    </div>
  </form>
</div>

<?php require_once '../includes/footer.php'; ?>

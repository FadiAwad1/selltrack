<?php
require_once '../includes/auth.php';
require_once '../includes/header.php';
?>

<div class="container mt-5">
  <h4 class="mb-4">إضافة ضريبة</h4>

  <form action="tax_save.php" method="POST">
    <div class="mb-3">
      <label class="form-label">اسم الضريبة</label>
      <input type="text" name="tax_name" class="form-control" required>
    </div>

    <div class="mb-3">
      <label class="form-label">النسبة (%)</label>
      <input type="number" step="0.01" name="tax_rate" class="form-control" required>
    </div>

    <div class="mb-3">
      <label class="form-label">الوصف</label>
      <textarea name="description" class="form-control"></textarea>
    </div>

    <div class="text-end">
      <button type="submit" class="btn btn-selltrack-primary"><i class="fa fa-save"></i> حفظ</button>
    </div>
  </form>
</div>

<?php require_once '../includes/footer.php'; ?>

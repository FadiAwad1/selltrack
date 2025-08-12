<?php
require_once '../includes/auth.php';
require_once '../includes/header.php';
?>

<div class="container mt-5">
  <h4 class="mb-4">إضافة وحدة قياس</h4>

  <form action="unit_save.php" method="POST">
    <div class="mb-3">
      <label class="form-label">اسم الوحدة</label>
      <input type="text" name="unit_name" class="form-control" required>
    </div>

    <div class="mb-3">
      <label class="form-label">الوصف (اختياري)</label>
      <textarea name="description" class="form-control" rows="2"></textarea>
    </div>

    <div class="text-end">
      <button type="submit" class="btn btn-selltrack-primary">
        <i class="fa fa-save"></i> حفظ
      </button>
    </div>
  </form>
</div>

<?php require_once '../includes/footer.php'; ?>

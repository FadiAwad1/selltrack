<?php
require_once '../includes/auth.php';
require_once '../includes/header.php';
?>

<div class="container mt-5">
  <h4 class="mb-4">إضافة مورد جديد</h4>

  <form action="supplier_save.php" method="POST">
    <div class="mb-3">
      <label class="form-label">اسم المورد</label>
      <input type="text" name="name" class="form-control" required>
    </div>

    <div class="row mb-3">
      <div class="col-md-6">
        <label class="form-label">رقم الهاتف</label>
        <input type="text" name="phone" class="form-control">
      </div>
      <div class="col-md-6">
        <label class="form-label">البريد الإلكتروني</label>
        <input type="email" name="email" class="form-control">
      </div>
    </div>

    <div class="mb-3">
      <label class="form-label">العنوان</label>
      <textarea name="address" class="form-control" rows="2"></textarea>
    </div>

    <div class="text-end">
      <button type="submit" class="btn btn-selltrack-primary"><i class="fa fa-save"></i> حفظ</button>
    </div>
  </form>
</div>

<?php require_once '../includes/footer.php'; ?>

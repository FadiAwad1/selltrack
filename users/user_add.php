<?php
require_once '../includes/auth.php';
require_once '../includes/header.php';
?>

<div class="container mt-5">
  <h4 class="mb-4">إضافة مستخدم جديد</h4>

  <form action="user_save.php" method="POST">
    <div class="row mb-3">
      <div class="col-md-6">
        <label class="form-label">اسم المستخدم</label>
        <input type="text" name="username" class="form-control" required>
      </div>

      <div class="col-md-6">
        <label class="form-label">كلمة المرور</label>
        <input type="password" name="password" class="form-control" required>
      </div>
    </div>

    <div class="row mb-3">
      <div class="col-md-6">
        <label class="form-label">الدور</label>
        <select name="role" class="form-select" required>
          <option value="">-- اختر الدور --</option>
          <option value="مدير">مدير</option>
          <option value="موظف">موظف</option>
        </select>
      </div>

      <div class="col-md-6">
        <label class="form-label">الحالة</label>
        <select name="is_active" class="form-select">
          <option value="1" selected>مفعل</option>
          <option value="0">غير مفعل</option>
        </select>
      </div>
    </div>

    <div class="row mb-3">
      <div class="col-md-6">
        <label class="form-label">البريد الإلكتروني</label>
        <input type="email" name="email" class="form-control">
      </div>

      <div class="col-md-6">
        <label class="form-label">رقم الهاتف</label>
        <input type="text" name="phone" class="form-control">
      </div>
    </div>

    <div class="text-end">
      <button type="submit" class="btn btn-selltrack-primary">
        <i class="fa fa-save"></i> حفظ المستخدم
      </button>
    </div>
  </form>
</div>

<?php require_once '../includes/footer.php'; ?>

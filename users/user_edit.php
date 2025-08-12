<?php
require_once '../includes/auth.php';
require_once '../includes/header.php';
require_once '../config/db.php';

$user_id = $_GET['id'] ?? null;
if (!$user_id) {
  die("رقم المستخدم غير موجود.");
}

// جلب بيانات المستخدم
$stmt = $conn->prepare("SELECT * FROM users WHERE user_id = ?");
$stmt->execute([$user_id]);
$user = $stmt->fetch();

if (!$user) {
  die("المستخدم غير موجود.");
}
?>

<div class="container mt-5">
  <h4 class="mb-4">تعديل بيانات المستخدم</h4>

  <form action="user_update.php" method="POST">
    <input type="hidden" name="user_id" value="<?= $user['user_id'] ?>">

    <div class="row mb-3">
      <div class="col-md-6">
        <label class="form-label">اسم المستخدم</label>
        <input type="text" name="username" class="form-control" value="<?= htmlspecialchars($user['username']) ?>" required>
      </div>

      <div class="col-md-6">
        <label class="form-label">كلمة المرور (اتركها فارغة إن لم ترغب بالتغيير)</label>
        <input type="password" name="password" class="form-control">
      </div>
    </div>

    <div class="row mb-3">
      <div class="col-md-6">
        <label class="form-label">الدور</label>
        <select name="role" class="form-select" required>
          <option value="مدير" <?= $user['role'] == 'مدير' ? 'selected' : '' ?>>مدير</option>
          <option value="موظف" <?= $user['role'] == 'موظف' ? 'selected' : '' ?>>موظف</option>
        </select>
      </div>

      <div class="col-md-6">
        <label class="form-label">الحالة</label>
        <select name="is_active" class="form-select">
          <option value="1" <?= $user['is_active'] ? 'selected' : '' ?>>مفعل</option>
          <option value="0" <?= !$user['is_active'] ? 'selected' : '' ?>>غير مفعل</option>
        </select>
      </div>
    </div>

    <div class="row mb-3">
      <div class="col-md-6">
        <label class="form-label">البريد الإلكتروني</label>
        <input type="email" name="email" class="form-control" value="<?= htmlspecialchars($user['email']) ?>">
      </div>

      <div class="col-md-6">
        <label class="form-label">رقم الهاتف</label>
        <input type="text" name="phone" class="form-control" value="<?= htmlspecialchars($user['phone']) ?>">
      </div>
    </div>

    <div class="text-end">
      <button type="submit" class="btn btn-selltrack-primary">
        <i class="fa fa-save"></i> حفظ التعديلات
      </button>
    </div>
  </form>
</div>

<?php require_once '../includes/footer.php'; ?>

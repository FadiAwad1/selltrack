<?php
require_once '../includes/auth.php';
require_once '../includes/header.php';
require_once '../config/db.php';

$id = $_GET['id'] ?? null;
$stmt = $conn->prepare("SELECT * FROM payment_methods WHERE payment_method_id = ?");
$stmt->execute([$id]);
$row = $stmt->fetch();
?>

<div class="container mt-5">
  <h4 class="mb-4">تعديل طريقة الدفع</h4>

  <form action="payment_update.php" method="POST">
    <input type="hidden" name="id" value="<?= $id ?>">

    <div class="mb-3">
      <label class="form-label">اسم الطريقة</label>
      <input type="text" name="method_name" class="form-control" value="<?= htmlspecialchars($row['method_name']) ?>" required>
    </div>

    <div class="mb-3">
      <label class="form-label">الحالة</label>
      <select name="is_active" class="form-select">
        <option value="1" <?= $row['is_active'] ? 'selected' : '' ?>>مفعلة</option>
        <option value="0" <?= !$row['is_active'] ? 'selected' : '' ?>>معطلة</option>
      </select>
    </div>

    <div class="text-end">
      <button type="submit" class="btn btn-selltrack-primary"><i class="fa fa-save"></i> حفظ التعديلات</button>
    </div>
  </form>
</div>

<?php require_once '../includes/footer.php'; ?>

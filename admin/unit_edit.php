<?php
require_once '../includes/auth.php';
require_once '../includes/header.php';
require_once '../config/db.php';

$unit_id = $_GET['id'] ?? null;
if (!$unit_id) {
  die("رقم الوحدة غير موجود.");
}

// جلب بيانات الوحدة
$stmt = $conn->prepare("SELECT * FROM units WHERE unit_id = ?");
$stmt->execute([$unit_id]);
$unit = $stmt->fetch();

if (!$unit) {
  die("الوحدة غير موجودة.");
}
?>

<div class="container mt-5">
  <h4 class="mb-4">تعديل وحدة قياس</h4>

  <form action="unit_update.php" method="POST">
    <input type="hidden" name="unit_id" value="<?= $unit['unit_id'] ?>">

    <div class="mb-3">
      <label class="form-label">اسم الوحدة</label>
      <input type="text" name="unit_name" class="form-control" value="<?= htmlspecialchars($unit['unit_name']) ?>" required>
    </div>

    <div class="mb-3">
      <label class="form-label">الوصف</label>
      <textarea name="description" class="form-control"><?= htmlspecialchars($unit['description']) ?></textarea>
    </div>

    <div class="text-end">
      <button type="submit" class="btn btn-selltrack-primary">
        <i class="fa fa-save"></i> حفظ التعديلات
      </button>
    </div>
  </form>
</div>

<?php require_once '../includes/footer.php'; ?>

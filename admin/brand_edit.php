<?php
require_once '../includes/auth.php';
require_once '../includes/header.php';
require_once '../config/db.php';

$id = $_GET['id'] ?? null;
if (!$id) die("رقم الماركة غير موجود.");

$stmt = $conn->prepare("SELECT * FROM brands WHERE brand_id = ?");
$stmt->execute([$id]);
$brand = $stmt->fetch();

if (!$brand) die("الماركة غير موجودة.");
?>

<div class="container mt-5">
  <h4 class="mb-4">تعديل ماركة</h4>

  <form action="brand_update.php" method="POST">
    <input type="hidden" name="brand_id" value="<?= $brand['brand_id'] ?>">

    <div class="mb-3">
      <label class="form-label">الاسم</label>
      <input type="text" name="name" class="form-control" value="<?= htmlspecialchars($brand['name']) ?>" required>
    </div>

    <div class="mb-3">
      <label class="form-label">الوصف</label>
      <textarea name="description" class="form-control"><?= htmlspecialchars($brand['description']) ?></textarea>
    </div>

    <div class="mb-3">
      <label class="form-label">الحالة</label>
      <select name="is_active" class="form-select">
        <option value="1" <?= $brand['is_active'] ? 'selected' : '' ?>>مفعل</option>
        <option value="0" <?= !$brand['is_active'] ? 'selected' : '' ?>>غير مفعل</option>
      </select>
    </div>

    <div class="text-end">
      <button type="submit" class="btn btn-selltrack-primary"><i class="fa fa-save"></i> حفظ</button>
    </div>
  </form>
</div>

<?php require_once '../includes/footer.php'; ?>

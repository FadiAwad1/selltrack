<?php
require_once '../includes/auth.php';
require_once '../includes/header.php';
require_once '../config/db.php';

$id = $_GET['id'] ?? null;
if (!$id) die("رقم الصنف غير موجود.");

$stmt = $conn->prepare("SELECT * FROM categories WHERE category_id = ?");
$stmt->execute([$id]);
$cat = $stmt->fetch();

if (!$cat) die("❌ الصنف غير موجود.");
?>

<div class="container mt-5">
  <h4 class="mb-4">تعديل صنف</h4>

  <form action="category_update.php" method="POST">
    <input type="hidden" name="category_id" value="<?= $cat['category_id'] ?>">

    <div class="mb-3">
      <label class="form-label">الاسم</label>
      <input type="text" name="name" class="form-control" value="<?= htmlspecialchars($cat['name']) ?>" required>
    </div>

    <div class="mb-3">
      <label class="form-label">الوصف</label>
      <textarea name="description" class="form-control"><?= htmlspecialchars($cat['description']) ?></textarea>
    </div>

    <div class="mb-3">
      <label class="form-label">الحالة</label>
      <select name="is_active" class="form-select">
        <option value="1" <?= $cat['is_active'] ? 'selected' : '' ?>>مفعل</option>
        <option value="0" <?= !$cat['is_active'] ? 'selected' : '' ?>>غير مفعل</option>
      </select>
    </div>

    <div class="text-end">
      <button type="submit" class="btn btn-selltrack-primary"><i class="fa fa-save"></i> حفظ التعديلات</button>
    </div>
  </form>
</div>

<?php require_once '../includes/footer.php'; ?>

<?php
require_once '../includes/auth.php';
require_once '../includes/header.php';
require_once '../config/db.php';

$id = $_GET['id'] ?? null;
if (!$id) die("❌ رقم الضريبة غير موجود.");

$stmt = $conn->prepare("SELECT * FROM taxes WHERE tax_id = ?");
$stmt->execute([$id]);
$tax = $stmt->fetch();

if (!$tax) die("❌ الضريبة غير موجودة.");
?>

<div class="container mt-5">
  <h4 class="mb-4">تعديل ضريبة</h4>

  <form action="tax_update.php" method="POST">
    <input type="hidden" name="tax_id" value="<?= $tax['tax_id'] ?>">

    <div class="mb-3">
      <label class="form-label">اسم الضريبة</label>
      <input type="text" name="tax_name" class="form-control" value="<?= htmlspecialchars($tax['tax_name']) ?>" required>
    </div>

    <div class="mb-3">
      <label class="form-label">النسبة (%)</label>
      <input type="number" name="tax_rate" step="0.01" class="form-control" value="<?= $tax['tax_rate'] ?>" required>
    </div>

    <div class="mb-3">
      <label class="form-label">الوصف</label>
      <textarea name="description" class="form-control"><?= htmlspecialchars($tax['description']) ?></textarea>
    </div>

    <div class="text-end">
      <button type="submit" class="btn btn-selltrack-primary"><i class="fa fa-save"></i> حفظ التعديلات</button>
    </div>
  </form>
</div>

<?php require_once '../includes/footer.php'; ?>

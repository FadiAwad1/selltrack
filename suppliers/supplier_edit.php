<?php
require_once '../includes/auth.php';
require_once '../includes/header.php';
require_once '../config/db.php';

$id = $_GET['id'] ?? null;
if (!$id) die("رقم المورد غير موجود.");

$stmt = $conn->prepare("SELECT * FROM suppliers WHERE supplier_id = ?");
$stmt->execute([$id]);
$supplier = $stmt->fetch();

if (!$supplier) die("المورد غير موجود.");
?>

<div class="container mt-5">
  <h4 class="mb-4">تعديل بيانات مورد</h4>

  <form action="supplier_update.php" method="POST">
    <input type="hidden" name="supplier_id" value="<?= $supplier['supplier_id'] ?>">

    <div class="mb-3">
      <label class="form-label">اسم المورد</label>
      <input type="text" name="name" class="form-control" value="<?= htmlspecialchars($supplier['name']) ?>" required>
    </div>

    <div class="row mb-3">
      <div class="col-md-6">
        <label class="form-label">رقم الهاتف</label>
        <input type="text" name="phone" class="form-control" value="<?= htmlspecialchars($supplier['phone']) ?>">
      </div>
      <div class="col-md-6">
        <label class="form-label">البريد الإلكتروني</label>
        <input type="email" name="email" class="form-control" value="<?= htmlspecialchars($supplier['email']) ?>">
      </div>
    </div>

    <div class="mb-3">
      <label class="form-label">العنوان</label>
      <textarea name="address" class="form-control"><?= htmlspecialchars($supplier['address']) ?></textarea>
    </div>

    <div class="text-end">
      <button type="submit" class="btn btn-selltrack-primary"><i class="fa fa-save"></i> حفظ التعديلات</button>
    </div>
  </form>
</div>

<?php require_once '../includes/footer.php'; ?>

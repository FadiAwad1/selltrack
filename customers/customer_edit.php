<?php
require_once '../includes/auth.php';
require_once '../includes/header.php';
require_once '../config/db.php';

$id = $_GET['id'] ?? null;
if (!$id) die("رقم العميل غير موجود.");

$stmt = $conn->prepare("SELECT * FROM customers WHERE customer_id = ?");
$stmt->execute([$id]);
$customer = $stmt->fetch();

if (!$customer) die("العميل غير موجود.");
?>

<div class="container mt-5">
  <h4 class="mb-4">تعديل بيانات عميل</h4>

  <form action="customer_update.php" method="POST">
    <input type="hidden" name="customer_id" value="<?= $customer['customer_id'] ?>">

    <div class="mb-3">
      <label class="form-label">الاسم</label>
      <input type="text" name="name" class="form-control" value="<?= htmlspecialchars($customer['name']) ?>" required>
    </div>

    <div class="row mb-3">
      <div class="col-md-6">
        <label class="form-label">رقم الهاتف</label>
        <input type="text" name="phone" class="form-control" value="<?= htmlspecialchars($customer['phone']) ?>">
      </div>
      <div class="col-md-6">
        <label class="form-label">البريد الإلكتروني</label>
        <input type="email" name="email" class="form-control" value="<?= htmlspecialchars($customer['email']) ?>">
      </div>
    </div>

    <div class="mb-3">
      <label class="form-label">العنوان</label>
      <textarea name="address" class="form-control"><?= htmlspecialchars($customer['address']) ?></textarea>
    </div>

    <div class="text-end">
      <button type="submit" class="btn btn-selltrack-primary"><i class="fa fa-save"></i> حفظ التعديلات</button>
    </div>
  </form>
</div>

<?php require_once '../includes/footer.php'; ?>

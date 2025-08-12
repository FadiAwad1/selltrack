<?php
require_once '../includes/auth.php';
require_once '../includes/header.php';
require_once '../config/db.php';

$taxes = $conn->query("SELECT * FROM taxes ORDER BY tax_id DESC")->fetchAll();
?>

<div class="container mt-5">
  <h4 class="mb-4">إدارة الضرائب</h4>

  <?php if (isset($_GET['added'])): ?>
    <div class="alert alert-success text-center">✅ تم إضافة الضريبة.</div>
  <?php elseif (isset($_GET['updated'])): ?>
    <div class="alert alert-success text-center">✅ تم تحديث الضريبة.</div>
  <?php elseif (isset($_GET['deleted'])): ?>
    <div class="alert alert-success text-center">✅ تم حذف الضريبة.</div>
  <?php endif; ?>

  <div class="text-end mb-3">
    <a href="tax_add.php" class="btn btn-selltrack-primary"><i class="fa fa-plus"></i> إضافة ضريبة</a>
  </div>

  <div class="table-responsive">
    <table class="table table-bordered text-center align-middle">
      <thead class="table-dark">
        <tr>
          <th>#</th>
          <th>الاسم</th>
          <th>النسبة (%)</th>
          <th>الوصف</th>
          <th>الخيارات</th>
        </tr>
      </thead>
      <tbody>
        <?php foreach ($taxes as $index => $tax): ?>
        <tr>
          <td><?= $index + 1 ?></td>
          <td><?= htmlspecialchars($tax['tax_name']) ?></td>
          <td><?= $tax['tax_rate'] ?>%</td>
          <td><?= htmlspecialchars($tax['description']) ?></td>
          <td>
            <a href="tax_edit.php?id=<?= $tax['tax_id'] ?>" class="btn btn-sm btn-warning"><i class="fa fa-edit"></i></a>
            <a href="tax_delete.php?id=<?= $tax['tax_id'] ?>" class="btn btn-sm btn-danger" onclick="return confirm('حذف الضريبة؟');"><i class="fa fa-trash"></i></a>
          </td>
        </tr>
        <?php endforeach; ?>
      </tbody>
    </table>
  </div>
</div>

<?php require_once '../includes/footer.php'; ?>

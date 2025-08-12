<?php
require_once '../includes/auth.php';
require_once '../includes/header.php';
require_once '../config/db.php';

// جلب الوحدات
$stmt = $conn->query("SELECT * FROM units ORDER BY unit_id DESC");
$units = $stmt->fetchAll();
?>

<div class="container mt-5">
  <h4 class="mb-4">إدارة وحدات القياس</h4>

  <!-- إشعارات -->
  <?php if (isset($_GET['added'])): ?>
    <div class="alert alert-success text-center">✅ تم إضافة الوحدة.</div>
  <?php endif; ?>
  <?php if (isset($_GET['updated'])): ?>
    <div class="alert alert-success text-center">✅ تم تحديث الوحدة.</div>
  <?php endif; ?>
  <?php if (isset($_GET['deleted'])): ?>
    <div class="alert alert-success text-center">✅ تم حذف الوحدة.</div>
  <?php endif; ?>

  <div class="mb-3 text-end">
    <a href="unit_add.php" class="btn btn-selltrack-primary">
      <i class="fa fa-plus"></i> إضافة وحدة
    </a>
  </div>

  <div class="table-responsive">
    <table class="table table-bordered text-center align-middle">
      <thead class="table-dark">
        <tr>
          <th>#</th>
          <th>اسم الوحدة</th>
          <th>الوصف</th>
          <th>الخيارات</th>
        </tr>
      </thead>
      <tbody>
        <?php foreach ($units as $index => $unit): ?>
        <tr>
          <td><?= $index + 1 ?></td>
          <td><?= htmlspecialchars($unit['unit_name']) ?></td>
          <td><?= htmlspecialchars($unit['description']) ?></td>
          <td>
            <a href="unit_edit.php?id=<?= $unit['unit_id'] ?>" class="btn btn-sm btn-warning"><i class="fa fa-edit"></i></a>
            <a href="unit_delete.php?id=<?= $unit['unit_id'] ?>" class="btn btn-sm btn-danger"
               onclick="return confirm('هل أنت متأكد من حذف الوحدة؟');">
              <i class="fa fa-trash"></i>
            </a>
          </td>
        </tr>
        <?php endforeach; ?>
      </tbody>
    </table>
  </div>
</div>

<?php require_once '../includes/footer.php'; ?>

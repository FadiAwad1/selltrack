<?php
require_once '../includes/auth.php';
require_once '../includes/header.php';
require_once '../config/db.php';

$suppliers = $conn->query("SELECT * FROM suppliers ORDER BY supplier_id DESC")->fetchAll();
?>

<div class="container mt-5">
  <h4 class="mb-4">إدارة الموردين</h4>

  <?php if (isset($_GET['added'])): ?>
    <div class="alert alert-success text-center">✅ تم إضافة المورد.</div>
  <?php elseif (isset($_GET['updated'])): ?>
    <div class="alert alert-success text-center">✅ تم تحديث بيانات المورد.</div>
  <?php elseif (isset($_GET['deleted'])): ?>
    <div class="alert alert-success text-center">✅ تم حذف المورد.</div>
  <?php endif; ?>

  <div class="text-end mb-3">
    <a href="supplier_add.php" class="btn btn-selltrack-primary"><i class="fa fa-plus"></i> إضافة مورد</a>
  </div>

  <div class="table-responsive">
    <table class="table table-bordered text-center align-middle">
      <thead class="table-dark">
        <tr>
          <th>#</th>
          <th>الاسم</th>
          <th>الهاتف</th>
          <th>البريد</th>
          <th>العنوان</th>
          <th>الخيارات</th>
        </tr>
      </thead>
      <tbody>
        <?php foreach ($suppliers as $index => $s): ?>
        <tr>
          <td><?= $index + 1 ?></td>
          <td><?= htmlspecialchars($s['name']) ?></td>
          <td><?= htmlspecialchars($s['phone']) ?></td>
          <td><?= htmlspecialchars($s['email']) ?></td>
          <td><?= htmlspecialchars($s['address']) ?></td>
          <td>
            <a href="supplier_edit.php?id=<?= $s['supplier_id'] ?>" class="btn btn-sm btn-warning"><i class="fa fa-edit"></i></a>
            <a href="supplier_delete.php?id=<?= $s['supplier_id'] ?>" class="btn btn-sm btn-danger" onclick="return confirm('هل تريد حذف هذا المورد؟');"><i class="fa fa-trash"></i></a>
          </td>
        </tr>
        <?php endforeach; ?>
      </tbody>
    </table>
  </div>
</div>

<?php require_once '../includes/footer.php'; ?>

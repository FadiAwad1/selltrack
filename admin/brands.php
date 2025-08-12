<?php
require_once '../includes/auth.php';
require_once '../includes/header.php';
require_once '../config/db.php';

$stmt = $conn->query("SELECT * FROM brands ORDER BY brand_id DESC");
$brands = $stmt->fetchAll();
?>

<div class="container mt-5">
  <h4 class="mb-4">إدارة الماركات</h4>

  <?php if (isset($_GET['added'])): ?>
    <div class="alert alert-success text-center">✅ تم إضافة الماركة.</div>
  <?php elseif (isset($_GET['updated'])): ?>
    <div class="alert alert-success text-center">✅ تم تحديث الماركة.</div>
  <?php elseif (isset($_GET['deleted'])): ?>
    <div class="alert alert-success text-center">✅ تم حذف الماركة.</div>
  <?php endif; ?>

  <div class="text-end mb-3">
    <a href="brand_add.php" class="btn btn-selltrack-primary"><i class="fa fa-plus"></i> إضافة ماركة</a>
  </div>

  <div class="table-responsive">
    <table class="table table-bordered text-center align-middle">
      <thead class="table-dark">
        <tr>
          <th>#</th>
          <th>الاسم</th>
          <th>الوصف</th>
          <th>الحالة</th>
          <th>الخيارات</th>
        </tr>
      </thead>
      <tbody>
        <?php foreach ($brands as $index => $brand): ?>
        <tr>
          <td><?= $index + 1 ?></td>
          <td><?= htmlspecialchars($brand['name']) ?></td>
          <td><?= htmlspecialchars($brand['description']) ?></td>
          <td>
            <?= $brand['is_active'] ? '<span class="badge bg-success">مفعل</span>' : '<span class="badge bg-secondary">معطل</span>' ?>
          </td>
          <td>
            <a href="brand_edit.php?id=<?= $brand['brand_id'] ?>" class="btn btn-sm btn-warning"><i class="fa fa-edit"></i></a>
            <a href="brand_delete.php?id=<?= $brand['brand_id'] ?>" class="btn btn-sm btn-danger" onclick="return confirm('هل أنت متأكد من الحذف؟');"><i class="fa fa-trash"></i></a>
          </td>
        </tr>
        <?php endforeach; ?>
      </tbody>
    </table>
  </div>
</div>

<?php require_once '../includes/footer.php'; ?>

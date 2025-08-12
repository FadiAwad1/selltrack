<?php
require_once '../includes/auth.php';
require_once '../includes/header.php';
require_once '../config/db.php';

$categories = $conn->query("SELECT * FROM categories ORDER BY category_id DESC")->fetchAll();
?>

<div class="container mt-5">
  <h4 class="mb-4">إدارة الأصناف</h4>

  <?php if (isset($_GET['added'])): ?>
    <div class="alert alert-success text-center">✅ تم إضافة الصنف.</div>
  <?php elseif (isset($_GET['updated'])): ?>
    <div class="alert alert-success text-center">✅ تم تحديث الصنف.</div>
  <?php elseif (isset($_GET['deleted'])): ?>
    <div class="alert alert-success text-center">✅ تم حذف الصنف.</div>
  <?php endif; ?>

  <div class="text-end mb-3">
    <a href="category_add.php" class="btn btn-selltrack-primary"><i class="fa fa-plus"></i> إضافة صنف</a>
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
        <?php foreach ($categories as $index => $cat): ?>
        <tr>
          <td><?= $index + 1 ?></td>
          <td><?= htmlspecialchars($cat['name']) ?></td>
          <td><?= htmlspecialchars($cat['description']) ?></td>
          <td><?= $cat['is_active'] ? '<span class="badge bg-success">مفعل</span>' : '<span class="badge bg-secondary">معطل</span>' ?></td>
          <td>
            <a href="category_edit.php?id=<?= $cat['category_id'] ?>" class="btn btn-sm btn-warning"><i class="fa fa-edit"></i></a>
            <a href="category_delete.php?id=<?= $cat['category_id'] ?>" class="btn btn-sm btn-danger" onclick="return confirm('حذف هذا الصنف؟');"><i class="fa fa-trash"></i></a>
          </td>
        </tr>
        <?php endforeach; ?>
      </tbody>
    </table>
  </div>
</div>

<?php require_once '../includes/footer.php'; ?>

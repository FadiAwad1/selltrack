<?php
require_once '../includes/auth.php';
require_once '../includes/header.php';
require_once '../config/db.php';

// جلب المستخدمين من قاعدة البيانات
$stmt = $conn->query("SELECT * FROM users ORDER BY user_id DESC");
$users = $stmt->fetchAll();
?>

<div class="container mt-5">

  <!-- الإشعارات -->
  <?php if (isset($_GET['added'])): ?>
    <div class="alert alert-success text-center">✅ تم إضافة المستخدم بنجاح.</div>
  <?php endif; ?>
  <?php if (isset($_GET['updated'])): ?>
    <div class="alert alert-success text-center">✅ تم تحديث بيانات المستخدم.</div>
  <?php endif; ?>
  <?php if (isset($_GET['status'])): ?>
    <div class="alert alert-success text-center">✅ تم تغيير حالة المستخدم.</div>
  <?php endif; ?>

  <div class="d-flex justify-content-between align-items-center mb-4">
  <h4>إدارة المستخدمين</h4>
  <div class="d-flex gap-2">
    <a href="user_add.php" class="btn btn-selltrack-primary">
      <i class="fa fa-user-plus"></i> إضافة مستخدم
    </a>
    <a href="roles.php" class="btn btn-secondary">
    + إدارة الأدوار
</a>
  </div>
</div>



  <div class="table-responsive">
    <table class="table table-bordered text-center align-middle">
      <thead class="table-dark">
        <tr>
          <th>#</th>
          <th>اسم المستخدم</th>
          <th>الدور</th>
          <th>البريد</th>
          <th>الهاتف</th>
          <th>الحالة</th>
          <th>آخر دخول</th>
          <th>الخيارات</th>
        </tr>
      </thead>
      <tbody>
        <?php foreach ($users as $index => $user): ?>
        <tr>
          <td><?= $index + 1 ?></td>
          <td><?= htmlspecialchars($user['username']) ?></td>
          <td><?= htmlspecialchars($user['role']) ?></td>
          <td><?= htmlspecialchars($user['email']) ?></td>
          <td><?= htmlspecialchars($user['phone']) ?></td>
          <td>
            <?= $user['is_active'] ? '<span class="badge bg-success">مفعل</span>' : '<span class="badge bg-secondary">معطل</span>' ?>
          </td>
          <td><?= $user['last_login'] ?? '-' ?></td>
          <td>
            <a href="user_edit.php?id=<?= $user['user_id'] ?>" class="btn btn-sm btn-warning"><i class="fa fa-edit"></i></a>
            <a href="user_toggle.php?id=<?= $user['user_id'] ?>" class="btn btn-sm btn-dark"
               onclick="return confirm('هل تريد تغيير حالة هذا المستخدم؟');">
              <i class="fa fa-power-off"></i>
            </a>
          </td>
        </tr>
        <?php endforeach; ?>
      </tbody>
    </table>
  </div>
</div>

<?php require_once '../includes/footer.php'; ?>

<?php
include '../config/db.php';
include '../includes/header.php';

// إضافة الدور إذا تم إرسال الفورم
if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $role_name = trim($_POST['role_name'] ?? '');
    if (!empty($role_name)) {
        $stmt = $conn->prepare("INSERT INTO roles (role_name) VALUES (?)");
        $stmt->execute([$role_name]);
        header("Location: roles.php");
        exit;
    }
}

// جلب كل الأدوار
$roles = $conn->query("SELECT * FROM roles")->fetchAll();
?>

<div class="container mt-4">
  <div class="d-flex justify-content-between align-items-center mb-3">
    <h4>إدارة الأدوار</h4>
    <a href="users.php" class="btn btn-dark">← الرجوع للمستخدمين</a>
  </div>

  <!-- فورم إضافة دور -->
  <div class="card mb-4">
    <div class="card-body">
      <h5 class="card-title mb-3">إضافة دور جديد</h5>
      <form method="POST" class="row g-3">
        <div class="col-md-6">
          <input type="text" name="role_name" class="form-control" placeholder="اسم الدور" required>
        </div>
        <div class="col-md-6">
          <button type="submit" class="btn btn-success">حفظ الدور</button>
        </div>
      </form>
    </div>
  </div>

  <!-- جدول عرض الأدوار -->
  <table class="table table-bordered text-center">
    <thead class="table-dark">
      <tr>
        <th>#</th>
        <th>اسم الدور</th>
        <th>خيارات</th>
      </tr>
    </thead>
    <tbody>
      <?php foreach ($roles as $index => $role): ?>
        <tr>
          <td><?= $index + 1 ?></td>
          <td><?= htmlspecialchars($role['role_name']) ?></td>
          <td>
            <a href="role_edit.php?id=<?= $role['role_id'] ?>" class="btn btn-warning btn-sm">تعديل</a>
            <a href="role_delete.php?id=<?= $role['role_id'] ?>" 
   class="btn btn-danger btn-sm"
   onclick="return confirm('هل أنت متأكد أنك تريد حذف هذا الدور؟');">
   حذف
</a>

          </td>
        </tr>
      <?php endforeach; ?>
    </tbody>
  </table>
</div>

<?php include '../includes/footer.php'; ?>

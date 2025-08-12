<?php
include '../config/db.php';
include '../includes/header.php';

$role_id = $_GET['id'] ?? null;
if (!$role_id) {
    header("Location: roles.php");
    exit;
}

// جلب بيانات الدور الحالي
$stmt = $conn->prepare("SELECT * FROM roles WHERE role_id = ?");
$stmt->execute([$role_id]);
$role = $stmt->fetch();

if (!$role) {
    echo "<div class='alert alert-danger'>الدور غير موجود</div>";
    include '../includes/footer.php';
    exit;
}

// عند إرسال التعديل
if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $new_name = trim($_POST['role_name'] ?? '');
    if (!empty($new_name)) {
        $update = $conn->prepare("UPDATE roles SET role_name = ? WHERE role_id = ?");
        $update->execute([$new_name, $role_id]);
        header("Location: roles.php");
        exit;
    }
}
?>

<div class="container mt-4">
  <h4>تعديل الدور</h4>
  <form method="POST" class="col-md-6">
    <div class="mb-3">
      <label for="role_name" class="form-label">اسم الدور:</label>
      <input type="text" name="role_name" id="role_name" value="<?= htmlspecialchars($role['role_name']) ?>" class="form-control" required>
    </div>
    <button type="submit" class="btn btn-primary">حفظ التعديل</button>
    <a href="roles.php" class="btn btn-secondary">إلغاء</a>
  </form>
</div>

<?php include '../includes/footer.php'; ?>

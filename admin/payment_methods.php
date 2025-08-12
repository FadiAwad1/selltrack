<?php
require_once '../includes/auth.php';
require_once '../includes/header.php';
require_once '../config/db.php';

$methods = $conn->query("SELECT * FROM payment_methods ORDER BY payment_method_id DESC")->fetchAll();
?>

<div class="container mt-5">
  <div class="d-flex justify-content-between align-items-center mb-4">
    <h4>إدارة طرق الدفع</h4>
    <a href="payment_add.php" class="btn btn-selltrack-primary">
      <i class="fa fa-plus"></i> إضافة طريقة دفع
    </a>
  </div>

  <div class="table-responsive">
    <table class="table table-bordered table-hover text-center align-middle">
      <thead class="table-dark">
        <tr>
          <th>#</th>
          <th>الطريقة</th>
          <th>الحالة</th>
          <th>الخيارات</th>
        </tr>
      </thead>
      <tbody>
        <?php foreach($methods as $index => $row): ?>
        <tr>
          <td><?= $index + 1 ?></td>
          <td><?= htmlspecialchars($row['method_name']) ?></td>
          <td>
            <?= $row['is_active'] ? '<span class="badge bg-success">مفعلة</span>' : '<span class="badge bg-secondary">معطلة</span>' ?>
          </td>
          <td>
            <a href="payment_edit.php?id=<?= $row['payment_method_id'] ?>" class="btn btn-sm btn-warning"><i class="fa fa-edit"></i></a>
            <a href="payment_delete.php?id=<?= $row['payment_method_id'] ?>" class="btn btn-sm btn-danger" onclick="return confirm('هل أنت متأكد من الحذف؟')"><i class="fa fa-trash"></i></a>
          </td>
        </tr>
        <?php endforeach; ?>
      </tbody>
    </table>
  </div>
</div>

<?php require_once '../includes/footer.php'; ?>

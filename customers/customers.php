<?php
require_once '../includes/auth.php';
require_once '../includes/header.php';
require_once '../config/db.php';

$customers = $conn->query("SELECT * FROM customers ORDER BY customer_id DESC")->fetchAll();
?>

<div class="container mt-5">
  <h4 class="mb-4">إدارة العملاء</h4>

  <?php if (isset($_GET['added'])): ?>
    <div class="alert alert-success text-center">✅ تم إضافة العميل.</div>
  <?php elseif (isset($_GET['updated'])): ?>
    <div class="alert alert-success text-center">✅ تم تحديث بيانات العميل.</div>
  <?php elseif (isset($_GET['deleted'])): ?>
    <div class="alert alert-success text-center">✅ تم حذف العميل.</div>
  <?php endif; ?>

  <div class="text-end mb-3">
    <a href="customer_add.php" class="btn btn-selltrack-primary"><i class="fa fa-plus"></i> إضافة عميل</a>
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
          <th>تاريخ الإضافة</th>
          <th>الخيارات</th>
        </tr>
      </thead>
      <tbody>
        <?php foreach ($customers as $index => $customer): ?>
        <tr>
          <td><?= $index + 1 ?></td>
          <td><?= htmlspecialchars($customer['name']) ?></td>
          <td><?= htmlspecialchars($customer['phone']) ?></td>
          <td><?= htmlspecialchars($customer['email']) ?></td>
          <td><?= htmlspecialchars($customer['address']) ?></td>
          <td><?= $customer['created_at'] ?></td>
          <td>
            <a href="customer_edit.php?id=<?= $customer['customer_id'] ?>" class="btn btn-sm btn-warning"><i class="fa fa-edit"></i></a>
            <a href="customer_delete.php?id=<?= $customer['customer_id'] ?>" class="btn btn-sm btn-danger" onclick="return confirm('هل تريد حذف العميل؟');"><i class="fa fa-trash"></i></a>
          </td>
        </tr>
        <?php endforeach; ?>
      </tbody>
    </table>
  </div>
</div>

<?php require_once '../includes/footer.php'; ?>

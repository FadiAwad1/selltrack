<?php
require_once '../includes/auth.php';
require_once '../includes/header.php';
require_once '../config/db.php';

// جلب المنتجات من قاعدة البيانات
$stmt = $conn->query("SELECT p.*, c.name AS category_name, b.name AS brand_name 
                      FROM products p 
                      LEFT JOIN categories c ON p.category_id = c.category_id 
                      LEFT JOIN brands b ON p.brand_id = b.brand_id 
                      ORDER BY p.product_id DESC");
$products = $stmt->fetchAll();
?>

<div class="container mt-5">

  <!-- إشعارات -->
  <?php if (isset($_GET['deleted'])): ?>
    <div class="alert alert-success text-center">✅ تم حذف المنتج بنجاح.</div>
  <?php endif; ?>

  <?php if (isset($_GET['success'])): ?>
    <div class="alert alert-success text-center">✅ تم حفظ المنتج بنجاح.</div>
  <?php endif; ?>

  <?php if (isset($_GET['updated'])): ?>
    <div class="alert alert-success text-center">✅ تم تحديث المنتج بنجاح.</div>
  <?php endif; ?>

  <div class="d-flex justify-content-between align-items-center mb-4">
    <h4>إدارة المنتجات</h4>
    <a href="product_add.php" class="btn btn-selltrack-primary">
      <i class="fa fa-plus"></i> إضافة منتج
    </a>
  </div>

  <div class="table-responsive">
    <table class="table table-bordered table-hover text-center align-middle">
      <thead class="table-dark">
        <tr>
          <th>#</th>
          <th>الاسم</th>
          <th>التصنيف</th>
          <th>الماركة</th>
          <th>السعر</th>
          <th>الكمية</th>
          <th>الباركود</th>
          <th>الحالة</th>
          <th>الخيارات</th>
        </tr>
      </thead>
      <tbody>
        <?php foreach($products as $index => $product): ?>
        <tr>
          <td><?= $index + 1 ?></td>
          <td><?= htmlspecialchars($product['name']) ?></td>
          <td><?= htmlspecialchars($product['category_name']) ?></td>
          <td><?= htmlspecialchars($product['brand_name']) ?></td>
          <td><?= number_format($product['price'], 2) ?></td>
          <td><?= $product['quantity'] ?></td>
          <td><?= $product['barcode'] ?></td>
          <td>
            <?= $product['is_active'] ? '<span class="badge bg-success">مفعل</span>' : '<span class="badge bg-secondary">معطل</span>' ?>
          </td>
          <td>
            <a href="product_edit.php?id=<?= $product['product_id'] ?>" class="btn btn-sm btn-warning">
              <i class="fa fa-edit"></i>
            </a>
            <a href="product_delete.php?id=<?= $product['product_id'] ?>" class="btn btn-sm btn-danger"
               onclick="return confirm('هل أنت متأكد من حذف هذا المنتج؟');">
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

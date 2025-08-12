<?php
require_once 'includes/auth.php'; // لحماية الصفحة
require_once 'includes/header.php';
require_once 'includes/auth.php';
?>

<div class="container mt-5">
  <h2 class="text-center mb-4">لوحة التحكم</h2>

  <div class="row g-4">

    <!-- العملاء -->
    <div class="col-md-3 col-6">
      <a href="customers/customers.php" class="btn btn-selltrack-primary w-100 text-center">
        <i class="fa fa-users fa-2x mb-2 d-block"></i> العملاء
      </a>
    </div>
     <!-- المنتجات -->
    <div class="col-md-3 col-6">
        <a href="products/products.php" class="btn btn-selltrack-primary w-100 text-center">
         <i class="fa fa-boxes fa-2x mb-2 d-block"></i> المنتجات
        </a>
    </div>

    <!-- عروض الأسعار -->
    <div class="col-md-3 col-6">
      <a href="quotes/quotes.php" class="btn btn-selltrack-warning w-100 text-center">
        <i class="fa fa-file-invoice-dollar fa-2x mb-2 d-block"></i> عروض الأسعار
      </a>
    </div>

    <!-- المبيعات -->
    <div class="col-md-3 col-6">
      <a href="sales/sales_list.php" class="btn btn-selltrack-primary w-100 text-center">
        <i class="fa fa-cash-register fa-2x mb-2 d-block"></i> المبيعات
      </a>
    </div>

    <!-- مرتجع المبيعات -->
    <div class="col-md-3 col-6">
      <a href="sales/sales_return_list.php" class="btn btn-selltrack-danger w-100 text-center">
        <i class="fa fa-undo fa-2x mb-2 d-block"></i> مرتجع المبيعات
      </a>
    </div>

    <!-- المشتريات -->
    <div class="col-md-3 col-6">
      <a href="purchases/purchase_list.php" class="btn btn-selltrack-primary w-100 text-center">
        <i class="fa fa-shopping-cart fa-2x mb-2 d-block"></i> المشتريات
      </a>
    </div>

    <!-- مرتجع المشتريات -->
    <div class="col-md-3 col-6">
      <a href="purchases/purchase_return_list.php" class="btn btn-selltrack-danger w-100 text-center">
        <i class="fa fa-undo-alt fa-2x mb-2 d-block"></i> مرتجع المشتريات
      </a>
    </div>

    
    <!--المصروفات-->
    <div class="col-md-3 col-6">
      <a href="expenses/index.php" class="btn btn-selltrack-danger w-100 text-center">
        <i class="fa fa-undo-alt fa-2x mb-2 d-block"></i> المصروفات
      </a>
    </div>

    <!-- الموردين -->
    <div class="col-md-3 col-6">
      <a href="suppliers/suppliers.php" class="btn btn-selltrack-warning w-100 text-center">
        <i class="fa fa-truck fa-2x mb-2 d-block"></i> الموردين
      </a>
    </div>

    <!-- التقارير -->
    <div class="col-md-3 col-6">
      <a href="reports/index.php" class="btn btn-selltrack-dark w-100 text-center">
        <i class="fa fa-chart-line fa-2x mb-2 d-block"></i> التقارير
      </a>
    </div>

    <!-- المستخدمين -->
    <div class="col-md-3 col-6">
      <a href="users/users.php" class="btn btn-selltrack-dark w-100 text-center">
        <i class="fa fa-user-shield fa-2x mb-2 d-block"></i> المستخدمين
      </a>
    </div>

      <!-- الإدارة -->
<div class="col-md-3 col-6">
  <a href="admin/managment.php" class="btn btn-selltrack-dark w-100 text-center">
    <i class="fa fa-gears fa-2x mb-2 d-block"></i> الإدارة
  </a>
</div>

  </div>
</div>

<?php require_once 'includes/footer.php'; ?>

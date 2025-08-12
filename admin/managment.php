<?php
require_once '../includes/auth.php';
require_once '../includes/header.php';
?>

<div class="container mt-5">
  <h4 class="mb-4 text-center">لوحة إدارة النظام</h4>

  <div class="row g-4">

    <!-- المستخدمين -->
    <div class="col-md-3 col-6">
      <a href="../users/users.php" class="btn btn-selltrack-primary w-100 text-center">
        <i class="fa fa-user-shield fa-2x mb-2 d-block"></i> المستخدمين
      </a>
    </div>

    <!-- الوحدات -->
    <div class="col-md-3 col-6">
      <a href="units.php" class="btn btn-selltrack-primary w-100 text-center">
        <i class="fa fa-balance-scale fa-2x mb-2 d-block"></i> وحدات القياس
      </a>
    </div>

    <!-- الأصناف -->
<div class="col-md-3 col-6">
  <a href="categories.php" class="btn btn-selltrack-warning w-100 text-center">
    <i class="fa fa-th-large fa-2x mb-2 d-block"></i> الأصناف
  </a>
</div>

    <!-- الماركات -->
    <div class="col-md-3 col-6">
      <a href="brands.php" class="btn btn-selltrack-dark w-100 text-center">
        <i class="fa fa-tags fa-2x mb-2 d-block"></i> الماركات
      </a>
    </div>
    <!-- طرق الدفع -->
    <div class="col-md-3 col-6">
      <a href="payment_methods.php" class="btn btn-selltrack-warning w-100 text-center">
        <i class="fa fa-credit-card fa-2x mb-2 d-block"></i> طرق الدفع
      </a>
    </div>
   <!-- الضرائب -->
    <div class="col-md-3 col-6">
      <a href="taxes.php" class="btn btn-selltrack-warning w-100 text-center">
        <i class="fa fa-percent fa-2x mb-2 d-block"></i> الضرائب
      </a>
    </div>

  </div>
</div>

<?php require_once '../includes/footer.php'; ?>

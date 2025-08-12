<?php
session_start();
if (!isset($_SESSION['user_id'])) {
    header("Location: ../login.php");
    exit();
}
include '../includes/header.php'; 
?>

<div class="container">
    <h2 class="text-center fw-bold my-4">التقارير</h2>
    <div class="row g-4 justify-content-center">

        <!-- تقارير المبيعات -->
        <div class="col-md-3">
            <a href="sales_by_date.php" class="btn btn-tile bg-info text-white w-100 py-4 fs-5">
                <i class="fas fa-calendar-alt fa-lg d-block mb-2"></i>
                مبيعات حسب التاريخ
            </a>
        </div>
        <div class="col-md-3">
            <a href="sales_by_product.php" class="btn btn-tile bg-info text-white w-100 py-4 fs-5">
                <i class="fas fa-box fa-lg d-block mb-2"></i>
                مبيعات المنتجات
            </a>
        </div>
        <div class="col-md-3">
            <a href="sales_by_customer.php" class="btn btn-tile bg-info text-white w-100 py-4 fs-5">
                <i class="fas fa-users fa-lg d-block mb-2"></i>
                مبيعات العملاء
            </a>
        </div>

        <!-- تقارير المشتريات -->
        <div class="col-md-3">
            <a href="purchases_by_date.php" class="btn btn-tile bg-warning text-white w-100 py-4 fs-5">
                <i class="fas fa-calendar-check fa-lg d-block mb-2"></i>
                مشتريات حسب التاريخ
            </a>
        </div>
        <div class="col-md-3">
            <a href="purchases_by_supplier.php" class="btn btn-tile bg-warning text-white w-100 py-4 fs-5">
                <i class="fas fa-truck fa-lg d-block mb-2"></i>
                مشتريات الموردين
            </a>
        </div>

        <!-- تقارير المخزون -->
        <div class="col-md-3">
            <a href="inventory_current.php" class="btn btn-tile bg-primary text-white w-100 py-4 fs-5">
                <i class="fas fa-warehouse fa-lg d-block mb-2"></i>
                المخزون الحالي
            </a>
        </div>

        <!-- تقارير المصروفات -->
        <div class="col-md-3">
            <a href="expenses_report.php" class="btn btn-tile bg-danger text-white w-100 py-4 fs-5">
                <i class="fas fa-receipt fa-lg d-block mb-2"></i>
                تقرير المصروفات
            </a>
        </div>

        <!-- زر الرجوع -->
        <div class="col-md-3">
            <a href="../dashboard.php" class="btn btn-secondary w-100 py-4 fs-5">
                <i class="fas fa-arrow-right fa-lg d-block mb-2"></i>
                الرجوع للوحة التحكم
            </a>
        </div>
    </div>
</div>

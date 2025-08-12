<?php
if (session_status() == PHP_SESSION_NONE) {
    session_start();
}
?>

<!DOCTYPE html>
<html lang="ar" dir="rtl">
<head>
  <meta charset="UTF-8">
  <title>SellTrack</title>
  <meta name="viewport" content="width=device-width, initial-scale=1">

  <!-- Bootstrap 5 CSS -->
  <link href="/SellTrack/assets/css/bootstrap.min.css" rel="stylesheet">
  <!-- Font Awesome -->
  <link href="/SellTrack/assets/css/all.min.css" rel="stylesheet">
  <!-- Custom CSS -->
  <link href="/SellTrack/assets/css/custom.css" rel="stylesheet">
  <!-- Tajawal font -->
  <link href="/SellTrack/assets/css/tajawal.css" rel="stylesheet">

  <style>
    body {
      font-family: 'Tajawal', sans-serif;
      background-color: #FDFFFC;
      color: #011627;
    }
  </style>
</head>

<body>

<!-- ✅ NAVBAR -->
<nav class="navbar navbar-expand-lg navbar-dark" style="background-color: #011627;">
  <div class="container">
    <a class="navbar-brand" href="/SellTrack/dashboard.php">
      <i class="fa fa-chart-bar"></i> SellTrack
    </a>

    <button class="navbar-toggler" type="button" data-bs-toggle="collapse" data-bs-target="#mainNavbar">
      <span class="navbar-toggler-icon"></span>
    </button>

    <div class="collapse navbar-collapse" id="mainNavbar">

      <!-- القائمة الرئيسية RTL -->
      <ul class="navbar-nav ms-auto mb-2 mb-lg-0">
        <li class="nav-item"><a class="nav-link" href="/SellTrack/customers/customers.php">العملاء</a></li>
        <li class="nav-item"><a class="nav-link" href="/SellTrack/products/products.php">المنتجات</a></li>
        <li class="nav-item"><a class="nav-link" href="/SellTrack/sales/sales_list.php">المبيعات</a></li>
        <li class="nav-item"><a class="nav-link" href="/SellTrack/purchases/purchase_list.php">المشتريات</a></li>
        <li class="nav-item"><a class="nav-link" href="/SellTrack/suppliers/suppliers.php">الموردين</a></li>
        <li class="nav-item"><a class="nav-link" href="/SellTrack/reports/">التقارير</a></li>
        <li class="nav-item"><a class="nav-link" href="/SellTrack/admin/managment.php">الإدارة</a></li>
      </ul>

      <!-- تسجيل الخروج جهة اليسار -->
      <div class="d-flex ms-3">
        <span class="navbar-text text-white">
          مرحباً، <?= $_SESSION['username'] ?? 'مستخدم' ?> |
          <a href="/SellTrack/logout.php" class="text-warning text-decoration-none ms-2">تسجيل الخروج</a>
        </span>
      </div>

    </div>
  </div>
</nav>

<?php
session_start(); // بدء الجلسة

if (isset($_SESSION['user']) && isset($_SESSION['user']['username'])) {
    header("Location: dashboard.php");
    exit;
}

// حذف كل بيانات الجلسة
$_SESSION = [];

// تدمير الجلسة
session_destroy();

// إعادة توجيه المستخدم إلى صفحة تسجيل الدخول
header("Location: login.php");
exit;
?>

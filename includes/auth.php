<?php
if (session_status() === PHP_SESSION_NONE) {
    session_start();
}

if (!isset($_SESSION['user_id'])) {
    // لو المستخدم غير مسجل الدخول يرجع لصفحة الدخول
    header("Location: ../login.php?error=يجب تسجيل الدخول أولاً");
    exit();
}

require_once __DIR__ . '/../config/db.php';
function hasPermission($permission_key) {
    global $conn;
    $user_id = $_SESSION['user_id'];

    $sql = "
        SELECT 1 FROM users u
        JOIN roles r ON u.role_id = r.role_id
        JOIN role_permissions rp ON r.role_id = rp.role_id
        JOIN permissions p ON rp.permission_id = p.permission_id
        WHERE u.user_id = ? AND p.permission_key = ?
        LIMIT 1
    ";
    $stmt = $conn->prepare($sql);
    $stmt->execute([$user_id, $permission_key]);
    return $stmt->fetch() !== false;
}

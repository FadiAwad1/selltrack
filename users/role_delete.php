<?php
include '../config/db.php';

$role_id = $_GET['id'] ?? null;

if ($role_id) {
    // حذف الدور
    $stmt = $conn->prepare("DELETE FROM roles WHERE role_id = ?");
    $stmt->execute([$role_id]);
}

header("Location: roles.php");
exit;

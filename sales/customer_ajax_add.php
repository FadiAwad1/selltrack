<?php
include '../config/db.php';

header('Content-Type: application/json');

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $name    = $_POST['name'] ?? '';
    $phone   = $_POST['phone'] ?? '';
    $email   = $_POST['email'] ?? '';
    $address = $_POST['address'] ?? '';

    if (empty($name)) {
        echo json_encode(['status' => 'error', 'message' => 'Name is required']);
        exit;
    }

    $stmt = $conn->prepare("INSERT INTO customers (name, phone, email, address) VALUES (?, ?, ?, ?)");
    $success = $stmt->execute([$name, $phone, $email, $address]);

    if ($success) {
        echo json_encode([
            'status' => 'success',
            'id'     => $conn->lastInsertId(),
            'name'   => $name
        ]);
    } else {
        echo json_encode(['status' => 'error', 'message' => 'Database error']);
    }
}

<?php
include '../config/db.php';
session_start();

// التحقق من تسجيل الدخول
if (!isset($_SESSION['user_id'])) {
    header("Location: ../login.php");
    exit();
}

// جلب الأنواع
$types = $conn->query("SELECT * FROM expense_types ORDER BY type_name ASC")->fetchAll(PDO::FETCH_ASSOC);

// حفظ المصروف
if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $type_id = $_POST['type_id'] ?? 0;
    $amount = $_POST['amount'] ?? 0;
    $description = $_POST['description'] ?? '';
    $user_id = $_SESSION['user_id'];

    // جلب اسم النوع
    $stmtType = $conn->prepare("SELECT type_name FROM expense_types WHERE type_id = ?");
    $stmtType->execute([$type_id]);
    $type = $stmtType->fetchColumn();

    if ($type) {
        $stmt = $conn->prepare("INSERT INTO expenses (expense_type, amount, description, user_id) VALUES (?, ?, ?, ?)");
        $stmt->execute([$type, $amount, $description, $user_id]);

        $_SESSION['success'] = "تمت إضافة المصروف بنجاح.";
        header("Location: expense_add.php");
        exit();
    } else {
        $error = "نوع المصروف غير صالح.";
    }
}
?>

<?php include '../includes/header.php'; ?>

<div class="container mt-5">
    <h3>إضافة مصروف جديد</h3>

    <?php if (isset($error)): ?>
        <div class="alert alert-danger"><?= $error ?></div>
    <?php endif; ?>

    <?php if (isset($_SESSION['success'])): ?>
        <div class="alert alert-success"><?= $_SESSION['success']; unset($_SESSION['success']); ?></div>
    <?php endif; ?>

    <form method="post">
        <div class="form-group">
            <label>نوع المصروف</label>
            <select name="type_id" class="form-control" required>
                <option value="">اختر النوع</option>
                <?php foreach ($types as $type): ?>
                    <option value="<?= $type['type_id'] ?>"><?= htmlspecialchars($type['type_name']) ?></option>
                <?php endforeach; ?>
            </select>
        </div>

        <div class="form-group">
            <label>المبلغ</label>
            <input type="number" step="0.01" name="amount" class="form-control" required>
        </div>

        <div class="form-group">
            <label>الوصف</label>
            <textarea name="description" class="form-control" rows="3"></textarea>
        </div>

        <button type="submit" class="btn btn-primary">حفظ</button>
        <a href="index.php" class="btn btn-secondary">رجوع</a>
    </form>
</div>

<?php include '../includes/footer.php'; ?>

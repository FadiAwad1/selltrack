<?php
include '../config/db.php';
session_start();

// التحقق من تسجيل الدخول
if (!isset($_SESSION['user_id'])) {
    header("Location: ../login.php");
    exit();
}

// إضافة أو تحديث نوع مصروف
if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $type_name = trim($_POST['type_name'] ?? '');
    $edit_id = $_POST['edit_id'] ?? null;

    if ($type_name !== '') {
        // هل تعديل أم إضافة؟
        if ($edit_id) {
            // تعديل
            $stmt = $conn->prepare("UPDATE expense_types SET type_name = ? WHERE type_id = ?");
            $stmt->execute([$type_name, $edit_id]);
            $_SESSION['success'] = "تم تعديل نوع المصروف بنجاح.";
        } else {
            // تحقق من التكرار
            $stmtCheck = $conn->prepare("SELECT COUNT(*) FROM expense_types WHERE type_name = ?");
            $stmtCheck->execute([$type_name]);
            if ($stmtCheck->fetchColumn() > 0) {
                $error = "هذا النوع مسجل بالفعل.";
            } else {
                $stmt = $conn->prepare("INSERT INTO expense_types (type_name) VALUES (?)");
                $stmt->execute([$type_name]);
                $_SESSION['success'] = "تمت إضافة نوع المصروف بنجاح.";
            }
        }
        header("Location: expense_types_add.php");
        exit();
    } else {
        $error = "الرجاء إدخال اسم نوع المصروف.";
    }
}

// حذف نوع مصروف
if (isset($_GET['delete'])) {
    $delete_id = $_GET['delete'];

    // جلب اسم النوع حسب ID
    $stmtType = $conn->prepare("SELECT type_name FROM expense_types WHERE type_id = ?");
    $stmtType->execute([$delete_id]);
    $type_name = $stmtType->fetchColumn();

    if ($type_name) {
        // تحقق هل النوع مستخدم في جدول المصروفات
        $stmtCheck = $conn->prepare("SELECT COUNT(*) FROM expenses WHERE expense_type = ?");
        $stmtCheck->execute([$type_name]);
        $count = $stmtCheck->fetchColumn();

        if ($count > 0) {
            $_SESSION['error'] = "لا يمكن حذف النوع '$type_name' لأنه مستخدم في $count مصروف.";
        } else {
            $stmtDelete = $conn->prepare("DELETE FROM expense_types WHERE type_id = ?");
            $stmtDelete->execute([$delete_id]);
            $_SESSION['success'] = "تم حذف النوع '$type_name' بنجاح.";
        }
    } else {
        $_SESSION['error'] = "نوع المصروف غير موجود.";
    }

    header("Location: expense_types_add.php");
    exit();
}

// جلب البيانات للتعديل
$edit_type = null;
if (isset($_GET['edit'])) {
    $edit_id = $_GET['edit'];
    $stmt = $conn->prepare("SELECT * FROM expense_types WHERE type_id = ?");
    $stmt->execute([$edit_id]);
    $edit_type = $stmt->fetch(PDO::FETCH_ASSOC);
}

// جلب كل الأنواع
$types = $conn->query("SELECT * FROM expense_types ORDER BY type_name ASC")->fetchAll(PDO::FETCH_ASSOC);
?>

<?php include '../includes/header.php'; ?>

<div class="container mt-5">
    <h3><i class="fas fa-tags"></i> إدارة أنواع المصروفات</h3>

    <?php if (isset($error)): ?>
        <div class="alert alert-danger"><?= $error ?></div>
    <?php endif; ?>

    <?php if (isset($_SESSION['error'])): ?>
        <div class="alert alert-danger"><?= $_SESSION['error']; unset($_SESSION['error']); ?></div>
    <?php endif; ?>

    <?php if (isset($_SESSION['success'])): ?>
        <div class="alert alert-success"><?= $_SESSION['success']; unset($_SESSION['success']); ?></div>
    <?php endif; ?>

    <form method="post" class="mb-4">
        <input type="hidden" name="edit_id" value="<?= $edit_type['type_id'] ?? '' ?>">
        <div class="form-group">
            <label><?= $edit_type ? "تعديل النوع" : "نوع مصروف جديد" ?></label>
            <input type="text" name="type_name" class="form-control" value="<?= $edit_type['type_name'] ?? '' ?>" required>
        </div>
        <button type="submit" class="btn btn-<?= $edit_type ? 'warning' : 'primary' ?>">
            <?= $edit_type ? "تعديل" : "إضافة" ?>
        </button>
        <?php if ($edit_type): ?>
            <a href="expense_types_add.php" class="btn btn-secondary ml-2">إلغاء</a>
        <?php endif; ?>
    </form>

    <table class="table table-bordered table-hover text-center">
        <thead class="thead-dark">
            <tr>
                <th>#</th>
                <th>اسم النوع</th>
                <th>إجراءات</th>
            </tr>
        </thead>
        <tbody>
            <?php foreach ($types as $index => $type): ?>
                <tr>
                    <td><?= $index + 1 ?></td>
                    <td><?= htmlspecialchars($type['type_name']) ?></td>
                    <td>
                        <a href="?edit=<?= $type['type_id'] ?>" class="btn btn-sm btn-warning">
                            <i class="fas fa-edit"></i> تعديل
                        </a>
                        <a href="?delete=<?= $type['type_id'] ?>" class="btn btn-sm btn-danger" onclick="return confirm('هل أنت متأكد من الحذف؟');">
                            <i class="fas fa-trash"></i> حذف
                        </a>
                    </td>
                </tr>
            <?php endforeach; ?>
            <?php if (count($types) === 0): ?>
                <tr><td colspan="3">لا توجد أنواع مصروفات.</td></tr>
            <?php endif; ?>
        </tbody>
    </table>
</div>

<?php include '../includes/footer.php'; ?>

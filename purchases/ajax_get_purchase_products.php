<?php
include '../config/db.php';

$purchase_id = $_GET['purchase_id'] ?? null;
if (!$purchase_id) {
    echo "<div class='alert alert-warning'>لم يتم تحديد الفاتورة.</div>";
    exit;
}

// جلب المنتجات من الفاتورة المحددة
$stmt = $conn->prepare("
    SELECT pd.product_id, pd.quantity AS purchased_qty, pd.unit_price, p.name
    FROM purchase_details pd
    JOIN products p ON pd.product_id = p.product_id
    WHERE pd.purchase_id = ?
");
$stmt->execute([$purchase_id]);
$items = $stmt->fetchAll();

if (count($items) == 0) {
    echo "<div class='alert alert-info'>لا توجد منتجات في هذه الفاتورة.</div>";
    exit;
}
?>

<table class="table table-bordered text-center align-middle mt-3">
    <thead class="table-light">
        <tr>
            <th>المنتج</th>
            <th>الكمية الأصلية</th>
            <th>الكمية المرتجعة</th>
            <th>سعر الوحدة</th>
            <th>الإجمالي</th>
        </tr>
    </thead>
    <tbody>
        <?php foreach ($items as $index => $item): ?>
            <tr>
                <td>
                    <?= $item['name'] ?>
                    <input type="hidden" name="products[<?= $index ?>][product_id]" value="<?= $item['product_id'] ?>">
                    <input type="hidden" name="products[<?= $index ?>][unit_price]" value="<?= $item['unit_price'] ?>">
                </td>
                <td><?= $item['purchased_qty'] ?></td>
                <td>
                    <input type="number" name="products[<?= $index ?>][quantity]" class="form-control return-qty" min="0" max="<?= $item['purchased_qty'] ?>" value="0">
                </td>
                <td><?= number_format($item['unit_price'], 2) ?></td>
                <td class="line-total">0.00</td>
            </tr>
        <?php endforeach; ?>
    </tbody>
    <tfoot>
        <tr>
            <th colspan="4" class="text-end">الإجمالي الكلي للمرتجع:</th>
            <th id="grandTotalReturn">0.00</th>
        </tr>
    </tfoot>
</table>

<script>
// حساب الإجمالي تلقائيًا
document.querySelectorAll(".return-qty").forEach(input => {
    input.addEventListener("input", updateTotals);
});

function updateTotals() {
    let total = 0;
    document.querySelectorAll("tbody tr").forEach(row => {
        const qty = parseFloat(row.querySelector(".return-qty").value) || 0;
        const unit = parseFloat(row.querySelector("input[name*='unit_price']").value);
        const line = qty * unit;
        row.querySelector(".line-total").innerText = line.toFixed(2);
        total += line;
    });
    document.getElementById("grandTotalReturn").innerText = total.toFixed(2);
}
</script>

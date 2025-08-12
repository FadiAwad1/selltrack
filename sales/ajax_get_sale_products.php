<?php
include '../config/db.php';

$sale_id = $_GET['sale_id'] ?? null;
if (!$sale_id) {
    echo "<div class='alert alert-warning'>لم يتم تحديد الفاتورة.</div>";
    exit;
}

$stmt = $conn->prepare("
    SELECT sd.product_id, sd.quantity AS sold_qty, sd.unit_price, p.name
    FROM sales_details sd
    JOIN products p ON sd.product_id = p.product_id
    WHERE sd.sale_id = ?
");
$stmt->execute([$sale_id]);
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
                <td><?= $item['sold_qty'] ?></td>
                <td>
                    <input type="number" name="products[<?= $index ?>][quantity]" class="form-control return-qty" min="0" max="<?= $item['sold_qty'] ?>" value="0">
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

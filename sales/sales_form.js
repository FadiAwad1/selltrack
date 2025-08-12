const selectedProducts = [];

document.getElementById('addProductBtn').addEventListener('click', function () {
    const input = document.getElementById('productInput').value.trim();
    if (!input) return;

    // البحث في allProducts بالباركود أو الاسم (بعد إزالة الفراغات)
    const product = allProducts.find(p =>
        (p.barcode && p.barcode.trim() === input) ||
        (p.name && p.name.trim() === input)
    );

    if (!product) {
        alert("المنتج غير موجود");
        return;
    }

    if (selectedProducts.includes(product.product_id.toString())) {
        alert("تمت إضافة هذا المنتج مسبقًا");
        return;
    }

    selectedProducts.push(product.product_id.toString());

    const row = document.createElement('tr');
    row.innerHTML = `
        <td>${product.name}<input type="hidden" name="product_ids[]" value="${product.product_id}"></td>
        <td><input type="number" name="quantities[]" class="form-control quantity" value="1" min="1"></td>
        <td><input type="number" name="unit_prices[]" class="form-control unit-price" value="${product.sale_price}" step="0.01"></td>
        <td class="total-cell">${product.sale_price}</td>
        <td><button type="button" class="btn btn-danger btn-sm remove-btn">✕</button></td>
    `;
    document.querySelector('#productsTable tbody').appendChild(row);
    document.getElementById('productInput').value = '';
    updateTotal();
});

document.querySelector('#productsTable').addEventListener('input', updateTotal);

document.querySelector('#productsTable').addEventListener('click', function (e) {
    if (e.target.classList.contains('remove-btn')) {
        const row = e.target.closest('tr');
        const id = row.querySelector('input[name="product_ids[]"]').value;
        const index = selectedProducts.indexOf(id);
        if (index > -1) selectedProducts.splice(index, 1);
        row.remove();
        updateTotal();
    }
});

function updateTotal() {
    let grandTotal = 0;
    document.querySelectorAll('#productsTable tbody tr').forEach(row => {
        const qty = parseFloat(row.querySelector('.quantity').value) || 0;
        const price = parseFloat(row.querySelector('.unit-price').value) || 0;
        const total = qty * price;
        row.querySelector('.total-cell').innerText = total.toFixed(2);
        grandTotal += total;
    });
    document.getElementById('grandTotal').innerText = grandTotal.toFixed(2);
    document.getElementById('product_data').value = JSON.stringify(getProductData());
}

function getProductData() {
    const data = [];
    document.querySelectorAll('#productsTable tbody tr').forEach(row => {
        data.push({
            product_id: row.querySelector('input[name="product_ids[]"]').value,
            quantity: row.querySelector('.quantity').value,
            unit_price: row.querySelector('.unit-price').value
        });
    });
    return data;
}

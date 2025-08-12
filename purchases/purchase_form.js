let products = [];
const productInput = document.getElementById("productInput");
const addBtn = document.getElementById("addProductBtn");
const tableBody = document.querySelector("#productsTable tbody");
const grandTotalElem = document.getElementById("grandTotal");
const hiddenInput = document.getElementById("product_data");

addBtn.addEventListener("click", () => {
    const sku = productInput.value.trim();
    if (sku === "") return;

    // ابحث عن المنتج في القائمة (تم تحميله من PHP)
    const product = allProducts.find(p => p.barcode === sku || p.name === sku);
    if (!product) {
        alert("المنتج غير موجود");
        return;
    }

    // تحقق إذا كان المنتج مضاف مسبقًا
    if (products.some(p => p.product_id === product.product_id)) {
        alert("تمت إضافة هذا المنتج بالفعل");
        return;
    }

    // أضف المنتج للمصفوفة
    const newItem = {
        product_id: product.product_id,
        name: product.name,
        quantity: 1,
        unit_price: product.purchase_price,
        total_price: product.purchase_price
    };
    products.push(newItem);
    renderTable();
    productInput.value = "";
});

function renderTable() {
    tableBody.innerHTML = "";
    let total = 0;

    products.forEach((item, index) => {
        const row = document.createElement("tr");

        row.innerHTML = `
            <td>${item.name}</td>
            <td><input type="number" min="1" value="${item.quantity}" class="form-control" onchange="updateQty(${index}, this.value)"></td>
            <td><input type="number" min="0" value="${item.unit_price}" class="form-control" onchange="updatePrice(${index}, this.value)"></td>
            <td>${(item.quantity * item.unit_price).toFixed(2)}</td>
            <td><button class="btn btn-danger btn-sm" onclick="removeProduct(${index})">حذف</button></td>
        `;

        tableBody.appendChild(row);
        total += item.quantity * item.unit_price;
    });

    grandTotalElem.textContent = total.toFixed(2);
    hiddenInput.value = JSON.stringify(products);
}

function updateQty(index, qty) {
    products[index].quantity = parseInt(qty) || 1;
    products[index].total_price = products[index].quantity * products[index].unit_price;
    renderTable();
}

function updatePrice(index, price) {
    products[index].unit_price = parseFloat(price) || 0;
    products[index].total_price = products[index].quantity * products[index].unit_price;
    renderTable();
}

function removeProduct(index) {
    products.splice(index, 1);
    renderTable();
}

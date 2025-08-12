document.getElementById("sale_id").addEventListener("change", function () {
    const saleId = this.value;
    const container = document.getElementById("productList");

    if (saleId === "") {
        container.innerHTML = "";
        return;
    }

    fetch("ajax_get_sale_products.php?sale_id=" + saleId)
        .then(res => res.text())
        .then(html => {
            container.innerHTML = html;
        });
});

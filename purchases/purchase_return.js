document.getElementById("purchase_id").addEventListener("change", function () {
    const purchaseId = this.value;
    const container = document.getElementById("productList");

    if (purchaseId === "") {
        container.innerHTML = "";
        return;
    }

    fetch("ajax_get_purchase_products.php?purchase_id=" + purchaseId)
        .then(res => res.text())
        .then(html => {
            container.innerHTML = html;
        });
});

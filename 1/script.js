const searchInput = document.getElementById("search");
const categorySelect = document.getElementById("category");
const cards = document.querySelectorAll(".product-card");
const emptyMessage = document.getElementById("empty-message");

function filterProducts() {
    const searchText = searchInput.value.trim().toLowerCase();
    const category = categorySelect.value;
    let visibleCount = 0;

    cards.forEach(function(card) {
        const name = card.dataset.name.toLowerCase();
        const cardCategory = card.dataset.category;
        const matchesName = name.includes(searchText);
        const matchesCategory = category === "همه" || cardCategory === category;

        if (matchesName && matchesCategory) {
            card.style.display = "block";
            visibleCount++;
        } else {
            card.style.display = "none";
        }
    });

    emptyMessage.hidden = visibleCount !== 0;
}

searchInput.addEventListener("input", filterProducts);
categorySelect.addEventListener("change", filterProducts);

let cartCount = 0;
const cartCountElement = document.getElementById("cart-count");

document.querySelectorAll(".add-cart").forEach(function(button) {
    button.addEventListener("click", function() {
        cartCount++;
        cartCountElement.textContent = cartCount.toLocaleString("fa-IR");
        button.textContent = "اضافه شد ✓";
        setTimeout(function() {
            button.textContent = "افزودن +";
        }, 900);
    });
});

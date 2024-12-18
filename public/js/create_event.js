document.addEventListener("DOMContentLoaded", function() {
    const capacityInput = document.getElementById("capacity");
    const priceContainer = document.getElementById("price-container");
    const priceInput = document.getElementById("price");

    capacityInput.addEventListener("input", function() {
        if (capacityInput.value.trim() !== "") {
            priceContainer.style.display = "block";
        } else {
            priceContainer.style.display = "none";
            priceInput.value = 0;
        }
    });
});
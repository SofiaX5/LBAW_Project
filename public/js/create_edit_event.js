document.addEventListener("DOMContentLoaded", function() {
    const capacityInput = document.getElementById("capacity");
    const priceContainer = document.getElementById("price-container");
    const priceInput = document.getElementById("price");

    if (capacityInput != null) {
        capacityInput.addEventListener("input", function() {
            if (capacityInput.value.trim() !== "") {
                priceContainer.style.display = "block";
            } else {
                priceContainer.style.display = "none";
                priceInput.value = 0;
            }
        });
    }
});

/* Tags */
document.addEventListener('DOMContentLoaded', () => {
    const tags = document.querySelectorAll('.tag');

    tags.forEach(tag => {
        const checkbox = tag.querySelector('input[type="checkbox"]');
        
        if (checkbox.checked) {
            tag.classList.add('selected');
        }

        tag.addEventListener('click', () => {
            checkbox.checked = !checkbox.checked;
            tag.classList.toggle('selected', checkbox.checked);
        });
    });
});

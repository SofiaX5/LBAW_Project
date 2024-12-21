window.onload = function() {
    const labels = document.querySelectorAll('.carousel-delete');
    labels.forEach(label => {
        label.addEventListener('click', () => {
            var id = label.htmlFor;
            id = id.split("-");
            id = id[2];
            
            var checkbox = document.querySelector(('#carousel-delete-').concat(id));

            if (checkbox.checked) {
                label.classList.remove('carousel-delete-checked');
                label.classList.add('carousel-delete-unchecked');
            }
            else {
                label.classList.add('carousel-delete-checked');
                label.classList.remove('carousel-delete-unchecked');
            }
        });
    });
}
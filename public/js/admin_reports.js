document.addEventListener("DOMContentLoaded", function () {
    const filterForm = document.getElementById("filter-form");
    const typeDropdown = document.getElementById("type");
    const statusDropdown = document.getElementById("status");
    const dateTimeDropdown = document.getElementById("date_time");

    if (filterForm && typeDropdown && statusDropdown) {
        typeDropdown.addEventListener("change", function () {
            filterForm.submit();
        });
        statusDropdown.addEventListener("change", function () {
            filterForm.submit();
        });
        dateTimeDropdown.addEventListener("change", function () {
            filterForm.submit();
        });
    }
});


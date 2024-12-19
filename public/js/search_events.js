function toggleSortOrder(enable) {
    document.getElementById('sort-asc').disabled = !enable;
    document.getElementById('sort-desc').disabled = !enable;
}

// Initial call to set the correct state on page load
document.addEventListener('DOMContentLoaded', function() {
    const sortValue = document.querySelector('input[name="sort"]:checked').value;
    toggleSortOrder(sortValue !== '');
});

document.getElementById('apply-filters').addEventListener('click', function () {
    const form = document.getElementById('filter-form');
    const formData = new FormData(form);

    // Convert form data to query parameters
    const queryParams = new URLSearchParams(formData);

    // Fetch data using the updated query string
    fetch(`${form.action}?${queryParams.toString()}`, {
        method: 'GET',
        headers: {
            'X-Requested-With': 'XMLHttpRequest',
        },
    })
        .then(response => {
            if (!response.ok) {
                throw new Error('Network response was not ok ' + response.statusText);
            }
            return response.text();
        })
        .then(html => {
            document.getElementById('search-results').innerHTML = html;
        })
        .catch(error => {
            console.error('There was a problem with the fetch operation:', error);
        });
});

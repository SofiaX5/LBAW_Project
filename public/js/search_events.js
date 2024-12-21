function toggleSortOrder(enable) {
    document.getElementById('sort-asc').disabled = !enable;
    document.getElementById('sort-desc').disabled = !enable;
}

document.addEventListener('DOMContentLoaded', function() {
    const sortValue = document.querySelector('input[name="sort"]:checked').value;
    toggleSortOrder(sortValue !== '');
});

function refresh() {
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
}

/*
function refresh(page = 1) {
    const form = document.getElementById('filter-form');
    const formData = new FormData(form);
    const queryParams = new URLSearchParams(formData);

    // Adicione o número da página aos parâmetros
    queryParams.set('page', page);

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

            const newUrl = `${form.action}?${queryParams.toString()}`;
            history.pushState(null, '', newUrl);
        })
        .catch(error => {
            console.error('There was a problem with the fetch operation:', error);
        });
}
*/

const form = document.getElementById('filter-form');
document.getElementById('apply-filters').addEventListener('click', refresh);
form.addEventListener('input', refresh);
form.addEventListener('change', refresh);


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
            refresh();
        });
    });
});


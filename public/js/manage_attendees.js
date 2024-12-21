/* Requests */
window.onload = function () {
    const requestList = document.getElementById('pending-requests');

    // Accept or reject request
    async function handleRequest(requestId, status) {
        try {
            const csrfToken = document.querySelector('meta[name="csrf-token"]').getAttribute('content');

            const response = await fetch(requestsRespondRoute, {
                method: 'PUT',
                headers: {
                    'X-CSRF-TOKEN': csrfToken,
                    'Content-Type': 'application/json',
                },
                body: JSON.stringify({
                    request_id: requestId,
                    status: status,
                }),
            });

            const responseData = await response.json();

            if (responseData.status === 'success') {
                window.location.reload();
            } else {
                console.error(responseData.message);
            }
        } catch (error) {
            console.error('Failed to update request.', error);
        }
    }

    // Event delegation for accept and reject buttons
    if (requestList) {
        requestList.addEventListener('click', function (e) {
            const target = e.target;
            if (target.classList.contains('accept-btn')) {
                const requestId = target.closest('tr').getAttribute('data-id');
                handleRequest(requestId, 'Accepted');
            } else if (target.classList.contains('reject-btn')) {
                const requestId = target.closest('tr').getAttribute('data-id');
                handleRequest(requestId, 'Declined');
            }
        });
    }
};
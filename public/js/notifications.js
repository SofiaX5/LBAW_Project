window.onload = function () {
    const inviteList = document.getElementById('pending-invites');

    // Fetch and display pending invites
    async function loadInvites() {
        try {
            const response = await fetch(routeInvitePending, {
                method: 'GET',
            });

            const invites = await response.json();

            inviteList.innerHTML = ''; // Clear the list
            if (invites.length === 0) {
                inviteList.innerHTML = '<p class="fs-4"> No pending invites </p>';
                return;
            }

            invites.forEach(invite => {
                const listItem = document.createElement('li');
                listItem.setAttribute('data-id', invite.invite_id);
                listItem.className = "invite d-flex justify-content-between align-items-center pt-2 pb-2 pl-5 pr-5";
                listItem.innerHTML = `
                    <a href="/events/${invite.event_id}">
                        <span id="invite-name" class="fs-4 p-4 medium"> ${invite.event_name} </span>
                    </a>
                        
                    <div class="d-flex gap-6 pt-3">
                        <button class="button reject-btn" title="Reject"> Reject ❌</button>
                        <button class="button accept-btn mr-2" title="Accept">Accept ✔</button>
                    </div>
                `;
                inviteList.appendChild(listItem);
            });
        } catch (error) {
            console.error('Failed to load invites.', error);
        }
    }

    // Make this message temporary
    function showMessage(message, success) {
        const messageContainer = document.createElement('div');
        messageContainer.className = 'alert';
        if (success) {
            messageContainer.classList.add('alert-success');
        }
        else {
            messageContainer.classList.add('alert-danger');
        }
        messageContainer.textContent = message;
        document.body.appendChild(messageContainer);

        // Remove the message after 3 seconds
        setTimeout(() => {
            messageContainer.remove();
        }, 3000);
    }

    // Accept or reject invite
    async function handleInvite(inviteId, status) {
        try {
            const csrfToken = document.querySelector('meta[name="csrf-token"]').getAttribute('content');

            const response = await fetch(routeInviteRespond, {
                method: 'PUT',
                headers: {
                    'X-CSRF-TOKEN': csrfToken,
                    'Content-Type': 'application/json',
                },
                body: JSON.stringify({
                    invite_id: inviteId,
                    status: status,
                }),
            });

            const responseData = await response.json();

            if (responseData.status === 'success') {
                const inviteElement = document.querySelector(`li[data-id="${inviteId}"]`);
                if (inviteElement) {
                    inviteElement.remove(); // Remove invite from the list
                }
                showMessage(responseData.message, true);
            } else {
                showMessage(responseData.message, false);
            }
        } catch (error) {
            console.error('Failed to update invite.', error);
        }
    }

    // Event delegation for accept and reject buttons
    if (inviteList) {
        inviteList.addEventListener('click', function (e) {
            const target = e.target;
            if (target.classList.contains('accept-btn')) {
                const inviteId = target.closest('li').getAttribute('data-id');
                handleInvite(inviteId, 'Accepted');
            } else if (target.classList.contains('reject-btn')) {
                const inviteId = target.closest('li').getAttribute('data-id');
                handleInvite(inviteId, 'Declined');
            }
        });

        // Load invites on page load
        loadInvites();
    }
};
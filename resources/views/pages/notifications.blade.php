@extends('layouts.app')

<head>
    <link href="{{ url('css/user.css') }}" rel="stylesheet">
</head>


@section('title', 'Notifications')

@section('content')

<section id="notifications">
    <div class="d-flex gap-6">
        <div class="container-content w-50 pr-6 mr-6 pl-6 ml-6">
            <h1 class="fs-2 fw-bold mb-4"> Your Event Notifications </h1>
            <div id="notifications-container" class="d-flex flex-column gap-6"> </div>
        </div>

        <div id="invite-container" class="container-content w-50 pr-6 mr-6 pl-6 ml-6">
            <h1 class="fs-2 fw-bold mb-4"> Your Pending Invites </h1>
            <ul id="pending-invites"></ul>
        </div>
    </div>
</section>

@endsection

@push('scripts')
    <script defer>
        /* Notifications */
        document.addEventListener("DOMContentLoaded", function () {
            fetch("{{ route('user.notifications') }}", {
                method: "GET",
                headers: {
                    "X-CSRF-TOKEN": document.querySelector('meta[name="csrf-token"]').getAttribute("content"),
                }
            })
            .then(response => response.json())
            .then(data => {
                const notificationContainer = document.getElementById("notifications-container");
                notificationContainer.innerHTML = "";

                data.forEach(notification => {
                    const dateTime = new Date(notification.date_time).toLocaleString().trim(); 
                    const [date, time] = dateTime.split(',');
                    const [hours, minutes] = time.split(':');
                    const time2 = `${hours}h${minutes}`;

                    const notificationElement = `
                        <div id="notification" class="d-flex justify-content-between align-items-center m-1 p-4 rounded">
                            <p class="fs-4"> ${notification.content}</p>

                            <div class="d-flex flex-column justify-content-center align-items-center">
                                <p class="fs-5"> ${date}</p>
                                <p class="fs-5"> ${time2}</p>
                            </div>
                        </div>
                    `;
                    notificationContainer.innerHTML += notificationElement;
                });
            })
            .catch(error => console.error("Error showing user notifications: ", error));
        });

        /* Invites */
        window.onload = function () {
            const inviteList = document.getElementById('pending-invites');

            // Fetch and display pending invites
            async function loadInvites() {
                try {
                    const response = await fetch("{{ route('invites.get_pending') }}", {
                        method: 'GET',
                    });

                    const invites = await response.json();

                    inviteList.innerHTML = ''; // Clear the list
                    if (invites.length === 0) {
                        inviteList.innerHTML = '<li class="fs-4">No pending invites</li>';
                        return;
                    }

                    invites.forEach(invite => {
                        const listItem = document.createElement('li');
                        listItem.setAttribute('data-id', invite.invite_id);
                        listItem.innerHTML = `
                            <span class="fs-4 m-6"> ${invite.event_name} </span>
                            <button class="button accept-btn mr-2" title="Accept">Accept ✔</button>
                            <button class="button reject-btn" title="Reject"> Reject ❌</button>
                        `;
                        inviteList.appendChild(listItem);
                    });
                } catch (error) {
                    console.error('Failed to load invites.', error);
                }
            }

            // Accept or reject invite
            async function handleInvite(inviteId, status) {
                try {
                    const csrfToken = document.querySelector('meta[name="csrf-token"]').getAttribute('content');

                    const response = await fetch("{{ route('invites.respond') }}", {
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
                    } else {
                        console.error(responseData.message);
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
    </script>
@endpush
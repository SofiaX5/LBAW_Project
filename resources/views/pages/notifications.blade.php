@extends('layouts.app')

<head>
    <link href="{{ url('css/user.css') }}" rel="stylesheet">
</head>


@section('title', 'Notifications')

@section('content')

<section id="notifications">
    <div class="d-flex gap-6">
        <div class="container-content w-50 pr-6 mr-6 pl-6 ml-6">
            <h1 class="fs-2 fw-bold mb-4"> Your Notifications </h1>
            @if ($notifications->isEmpty())
                <p class="fs-4 ml-3"> No notifications </p>
            @else
                <div id="notifications-container" class="d-flex flex-column gap-6 m-2">
                    @foreach ($notifications as $notification)
                        @include('partials.notification', ['notification' => $notification])
                    @endforeach
                </div>
            @endif
        </div>

        <div id="invite-container" class="container-content w-50 pr-6 mr-6 pl-6 ml-6">
            <h1 class="fs-2 fw-bold mb-4"> Your Pending Invites </h1>
            <div id="pending-invites" class="d-flex flex-column gap-6 m-2"> </div>
        </div>
    </div>
</section>

@endsection

@push('scripts')
    <script defer>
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
                        inviteList.innerHTML = '<p class="fs-4"> No pending invites </p>';
                        return;
                    }

                    invites.forEach(invite => {
                        const listItem = document.createElement('div');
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
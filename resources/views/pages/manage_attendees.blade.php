@extends('layouts.app')

<head>
    <link href="{{ url('css/event.css') }}" rel="stylesheet">
</head>

@section('title', '{{ $event->name }} - Manage attendees')

@section('content')

@php
$is_old = (new \DateTime()) > $event->date_time;
@endphp

<section id="attendee_table">
    <div class="events-container p-5">
        <h1 class="fs-1 fw-bold mb-6"> Attendees </h1>

        @if (count($attendees) > 0)
            <table class="table table-striped">
                <thead>
                    <tr>
                        <th></th>
                        <th>Name</th>
                        <th>Username</th>
                        <th>Email</th>
                        <th></th>
                    </tr>
                </thead>
                <tbody>
                    @foreach ($attendees as $attendee)
                        <tr>
                            <td class="fs-4 p-3">
                                @if (empty($attendee->image->url))
                                    <img class="profile-img-big" width="70" height="70" src="/icons/profile.png" alt="Profile Image">
                                @else
                                    <img class="profile-img-big custom-img-big" width="70" height="70" src="{{ asset('storage/' . $attendee->image->url) }}" alt="Profile Image">
                                @endif
                            </td>
                            <td>{{ $attendee->name }}</td>
                            <td>{{ $attendee->username }}</td>
                            <td>{{ $attendee->email }}</td>
                            <td>
                                <div class="d-flex gap-6">
                                    <a href="{{ route('users.show', $attendee->id) }}" class="button"> View profile </a>
                                    @if($is_old)
                                        <div class="contextual-help-parent">
                                            <a href="#" class="button contextual-help-subject d-flex">
                                                Remove
                                                <svg class="w-[35px] h-[35px] ml-2 text-gray-800 dark:text-white" aria-hidden="true" xmlns="http://www.w3.org/2000/svg" width="24" height="24" fill="none" viewBox="0 0 24 24">
                                                    <path stroke="white" stroke-linecap="round" stroke-linejoin="round" stroke-width="1.5" d="M5 7h14m-9 3v8m4-8v8M10 3h4a1 1 0 0 1 1 1v3H9V4a1 1 0 0 1 1-1ZM6 7h12v13a1 1 0 0 1-1 1H7a1 1 0 0 1-1-1V7Z"/>
                                                </svg>
                                            </a>
                                            <div class="contextual-help"><p>This event has already ended.</p><p>You can no longer remove an attendee</p></div>
                                        </div>
                                    @else
                                        <form action="{{ route('events.manage_attendees.remove', ['id' => $event->id, 'attendee_id' => $attendee->id]) }}" method="GET" onsubmit="return confirm('Are you sure you want to remove this attendee?')">
                                            {{ csrf_field() }}
                                            <button type="submit" class="button d-flex">
                                                Remove
                                                <svg class="w-[35px] h-[35px] ml-2 text-gray-800 dark:text-white" aria-hidden="true" xmlns="http://www.w3.org/2000/svg" width="24" height="24" fill="none" viewBox="0 0 24 24">
                                                    <path stroke="white" stroke-linecap="round" stroke-linejoin="round" stroke-width="1.5" d="M5 7h14m-9 3v8m4-8v8M10 3h4a1 1 0 0 1 1 1v3H9V4a1 1 0 0 1 1-1ZM6 7h12v13a1 1 0 0 1-1 1H7a1 1 0 0 1-1-1V7Z"/>
                                                </svg>
                                            </button>
                                        </form>
                                    @endif
                                </div>
                            </td>
                        </tr>
                    @endforeach
                </tbody>
            </table>
        @else
            <p class="fs-4">Your event has no attendees.</p>
        @endif
    </div>
    @if($event->private)
        <br><br>
        <div class="events-container p-5">
            <h1 class="fs-1 fw-bold mb-6"> Requests </h1>
            <table class="table table-striped">
                <thead>
                    <tr>
                        <th></th>
                        <th>Name</th>
                        <th>Username</th>
                        <th>Email</th>
                        <th></th>
                    </tr>
                </thead>
                <tbody id="pending-requests">
                    
                </tbody>
            </table>
        </div>
    @endif
</section>

@endsection

@push('scripts')
    <script defer>
        /* Requests */
        window.onload = function () {
            const requestList = document.getElementById('pending-requests');

            // Fetch and display pending requests
            async function loadRequests() {
                try {
                    const response = await fetch("{{ route('requests.get_pending', ['id' => $event->id]) }}", {
                        method: 'GET',
                    });

                    const requests = await response.json();

                    requestList.innerHTML = ''; // Clear the list
                    if (requests.length === 0) {
                        const temp = requestList.closest('table');
                        const message = document.createElement('p');
                        message.classList.add('fs-4');
                        message.textContent = 'Your event has no pending participation requests.';
                        temp.parentNode.appendChild(message);
                        temp.remove();
                        return;
                    }

                    requests.forEach(request => {
                        console.log(request.id);
                        const listItem = document.createElement('tr');
                        const userRoute = "{{ route('users.show', ':id') }}";
                        listItem.setAttribute('data-id', request.request_id);
                        listItem.innerHTML =`
                            <td class="fs-4 p-3">
                                @if (empty(` + request.image_url  + `))
                                    <img class="profile-img-big" width="70" height="70" src="/icons/profile.png" alt="Profile Image">
                                @else
                                    <img class="profile-img-big custom-img-big" width="70" height="70" src="{{ asset('storage/' . ` + request.image_url + ` ) }}" alt="Profile Image">
                                @endif
                            </td>
                            <td>` + request.name + ` </td>
                            <td> ` + request.username + `</td>
                            <td> ` + request.email + `</td>
                            <td>
                                <div class="d-flex gap-6">
                                    <a href=${userRoute.replace(':id', request.id)} class="button"> View profile </a>
                                    <button class="button reject-btn" title="Reject"> Reject ❌ </button>
                                    <button class="button accept-btn mr-2" title="Accept"> Accept ✔ </button>
                                </div>
                            </td>
                        `;
                        requestList.appendChild(listItem);
                    });
                } catch (error) {
                    console.error('Failed to load requests.', error);
                }
            }

            // Accept or reject request
            async function handleRequest(requestId, status) {
                try {
                    const csrfToken = document.querySelector('meta[name="csrf-token"]').getAttribute('content');

                    const response = await fetch("{{ route('requests.respond') }}", {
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

                // Load requests on page load
                loadRequests();
            }
        };
    </script>
@endpush

@extends('layouts.app')

@section('title', '{{ $event->name }} - Manage attendees')

@section('content')

<div id="attendee_table">

    <h2> Want to invite more people? <br> Enter the username of who you want to invite: </h2>
    <div id="inviteField">
        <input type="text" id="usernameField" placeholder="Enter username">
        <p id="inviteMessage"></p>
        <button id="sendInviteButton" class="button"> Invite </button>
    </div>
    
    <h1>Attendees</h1>

    @if (count($attendees) > 0)
        <table class="table table-striped">
            <thead>
                <tr>
                    {{-- Missing profile picture --}}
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
                        <td><img class="profile-picture" src="/images/{{ $attendee->image?->url }}" alt="Profile Picture" width="50" height="50"></td>
                        <td>{{ $attendee->name }}</td>
                        <td>{{ $attendee->username }}</td>
                        <td>{{ $attendee->email }}</td>
                        <td>
                            <a href="{{ route('profile', $attendee->id) }}" class="button">See</a>
                            <form action="{{ route('events.manage_attendees.remove', ['id' => $event->id, 'attendee_id' => $attendee->id]) }}" method="GET" onsubmit="return confirm('Are you sure you want to remove this attendee?')">
                                {{ csrf_field() }}
                                <button type="submit" class="button">
                                    <svg class="w-[35px] h-[35px] text-gray-800 dark:text-white" aria-hidden="true" xmlns="http://www.w3.org/2000/svg" width="24" height="24" fill="none" viewBox="0 0 24 24">
                                        <path stroke="currentColor" stroke-linecap="round" stroke-linejoin="round" stroke-width="1.5" d="M5 7h14m-9 3v8m4-8v8M10 3h4a1 1 0 0 1 1 1v3H9V4a1 1 0 0 1 1-1ZM6 7h12v13a1 1 0 0 1-1 1H7a1 1 0 0 1-1-1V7Z"/>
                                    </svg>
                                </button>
                            </form>
                        </td>
                    </tr>
                @endforeach
            </tbody>
        </table>
    @else
        <p>Your event has no attendees.</p>
    @endif
</div>

@endsection

@push('scripts')
    <script defer>
        $(document).ready(function () {
            const inviteUserButton = $('#inviteUserButton');
            const sendInviteButton = $('#sendInviteButton');
            const usernameField = $('#usernameField');
            const inviteMessage = $('#inviteMessage');

            // Send invite when clicking the button
            sendInviteButton.on('click', function () {
                const username = usernameField.val().trim();
                if (!username) {
                    inviteMessage.text('Please enter a username.').css('color', 'red');
                    return;
                }

                $.ajax({
                    url: "{{ route('invites.send') }}", // Define this route in your web.php
                    method: 'POST',
                    headers: {
                        'X-CSRF-TOKEN': $('meta[name="csrf-token"]').attr('content'),
                    },
                    data: {
                        username: username,
                        event_id: {{ $event->id }},
                    },
                    success: function (response) {
                        if (response.status === 'success') {
                            inviteMessage.text(response.message).css('color', 'green');
                        } else if (response.status === 'error') {
                            inviteMessage.text(response.message).css('color', 'red');
                        }
                    },
                    error: function (xhr) {
                        console.error(xhr.responseText);
                        const errorResponse = xhr.responseJSON;
                        if (errorResponse && errorResponse.message) {
                            inviteMessage.text(errorResponse.message).css('color', 'red');
                        } else {
                            inviteMessage.text('An error occurred. Please try again later.').css('color', 'red');
                        }
                    },
                });
            });
        });
    </script>
@endpush
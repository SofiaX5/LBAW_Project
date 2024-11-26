@if (Auth::guard('admin')->check())
    @php $layout = 'layouts.admin'; @endphp
@else
    @php $layout = 'layouts.app'; @endphp
@endif

@extends($layout)

<head>
    <link href="{{ url('css/profile.css') }}" rel="stylesheet">
</head>

@section('title', 'Profile')

@section('content')

<section id="profile">
    <div id="profile-container">

        @if (empty($user->image->url))
            <img src="/icons/profile.png" alt="Profile Image">
        @else
            <img src="{{ asset('storage/' . $user->image->url) }}" alt="Profile Image">
        @endif

        <div id="profile-info">
            <h1>{{ $user->name }}</h1>
            <p> <span class="title"> Username: </span> {{ $user->username }}</p>
            <p> <span class="title"> Email:</span>  {{ $user->email }}</p>
        </div>

        <div id="profile-buttons">
            @if (Auth::check() && (Auth::user()->id == $user->id) && !Auth::guard('admin')->check())
                <a class="button" href="{{ route('users.profile.edit', ['id' => $user->id]) }}"> Edit profile </a> 
                <a class="button" href="{{ url('/logout') }}"> Logout </a> 
                <form action="{{ route('users.destroy', ['id' => $user->id]) }}" method="POST" onsubmit="return confirm('Are you sure you want to delete your account?')">
                    @csrf
                    @method('DELETE')
                    <button type="submit" class="button"> Delete </button>
                </form>
            @endif
        </div>
    </div>

    @if (Auth::check() && (Auth::user()->id == $user->id) && !Auth::guard('admin')->check())
        <div id="invite-list">
            <h3>Your Pending Invites</h3>
            <ul id="pending-invites"></ul>
        </div>
    @endif
</section>

@endsection

@push('scripts')
    <script defer>
        $(document).ready(function () {
            const inviteList = $('#pending-invites');

            // Fetch and display pending invites
            function loadInvites() {
                $.ajax({
                    url: "{{ route('invites.get_pending') }}",
                    method: 'GET',
                    success: function (invites) {
                        inviteList.empty(); // Clear the list
                        if (invites.length === 0) {
                            inviteList.append('<li>No pending invites</li>');
                            return;
                        }

                        invites.forEach(invite => {
                            const listItem = $(`
                                <li data-id="${invite.invite_id}">
                                    <span>${invite.event_name}</span>
                                    <button class="button accept-btn" title="Accept">✔️</button>
                                    <button class="button reject-btn" title="Reject">❌</button>
                                </li>
                            `);
                            inviteList.append(listItem);
                        });
                    },
                    error: function () {
                        console.error('Failed to load invites.');
                    },
                });
            }

            // Accept or reject invite
            function handleInvite(inviteId, status) {
                $.ajax({
                    url: "{{ route('invites.respond') }}",
                    method: 'PUT',
                    headers: {
                        'X-CSRF-TOKEN': $('meta[name="csrf-token"]').attr('content'),
                    },
                    data: {
                        invite_id: inviteId,
                        status: status,
                    },
                    success: function (response) {
                        if (response.status === 'success') {
                            $(`li[data-id="${inviteId}"]`).remove(); // Remove invite from the list
                        } else {
                            console.error(response.message);
                        }
                    },
                    error: function () {
                        console.error('Failed to update invite.');
                    },
                });
            }

            // Event listeners for accept and reject buttons
            inviteList.on('click', '.accept-btn', function () {
                const inviteId = $(this).closest('li').data('id');
                handleInvite(inviteId, 'Accepted');
            });

            inviteList.on('click', '.reject-btn', function () {
                const inviteId = $(this).closest('li').data('id');
                handleInvite(inviteId, 'Declined');
            });

            // Load invites on page load
            loadInvites();
        });
    </script>
@endpush

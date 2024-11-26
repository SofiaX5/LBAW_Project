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
                        inviteList.innerHTML = '<li>No pending invites</li>';
                        return;
                    }

                    invites.forEach(invite => {
                        const listItem = document.createElement('li');
                        listItem.setAttribute('data-id', invite.invite_id);
                        listItem.innerHTML = `
                            <span>${invite.event_name}</span>
                            <button class="button accept-btn" title="Accept">✔️</button>
                            <button class="button reject-btn" title="Reject">❌</button>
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

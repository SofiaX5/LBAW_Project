@if (Auth::guard('admin')->check())
    @php $layout = 'layouts.admin'; @endphp
@else
    @php $layout = 'layouts.app'; @endphp
@endif

@extends($layout)

<head>
    <link href="{{ url('css/user.css') }}" rel="stylesheet">
</head>

@section('title', 'Profile')

@section('content')

@if ($error)
    <div class="d-grid place-items-center">
        <div class="container-content d-flex w-50 h-100 text-center align-items-center justify-content-center">
            <div class="m-auto">
                <h2 class="display-5">This user doesn't exist.</h2>
            </div>
        </div>
    </div>

@else
    <section id="profile" class="d-grid place-items-center gap-6">
        <div id="profile-container" class="container-content d-flex flex-lg-row flex-md-column flex-sm-column flex-column align-items-start justify-content-around gap-6">
            @if (empty($user->image->url))
                <img class="w-[150px] h-[150px]" src="/icons/profile.png" alt="Profile Image">
            @else
                <img class="w-[150px] h-[150px]" src="{{ asset('profile_images/' . $user->image->url) }}" alt="Profile Image">
            @endif

            <div id="profile-info">
                <h1>{{ $user->name }}</h1>
                <p> <span class="title"> Username: </span> {{ $user->username }}</p>
                @if (Auth::check() && (Auth::user()->id == $user->id) || Auth::guard('admin')->check())
                    <p> <span class="title"> Email:</span>  {{ $user->email }}</p>
                @endif
            </div>

            <div id="profile-buttons" class="d-flex flex-column">
                @if (Auth::check() && (Auth::user()->id == $user->id) && !Auth::guard('admin')->check())
                    <div class="d-flex">
                        <a class="button ml-2 mr-2" href="{{ route('users.profile.edit', ['id' => $user->id]) }}"> Edit profile </a> 
                        <a class="button ml-2 mr-2" href="{{ url('/logout') }}"> Logout </a> 
                    </div>
                    
                    <div class="d-flex justify-content-center mt-1">
                        <form action="{{ route('users.destroy', ['id' => $user->id]) }}" method="POST" onsubmit="return confirm('Are you sure you want to delete your account?')">
                            @csrf
                            @method('DELETE')
                            <button id="delete-button" class="button ml-2 mr-2" type="submit"> Delete account </button>
                        </form>
                    </div>
                @endif
            </div>
        </div>

        @if (Auth::check() && (Auth::user()->id == $user->id) && !Auth::guard('admin')->check())
            <div id="invite-container" class="container-content">
                <h1 class="fs-1 fw-bold mb-4"> Your Pending Invites </h1>
                <ul id="pending-invites"></ul>
            </div>
        @endif
    </section>
@endif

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
                        inviteList.innerHTML = '<li class="fs-4">No pending invites</li>';
                        return;
                    }

                    invites.forEach(invite => {
                        const listItem = document.createElement('li');
                        listItem.setAttribute('data-id', invite.invite_id);
                        listItem.innerHTML = `
                            <span class="fs-4 mr-6"> ${invite.event_name} </span>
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

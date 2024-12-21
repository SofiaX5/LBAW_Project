@extends('layouts.app')

<head>
    <link href="{{ url('css/user.css') }}" rel="stylesheet">
    <script>
        const routeInvitePending = "{{ route('invites.get_pending') }}"
        const routeInviteRespond = "{{ route('invites.respond') }}"
    </script>
    <script src="{{ asset('js/notifications.js') }}" defer ></script>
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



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
                <a class="button" href="{{ route('editProfile', ['id' => $user->id]) }}"> Edit profile </a> 
                <a class="button" href="{{ url('/logout') }}"> Logout </a> 
                <form action="{{ route('deleteUser', ['id' => $user->id]) }}" method="POST" onsubmit="return confirm('Are you sure you want to delete your account?')">
                    @csrf
                    @method('DELETE')
                    <button type="submit" class="button"> Delete </button>
                </form>
            @endif
        </div>
    </div>

    <div id="invitesSection">
        <h3>Your Invites</h3>
        <ul id="inviteList"></ul>
    </div>
</section>

@endsection
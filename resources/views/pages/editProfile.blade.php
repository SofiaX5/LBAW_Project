@if (Auth::guard('admin')->check())
    @php $layout = 'layouts.admin'; @endphp
@else
    @php $layout = 'layouts.app'; @endphp
@endif

@extends($layout)

<head>
    <link href="{{ url('css/profile.css') }}" rel="stylesheet">
</head>

@section('title', 'User')

@section('content')

<section id="profile">
    <div id="profile-edit-container">
        <h1>Edit Profile</h1>

        @if (empty($user->image->url))
            <img src="/icons/profile.png" alt="Profile Image">
        @else
            <img class="profile-img" src="{{ asset('storage/' . $user->image->url) }}" alt="Profile Image">
        @endif

        @if (Auth::guard('admin')->check())
        <form method="POST" action="{{ route('admin.users.update', ['id' => $user->id]) }}">
        @else
        <form method="POST" action="{{ route('users.profile.update', ['id' => $user->id]) }}" enctype="multipart/form-data">
        @endif
            {{ csrf_field() }}
            <input type="hidden" name="_method" value="PUT">

            <div class="form-group">
                <label for="name"> Name </label>
                <input type="text" name="name" id="name" value="{{ old('name', $user->name) }}" required>
            </div>

            <div class="form-group">
                <label for="username"> Username </label>
                <input type="text" name="username" id="username" value="{{ old('username', $user->username) }}" required>
            </div>

            <div class="form-group">
                <label for="email"> Email </label>
                <input type="text" name="email" id="email" value="{{ old('email', $user->email) }}" required>
            </div>

            <div class="form-group">
                <label for="new-password"> New Password </label>
                <input type="password" name="new-password" id="new-password">
            </div>

            <div class="form-group">
                <label for="profile_image" class="form-label"> Update Profile Image </label>
                <input type="file" name="profile_image" id="profile_image" class="form-control">
            </div>

            <button type="submit" class="button"> Save changes </button>
        </form>
    </div>
</section>

@endsection
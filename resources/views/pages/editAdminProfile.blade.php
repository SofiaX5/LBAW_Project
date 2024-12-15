@extends('layouts.admin')

@section('title', 'Admin')

<head>
    <link href="{{ url('css/user.css') }}" rel="stylesheet">
</head>

@section('content')

<section id="profile">
    <div id="profile-edit-container">
        <h1>Edit Profile</h1>

        @if (empty($user->image->url))
            <img src="/icons/profile.png" alt="Profile Image">
        @else
            <img class="profile-img" src="{{ asset('storage/' . $user->image->url) }}" alt="Profile Image">
        @endif

        <form method="POST" action="{{ route('admin.profile.update', ['id' => $admin->id]) }}" enctype="multipart/form-data">
            {{ csrf_field() }}
            <input type="hidden" name="_method" value="PUT">

            <div class="form-group">
                <label for="name"> Name </label>
                <input type="text" name="name" id="name" placeholder="Name" value="{{ old('name', $admin->name) }}" required>
                @if ($errors->has('name'))
                    <span class="error">
                        {{ $errors->first('name') }}
                    </span>
                @endif
            </div>

            <div class="form-group">
                <label for="username"> Username </label>
                <input type="text" name="username" id="username" placeholder="Username" value="{{ old('username', $admin->username) }}" required>
                @if ($errors->has('username'))
                    <span class="error">
                        {{ $errors->first('username') }}
                    </span>
                @endif
            </div>

            <div class="form-group">
                <label for="email"> Email </label>
                <input type="text" name="email" id="email" placeholder="Email" value="{{ old('email', $admin->email) }}" required>
                @if ($errors->has('email'))
                    <span class="error">
                        {{ $errors->first('email') }}
                    </span>
                @endif
            </div>

            <div class="form-group">
                <label for="new-password"> New Password </label>
                <input type="password" name="new-password" placeholder="New password" id="new-password">
                @if ($errors->has('new-password'))
                    <span class="error">
                        {{ $errors->first('new-password') }}
                    </span>
                @endif
            </div>

            <button type="submit" class="button"> Save changes </button>
        </form>
    </div>
</section>

@endsection
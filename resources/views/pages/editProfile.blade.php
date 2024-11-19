@extends('layouts.app')

@section('title', 'User')

@section('content')

<section id="profile">
    <div id="profile-edit-container">
        <h1>Edit Profile</h1>

        <img src="{{ asset('images/profile-icon.png') }}" alt="Profile Image">

        <form method="POST" action="{{ route('login') }}">
            {{ csrf_field() }}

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
                <label for="password"> Password </label>
                <input type="text" name="password" id="password" required>
            </div>

            <button type="submit" class="button"> Save changes </button>
        </form>
    </div>
</section>

@endsection
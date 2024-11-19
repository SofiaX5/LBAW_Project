@extends('layouts.app')

@section('title', 'User')

@section('content')

<section id="profile">
    <div id="profile-container">

        <img src="{{ asset('images/profile-icon.png') }}" alt="Profile Image">

        <div id="profile-info">
            <h1>{{ $user->name }}</h1>
            <p> <span class="title"> Username: </span> {{ $user->email }}</p>
            <p> <span class="title"> Email:</span>  {{ $user->email }}</p>
        </div>

        <div id="profile-buttons">
            @if (Auth::check())
                <a class="button" href=""> Edit profile </a> 
                <a class="button" href="{{ url('/logout') }}"> Logout </a> 
            @endif
        </div>
    </div>

    <!--
    <div id="profile-edit-container">
        <h1>Edit Profile</h1>

        <img src="{{ asset('images/profile-icon.png') }}" alt="Profile Image">

        <form action="" method="POST">
            @csrf

            <div class="form-group">
                <label for="name"> Name </label>
                <input type="text" name="name" id="name" value="{{ old('name', $user->name) }}" required>
            </div>

            <div class="form-group">
                <label for="email"> Email </label>
                <input type="text" name="email" id="email" value="{{ old('email', $user->email) }}" required>
            </div>

            <button type="submit" class="button"> Save changes </button>
        </form>
    </div>
    -->
</section>

@endsection
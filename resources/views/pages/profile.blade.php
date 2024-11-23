@extends('layouts.app')

<head>
    <link href="{{ url('css/profile.css') }}" rel="stylesheet">
</head>

@section('title', 'Profile')

@section('content')

<section id="profile">
    <div id="profile-container">

        <img src="/images/profile-icon.png" alt="Profile Image">

        <div id="profile-info">
            <h1>{{ $user->name }}</h1>
            <p> <span class="title"> Username: </span> {{ $user->username }}</p>
            <p> <span class="title"> Email:</span>  {{ $user->email }}</p>
        </div>

        <div id="profile-buttons">
            @if (Auth::check())
                <a class="button" href="{{ route('editProfile', ['id' => Auth::user()->id]) }}"> Edit profile </a> 
                <a class="button" href="{{ url('/logout') }}"> Logout </a> 
            @endif
        </div>
    </div>
</section>

@endsection
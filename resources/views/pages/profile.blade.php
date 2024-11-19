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
                <a class="button" href="{{ route('editProfile', ['id' => Auth::user()->id]) }}"> Edit profile </a> 
                <a class="button" href="{{ url('/logout') }}"> Logout </a> 
            @endif
        </div>
    </div>
</section>

@endsection
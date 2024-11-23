@extends('layouts.app')

@section('title', 'Admin')

@section('content')

<section id="profile">
    <div id="profile-container">

        <img src="/images/profile-icon.png" alt="Profile Image">

        <div id="profile-info">
            <h1>{{ $admin->name }}</h1>
            <p> <span class="title"> Username: </span> {{ $admin->email }}</p>
            <p> <span class="title"> Email:</span>  {{ $admin->email }}</p>
        </div>  
        <div id="profile-buttons">
            @if (Auth::guard('admin')->check())
                <a class="button" href="{{ route('admin_profile', ['id' => Auth::guard('admin')->user()->id]) }}"> Edit profile </a> 
                <a class="button" href="{{ url('/logout') }}"> Logout </a> 
            @endif      
        </div>
    </div>
</section>

@endsection
@extends('layouts.admin')

@section('title', 'Admin')

<head>
    <link href="{{ url('css/profile.css') }}" rel="stylesheet">
</head>

@section('content')

<section id="profile" class="d-grid place-items-center gap-6">
    <div id="profile-container" class="container-content w-75 d-flex flex-lg-row flex-md-column flex-sm-column flex-column align-items-start justify-content-around gap-6">

        @if (empty($user->image->url))
            <img class="w-[150px] h-[150px]" src="/icons/profile.png" alt="Profile Image">
        @else
            <img class="w-[150px] h-[150px]" src="{{ asset('storage/' . $admin->image->url) }}" alt="Profile Image">
        @endif

        <div id="profile-info">
            <h1>{{ $admin->name }}</h1>
            <p> <span class="title"> Username: </span> {{ $admin->username }}</p>
            <p> <span class="title"> Email:</span>  {{ $admin->email }}</p>
        </div>  
        <div id="profile-buttons" class="d-flex flex-column align-items-center justify-content-center">
            @if (Auth::guard('admin')->check())
            <a class="button" href="{{ route('admin.profile.edit', ['id' => Auth::guard('admin')->user()->id]) }}"> Edit profile </a> 
            <a class="button" href="{{ route('logout') }}"> Logout </a> 
            @endif      
        </div>
        <a href="{{route('admin.users.index')}}" class="button">Users</a>
        <a href="{{route('admin.events.index')}}" class="button">Events</a>
        <a href="" class="button">Reports</a>

    </div>
</section>

@endsection
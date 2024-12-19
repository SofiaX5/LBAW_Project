@extends('layouts.admin')

@section('title', 'Admin')

<head>
    <link href="{{ url('css/user.css') }}" rel="stylesheet">
</head>

@section('content')

@if (session('error'))
    <div class="alert alert-danger">
        {{ session('error') }}
    </div>
@endif
@if (session('success'))
    <div class="alert alert-success">
        {{ session('success') }}   
    </div>
@endif

<section id="profile" class="d-grid place-items-center gap-6">
    <div id="profile-container" class="container-content d-flex flex-lg-row flex-md-column flex-sm-column flex-column align-items-start justify-content-around gap-6">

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

        <div id="profile-buttons" class="d-flex flex-column">
            @if (Auth::guard('admin')->check())
                <div class="d-flex">
                    {{-- @cannot('edit', $admin) --}}
                    @if (Auth::guard('admin')->id() == $admin->id)
                    <a class="button ml-2 mr-2" href="{{ route('admin.profile.edit', ['id' => $admin->id]) }}"> Edit profile </a> 
                    <a class="button ml-2 mr-2" href="{{ route('logout') }}"> Logout </a>
                    @endif
                    {{-- @endcan --}}
                </div>
            @endif
        </div>
    </div>
</section>



@endsection
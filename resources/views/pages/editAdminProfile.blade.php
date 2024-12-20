@extends('layouts.admin')

@section('title', 'Admin')

<head>
    <link href="{{ url('css/user.css') }}" rel="stylesheet">
</head>

@section('content')

<section id="profile-edit" class="d-flex justify-content-center">
    <div id="profile-edit-container" class="container-content w-75">
        <form method="POST" action="{{ route('admin.profile.update', ['id' => $admin->id]) }}" enctype="multipart/form-data">
            {{ csrf_field() }}
            <input type="hidden" name="_method" value="PUT">

            <h1 id="title-profile" class="fw-bold mb-4"> Edit Profile</h1>
            <div class="d-flex justify-content-evenly flex-md-row flex-sm-column flex-column gap-6 mt-6">
                <img id="image-profile" class="mt-6 pt-6" src="/icons/profile.png" alt="Profile Image">
            
                <div  class="content-forms">
                    <div class="form-group">
                        <label for="name"> Name </label>
                        <input type="text" name="name" id="name" value="{{ old('name', $admin->name) }} " placeholder="Name" required>
                        @if ($errors->has('name'))
                        <span class="error">
                            {{ $errors->first('name') }}
                        </span>
                        @endif
                    </div>

                    <div class="form-group">
                        <label for="username"> Username </label>
                        <input type="text" name="username" id="username" value="{{ old('username', $admin->username) }}" placeholder="Username" required>
                        @if ($errors->has('username'))
                        <span class="error">
                            {{ $errors->first('username') }}
                        </span>
                        @endif
                    </div>

                    <div class="form-group">
                        <label for="email"> Email </label>
                        <input type="text" name="email" id="email" value="{{ old('email', $admin->email) }}" placeholder="Email" required>
                        @if ($errors->has('email'))
                        <span class="error">
                            {{ $errors->first('email') }}
                        </span>
                        @endif
                    </div>

                    <div class="form-group">
                        <label for="new-password"> New Password </label>
                        <input type="password" name="new-password" id="new-password" placeholder="New password">
                        @if ($errors->has('new-password'))
                        <span class="error">
                            {{ $errors->first('new-password') }}
                        </span>
                        @endif
                    </div>

                    <div class="d-flex justify-content-center mt-6">
                        <button type="submit" class="button"> Save changes </button>
                    </div>
                </div>
            </div>
        </form>
    </div>
</section>
@endsection
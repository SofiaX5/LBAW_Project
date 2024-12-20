@extends('layouts.admin')

<head>
    <link href="{{ url('css/user.css') }}" rel="stylesheet">
</head>

@section('content')
<section id="create-profile-admin" class="d-flex justify-content-center">
    <div class="container-content w-75">
        <form class="form-box p-6" method="POST" action="{{ route('admin.users.store') }}">
            {{ csrf_field() }}
            <h1 id="title-profile" class="fw-bold mb-6 pb-3"> Create a new user </h1>

            <div class="form-group">
                <label for="name">Name</label>
                <input id="name" type="text" name="name" value="{{ old('name') }}" placeholder="Name" required autofocus>
                @if ($errors->has('name'))
                <span class="error">
                    {{ $errors->first('name') }}
                </span>
                @endif
            </div>

            <div class="form-group">
                <label for="email">E-mail</label>
                <input id="email" type="email" name="email" value="{{ old('email') }}" placeholder="Email" required autofocus>
                @if ($errors->has('email'))
                    <span class="error">
                    {{ $errors->first('email') }}
                    </span>
                @endif
            </div>

            <div class="form-group">
                <label for="username" >Username</label>
                <input id="username" type="text" name="username" value="{{ old('username') }}"  placeholder="Username" required>
                @if ($errors->has('username'))
                    <span class="error">
                        {{ $errors->first('username') }}
                    </span>
                @endif
            </div>

            <div class="form-group">
                <label for="password">Password</label>
                <input id="password" type="password" name="password" placeholder="Password" required>
                @if ($errors->has('password'))
                <span class="error">
                    {{ $errors->first('password') }}
                </span>
                @endif
            </div>

            <div class="form-group">
                <label for="password-confirm">Confirm Password</label>
                <input id="password-confirm" type="password" name="password_confirmation" placeholder="Password" required>
            </div>

            <div class="d-flex justify-content-center">
            <button class="button auth-button mt-3 w-[150px]" type="submit"> Create </button>
        </form>
    </div>
</section>
@endsection
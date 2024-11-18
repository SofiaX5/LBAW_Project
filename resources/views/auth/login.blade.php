@extends('layouts.app')
<head>
    <link href="{{ url('css/auth.css') }}" rel="stylesheet">
</head>
@section('content')
    <form class = "login-box" method="POST" action="{{ route('login.action') }}">
        {{ csrf_field() }}
        <h1>GatherGo</h1>
        <label for="email">E-mail</label>
        <input id="email" type="email" name="email" value="{{ old('email') }}" required autofocus>
        @if ($errors->has('email'))
            <span class="error">
            {{ $errors->first('email') }}
            </span>
        @endif

        <label for="username" >Username</label>
        <input id="username" type="username" name="username" required>
        @if ($errors->has('username'))
            <span class="error">
                {{ $errors->first('username') }}
            </span>
        @endif
        
        <label for="password" >Password</label>
        <input id="password" type="password" name="password" required>
        @if ($errors->has('password'))
            <span class="error">
                {{ $errors->first('password') }}
            </span>
        @endif
        
        <div class="log-rem">
            <div ontouchstart="" class="login-button">
                <button type="submit" style="display:none">
                    Login
                </button>
                <div class="button">
                    <a href="#">LogIn</a>
                </div>
            </div>
            <label for="remember" class="remember-btn">
            <span class="btn"></span>
            Remember Me
            <input type="checkbox" name="remember" id="remember" class="hidden-checkbox" {{ old('remember') ? 'checked' : '' }}>

        </label>
        </div>
        
    
        <a class="register-button" href="{{ route('register.form') }}">Register</a>
        @if (session('success'))
            <p class="success">
                {{ session('success') }}
            </p>
        @endif
    </form>
@endsection
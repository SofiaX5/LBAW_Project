@extends('layouts.auth')

@section('content')
    <div class="form-container">
        <h1> Login </h1>

        <form class = "form-box" method="POST" action="{{ route('login.action') }}">
            {{ csrf_field() }}

            <div class="form-group">
                <div class="form-input">
                    <img src="/icons/user.png" alt="Profile Icon">
                    <input id="login" type="text" name="login" placeholder="Email or Username" value="{{ old('login') }}" required autofocus>
                </div>
                @if ($errors->has('login'))
                    <span class="error">
                    {{ $errors->first('login') }}
                    </span>
                @endif
            </div>

            <div class="form-group">
                <div class="form-input">
                    <img src="/icons/password.png" alt="Profile Icon">
                    <input id="password" type="password" name="password" placeholder="Password" required>
                </div>
                @if ($errors->has('password'))
                    <span class="error">
                        {{ $errors->first('password') }}
                    </span>
                @endif
            </div>

            <div class="check-group">
                <div id="remember-container">
                    <label for="remember" class="remember-btn">
                        <input type="checkbox" name="remember" id="remember" {{ old('remember') ? 'checked' : '' }}>
                        <span> Remember Me </span>
                    </label>
                </div>
                
                <a href="{{ route('email.send.form') }}" class="link pt-5 pb-5"> Forgot password? </a>
            </div>

            <button class="button auth-button" type="submit" > Login </button>
            
        
            <a class="change-button" href="{{ route('register.form') }}"> Register</a>

            <a href="{{ route('google-auth') }}">Continue with Google</a>
            
            @if (session('success'))
                <p class="success">
                    {{ session('success') }}
                </p>
            @endif
        </form>
    </div>
@endsection
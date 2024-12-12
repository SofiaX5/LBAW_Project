@extends('layouts.auth')

@section('content')
    <div class="form-container gap-4">
        <h1> Login </h1>

        <div class="google-auth d-flex align-items-center gap-4 p-3">
            <img class="w-[20px] h-[20px]" src="/icons/google.png" alt="Google Icon">
            <a href="{{ route('google-auth') }}"> <p class="fs-3"> Sign in with Google </p> </a>
        </div>

        <div class="d-flex w-100 justify-content-center gap-5">
            <div id="divider" class="w-25 mt-3"> </div>
            <p class="fs-5"> or </p>
            <div id="divider" class="w-25 mt-3"> </div>
        </div>

        <form class = "form-box" method="POST" action="{{ route('login.action') }}">
            {{ csrf_field() }}

            <div class="form-group mt-3">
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

            <div class="form-group mt-3 mb-3">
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

            <div class="check-group pb-4">
                <div id="remember-container">
                    <label for="remember" class="remember-btn">
                        <input type="checkbox" name="remember" id="remember" {{ old('remember') ? 'checked' : '' }}>
                        <span> Remember Me </span>
                    </label>
                </div>
                
                <a href="{{ route('email.send.form') }}" class="link"> <p class="fs-4"> Forgot password? </p> </a>
            </div>

            <button class="button auth-button" type="submit" > Login </button>
            
            <a class="change-button" href="{{ route('register.form') }}"> Register</a>
            
            @if (session('success'))
                <p class="success">
                    {{ session('success') }}
                </p>
            @endif
        </form>
    </div>
@endsection
@extends('layouts.auth')

@section('content')
<div id="login-container">
    <div class="image-container">
        <img src="https://images.unsplash.com/photo-1522158637959-30385a09e0da?fm=jpg&q=60&w=3000&ixlib=rb-4.0.3&ixid=M3wxMjA3fDB8MHxleHBsb3JlLWZlZWR8OXx8fGVufDB8fHx8fA%3D%3D" alt="Background Login Image ">

        <div>
            Oi
        </div>
    </div>

    <div class="form-container">
        <h1> Login </h1>

        <form class = "login-box" method="POST" action="{{ route('login.action') }}">
            {{ csrf_field() }}

            <div class="form-group">
                <div class="form-input">
                    <img src="/images/profile-icon.png" alt="Profile Icon">
                    <input id="email" type="text" name="email" placeholder="Email or Username" value="{{ old('email') }}" required autofocus>
                </div>
                @if ($errors->has('email'))
                    <span class="error">
                    {{ $errors->first('email') }}
                    </span>
                @endif
            </div>

            <div class="form-group">
                <div class="form-input">
                    <img src="/images/profile-icon.png" alt="Profile Icon">
                    <input id="password" type="password" name="password" placeholder="Password" required>
                </div>
                @if ($errors->has('password'))
                    <span class="error">
                        {{ $errors->first('password') }}
                    </span>
                @endif
            </div>
            
            <div>
                <label for="remember" class="remember-btn">
                    <span class="btn"></span> Remember Me
                    <input type="checkbox" name="remember" id="remember" class="hidden-checkbox" {{ old('remember') ? 'checked' : '' }}>
                </label>
            </div>
        </form>


        <button id="login-button" class="button" type="submit" > Login </button>
            
        
            <a class="register-button" href="{{ route('register.form') }}">Register</a>
            @if (session('success'))
                <p class="success">
                    {{ session('success') }}
                </p>
            @endif


            <div class="form-group">
                <label for="username" >Username</label>
                <input id="username" type="text" name="username" required>
                @if ($errors->has('username'))
                    <span class="error">
                        {{ $errors->first('username') }}
                    </span>
                @endif
            </div>
    </div>
</div>
@endsection
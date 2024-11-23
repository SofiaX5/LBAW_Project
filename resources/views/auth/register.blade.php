@extends('layouts.auth')

@section('content')
<div id="login-container">
    <div class="image-container">
        <img id="background" src="https://images.unsplash.com/photo-1522158637959-30385a09e0da?fm=jpg&q=60&w=3000&ixlib=rb-4.0.3&ixid=M3wxMjA3fDB8MHxleHBsb3JlLWZlZWR8OXx8fGVufDB8fHx8fA%3D%3D" alt="Background Login Image ">
        <img id="logo" src="/images/logo-icon-2.png" alt="Logo Icon">
    </div>

    <div class="form-container">
        <h1> Register </h1>

        <form class="form-box" method="POST" action="{{ route('register.action') }}">
            {{ csrf_field() }}

            <div class="form-group">
                <label for="name">Name</label>
                <input id="name" type="text" name="name" value="{{ old('name') }}" required autofocus>
                @if ($errors->has('name'))
                <span class="error">
                    {{ $errors->first('name') }}
                </span>
                @endif
            </div>

            <div class="form-group">
                <label for="email">E-mail</label>
                <input id="email" type="email" name="email" value="{{ old('email') }}" required autofocus>
                @if ($errors->has('email'))
                    <span class="error">
                    {{ $errors->first('email') }}
                    </span>
                @endif
            </div>

            <div class="form-group">
                <label for="username" >Username</label>
                <input id="username" type="text" name="username" required>
                @if ($errors->has('username'))
                    <span class="error">
                        {{ $errors->first('username') }}
                    </span>
                @endif
            </div>

            <div class="form-group">
                <label for="password">Password</label>
                <input id="password" type="password" name="password" required>
                @if ($errors->has('password'))
                <span class="error">
                    {{ $errors->first('password') }}
                </span>
                @endif
            </div>

            <div class="form-group">
                <label for="password-confirm">Confirm Password</label>
                <input id="password-confirm" type="password" name="password_confirmation" required>
            </div>

            <button class="button auth-button" type="submit"> Register </button>

            <a class="change-button" href="{{ route('login.form') }}"> Login </a>
        </form>
        
    </div>
</div>

@endsection
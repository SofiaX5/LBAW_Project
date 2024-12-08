@extends('layouts.auth')

@section('content')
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
                <input id="username" type="text" name="username" value="{{ old('username') }}" required>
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

            <a href="{{ route('google-auth') }}">Continue with Google</a>

        </form>
    </div>
@endsection
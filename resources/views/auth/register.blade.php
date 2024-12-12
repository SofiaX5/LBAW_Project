@extends('layouts.auth')

@section('content')
    <div class="form-container">
        <h1> Register </h1>

        <div class="google-auth d-flex align-items-center gap-4 p-3">
            <img class="w-[20px] h-[20px]" src="/icons/google.png" alt="Google Icon">
            <a href="{{ route('google-auth') }}"> <p class="fs-4"> Sign up with Google </p> </a>
        </div>

        <div class="d-flex w-100 justify-content-center gap-5 mt-4 mb-3">
            <div id="divider" class="w-25 mt-3"> </div>
            <p class="fs-5"> or </p>
            <div id="divider" class="w-25 mt-3"> </div>
        </div>

        <form class="form-box" method="POST" action="{{ route('register.action') }}">
            {{ csrf_field() }}

            <div class="form-group">
                <label class="fs-4" for="name">Name</label>
                <input id="name" type="text" name="name" value="{{ old('name') }}" required autofocus>
                @if ($errors->has('name'))
                <span class="error">
                    {{ $errors->first('name') }}
                </span>
                @endif
            </div>

            <div class="form-group">
                <label class="fs-4" for="email">E-mail</label>
                <input id="email" type="email" name="email" value="{{ old('email') }}" required autofocus>
                @if ($errors->has('email'))
                    <span class="error">
                    {{ $errors->first('email') }}
                    </span>
                @endif
            </div>

            <div class="form-group">
                <label class="fs-4" for="username" >Username</label>
                <input id="username" type="text" name="username" value="{{ old('username') }}" required>
                @if ($errors->has('username'))
                    <span class="error">
                        {{ $errors->first('username') }}
                    </span>
                @endif
            </div>

            <div class="form-group">
                <label class="fs-4" for="password">Password</label>
                <input id="password" type="password" name="password" required>
                @if ($errors->has('password'))
                    <span class="error">
                        {{ $errors->first('password') }}
                    </span>
                @endif
            </div>

            <div class="form-group pt-3">
                <label class="fs-4" for="password-confirm">Confirm Password</label>
                <input id="password-confirm" type="password" name="password_confirmation" required>
            </div>

            <div class="d-flex align-items-center gap-6">
                <button class="button auth-button mr-6" type="submit"> Register </button>
                <a class="change-button ml-6 mb-4" href="{{ route('login.form') }}"> Login </a>
            </div>
        </form>
    </div>
@endsection
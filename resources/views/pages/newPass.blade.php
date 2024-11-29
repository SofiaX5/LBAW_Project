@extends('layouts.app')
<head>
    <link href="{{ url('css/profile.css') }}" rel="stylesheet">
</head>
@section('content')
    <div class="form-container">
        <h1>Reset Your Password</h1>

        <form class="form-box" method="POST" action="{{ route('password.update') }}">
            @csrf
            <input type="hidden" name="email" value="{{ $email }}">
            <input type="hidden" name="code" value="{{ $code }}">
            
            <label for="code">Enter the code sent to your email:</label>
            <input id="code" type="text" name="newCode" placeholder="Verification Code" required>
            
            <label for="password">New Password:</label>
            <input id="password" type="password" name="password" placeholder="New Password" required>

            <button class="button auth-button" type="submit">Reset Password</button>
        </form>
    </div>
@endsection

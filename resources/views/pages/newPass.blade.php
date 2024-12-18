@extends('layouts.auth')

@section('content')
    <div class="form-container">
        <h2>Reset Your Password</h2>

        <form class="form-box" method="POST" action="{{ route('password.update') }}">
            @csrf
            <input type="hidden" name="email" value="{{ $email }}">
            <input type="hidden" name="code" value="{{ $code }}">
    
            <div class="form-group">
                <label for="code">Enter the code sent to your email:</label>
                <input id="code" type="text" name="newCode" placeholder="Verification Code" required>
            </div>
            
            <div class="form-group">
                <label for="password">New Password:</label>
                <input id="password" type="password" name="password" placeholder="New Password" required>
            </div>

            <button class="button" type="submit">RESET PASSWORD</button>
        </form>
        @if (session('error'))
        <div class="alert alert-danger">
            {{ session('error') }}
        </div>
        @endif
        @if (session('success'))
            <div class="alert alert-success">
                {{ session('success') }}   
            </div>
        @endif
    </div>
@endsection

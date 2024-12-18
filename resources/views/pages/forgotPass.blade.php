@extends('layouts.auth')

@section('content')
    <div class="form-container">
        <h2> Forgot password </h2>

        <form class = "form-box" method="POST" action="{{ route('email.send.action') }}">
            @csrf
            <div class="form-group">
                <label for="email">Your email</label>
                <input id="email" type="email" name="email" placeholder="Email" required>
            </div>
            
            <button class="button mt-6" type="submit" >SEND EMAIL</button>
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
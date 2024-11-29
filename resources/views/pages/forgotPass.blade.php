@extends('layouts.auth')

@section('content')
    <div class="form-container">
        <h1> Login </h1>

        <form class = "form-box" method="POST" action="{{ route('email.send.action') }}">
                @csrf
            <label for="name">Your name</label>
            <input id="name" type="text" name="name" placeholder="Name" required>
            <label for="email">Your email</label>
            <input id="email" type="email" name="email" placeholder="Email" required>
            <button class="button auth-button" type="submit" >SEND EMAIL</button>

        </form>
    </div>
@endsection
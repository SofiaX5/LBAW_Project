@extends('layouts.auth')


@section('content')
<div class="form-container">
    <h2> Your Account is Blocked</h2>
    <p class="text-center fs-3 pl-6 pr-6">We’re sorry, but your account is currently blocked. If you believe this is a mistake, you can appeal below.</p>
    
    <div class="mt-6 pt-3">
        <form action="{{ route('user.appeal') }}" method="POST">
            @csrf
            <div class="mb-3">
                <label for="message" class="form-label fs-3 mb-6">Why should your account be unblocked?</label>
                <textarea name="message" id="message" class="fs-4 p-3" rows="5" class="form-control @error('message') is-invalid @enderror" placeholder="Explain your situation...">{{ old('message') }}</textarea>
                @error('message')
                <div class="invalid-feedback">{{ $message }}</div>
                @enderror
            </div>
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


            <div class="d-flex justify-content-around gap-6 mt-6 pt-2">
                <a class="button" href="{{ route('logout') }}"> Go back to login </a>   
                <button type="submit" class="button">Submit Appeal</button>
            </div>
        </form>
    </div>   
</div>
@endsection

@extends('layouts.auth')

@section('content')
<section>
        <div class="container mt-5">
            <div class="text-center">
                <h1>Your Account is Blocked</h1>
                <p class="text-muted">We’re sorry, but your account is currently blocked. If you believe this is a mistake, you can appeal below.</p>
            </div>

            <div class="mt-4">
                <form action="{{ route('user.appeal') }}" method="POST">
                    @csrf
                    <div class="mb-3">
                        <label for="message" class="form-label">Why should your account be unblocked?</label>
                        <textarea name="message" id="message" rows="5" class="form-control @error('message') is-invalid @enderror" placeholder="Explain your situation...">{{ old('message') }}</textarea>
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
                    <button type="submit" class="btn btn-primary">Submit Appeal</button>
                </form>
            </div>
        </div>

        <a class="button btn-primary" href="{{ route('logout') }}"> Logout </a>
        
</section>
@endsection

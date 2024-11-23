@if (Auth::guard('admin')->check())
    @php $layout = 'layouts.admin'; @endphp
@else
    @php $layout = 'layouts.app'; @endphp
@endif

@extends($layout)

@section('title', 'User')

@section('content')

<section id="profile">
    <div id="profile-container">

        <img src="/images/profile-icon.png" alt="Profile Image">

        <div id="profile-info">
            <h1>{{ $user->name }}</h1>
            <p> <span class="title"> Username: </span> {{ $user->username }}</p>
            <p> <span class="title"> Email:</span>  {{ $user->email }}</p>
        </div>

        <div id="profile-buttons">
            @if (Auth::check() && !Auth::guard('admin')->check())
                <a class="button" href="{{ route('editProfile', ['id' => Auth::user()->id]) }}"> Edit profile </a> 
                <a class="button" href="{{ url('/logout') }}"> Logout </a> 
            @endif
        </div>
    </div>
</section>

@endsection
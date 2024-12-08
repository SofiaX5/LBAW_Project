@if (Auth::guard('admin')->check())
    @php $layout = 'layouts.admin'; @endphp
@else
    @php $layout = 'layouts.app'; @endphp
@endif

@extends($layout)

<head>
    <link href="{{ url('css/user.css') }}" rel="stylesheet">
</head>

@section('title', 'Profile')

@section('content')

@if ($error)
    <div class="d-grid place-items-center">
        <div class="container-content d-flex w-50 h-100 text-center align-items-center justify-content-center">
            <div class="m-auto">
                <h2 class="display-5">This user doesn't exist.</h2>
            </div>
        </div>
    </div>

@else
    <section id="profile" class="d-flex justify-content-center gap-6">
        <div id="profile-container" class="container-content d-flex flex-lg-row flex-md-column flex-sm-column flex-column align-items-start justify-content-around gap-6">
            @if (empty($user->image->url))
                <img class="w-[150px] h-[150px]" src="/icons/profile.png" alt="Profile Image">
            @else
                <img class="w-[150px] h-[150px]" src="{{ asset('profile_images/' . $user->image->url) }}" alt="Profile Image">
            @endif

            <div id="profile-info">
                <h1>{{ $user->name }}</h1>
                <p> <span class="title"> Username: </span> {{ $user->username }}</p>
                @if (Auth::check() && (Auth::user()->id == $user->id) || Auth::guard('admin')->check())
                    <p> <span class="title"> Email:</span>  {{ $user->email }}</p>
                @endif
                @if (Auth::user()->hasEventWithMoreThan1000Attendees())
                <p> <span class="title"> Verified !! </span></p>
                @endif
            </div>

            <div id="profile-buttons" class="d-flex flex-column">
                    @if (Auth::user()->id != $user->id && !Auth::guard('admin')->check())
                        <a class="button" href="#" onclick="document.getElementById('report-modal').style.display='flex'; return false;">Report user</a>

                        <div id="report-modal" style="display: none;">
                            <div id="modal-content" class="container-content">
                                <h2 class="fs-2 mb-3 medium">Report User</h2>
                                <form action="{{ route('users.report', $user->id) }}" method="POST">
                                    @csrf
                                    <textarea class="fs-4 mt-1 mb-3 p-2" name="message" placeholder="Describe the issue..." required></textarea>
                                    <div class="d-flex justify-content-center gap-6 mt-3">
                                        <button class="button fs-5 d-flex align-items-center h-[40px]" type="button" onclick="document.getElementById('report-modal').style.display='none';">Cancel</button>
                                        <button class="button fs-5 d-flex align-items-center h-[40px]" type="submit">Submit Report</button>
                                    </div>
                                </form>
                            </div>
                        </div>
                    @endif
                @if (Auth::check() && (Auth::user()->id == $user->id) && !Auth::guard('admin')->check())
                    <div class="d-flex">
                        <a class="button ml-2 mr-2" href="{{ route('users.edit', ['id' => $user->id]) }}"> Edit profile </a> 
                        <a class="button ml-2 mr-2" href="{{ url('/logout') }}"> Logout </a> 
                       
                        @if (!Auth::user()->verified_host && Auth::user()->hasEventWithMoreThan1000Attendees())
                        <a class="button" href="#" onclick="document.getElementById('report-verified').style.display='flex'; return false;">Ask to be verified</a>

                        <div id="report-verified" style="display: none;">
                            <div id="modal-content" class="container-content">
                                <h2 class="fs-2 mb-3 medium">I want to be verified</h2>
                                <form action="{{ route('users.reportVerified', $user->id) }}" method="POST">
                                    @csrf
                                    <textarea class="fs-4 mt-1 mb-3 p-2" name="message" placeholder="Describe the issue..." required></textarea>
                                    <div class="d-flex justify-content-center gap-6 mt-3">
                                        <button class="button fs-5 d-flex align-items-center h-[40px]" type="button" onclick="document.getElementById('report-verified').style.display='none';">Cancel</button>
                                        <button class="button fs-5 d-flex align-items-center h-[40px]" type="submit">Submit Report</button>
                                    </div>
                                </form>
                            </div>
                        </div>
                        @endif
                    </div>
                    
                    <div class="d-flex justify-content-center mt-1">
                        <form action="{{ route('users.destroy', ['id' => $user->id]) }}" method="POST" onsubmit="return confirm('Are you sure you want to delete your account?')">
                            @csrf
                            @method('DELETE')
                            <button class="button delete-button ml-2 mr-2" type="submit"> Delete account </button>
                        </form>
                    </div>
                @endif
            </div>
        </div>
    </section>
@endif

@endsection

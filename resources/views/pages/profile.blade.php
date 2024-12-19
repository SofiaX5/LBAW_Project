@if (Auth::guard('admin')->check())
    @php $layout = 'layouts.admin'; @endphp
@else
    @php $layout = 'layouts.app'; @endphp
@endif

@extends($layout)

<head>
    <link href="{{ url('css/user.css') }}" rel="stylesheet">
    <script src="{{ asset('js/calendar.js') }}" defer></script>
    <script>
    const eventsAttend = @json(isset($eventsAttend) ? $eventsAttend : []);
    const eventsAttended = @json(isset($eventsAttended) ? $eventsAttended : []);
    </script>
</head>

@section('title', 'Profile')

@section('content')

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

@if ($error)
    <div class="d-grid place-items-center">
        <div class="container-content d-flex w-50 h-100 text-center align-items-center justify-content-center">
            <div class="m-auto">
                <h2 class="display-5">This user doesn't exist.</h2>
            </div>
        </div>
    </div>

@else
    <section id="profile" class="d-flex flex-column gap-6">
        <div class="d-flex justify-content-center flex-lg-row flex-md-column flex-sm-column flex-column gap-6">
            <div id="profile-container" class="container-content d-flex flex-lg-row flex-md-column flex-sm-column flex-column align-items-start justify-content-around gap-6">
                @if (empty($user->image->url))
                    <img class="profile-image w-[150px] h-[150px]" src="/icons/profile.png" alt="Profile Image">
                @else
                    <img class="profile-image w-[150px] h-[150px]" src="{{ asset('storage/' . $user->image->url) }}" alt="Profile Image">
                @endif

                <div id="profile-info">
                    <div class="d-flex gap-6 align-items-center">
                        <h1>{{ $user->name }}</h1> 
                        @if ($user->verified_host)
                        <img class="h-[25px] mb-3" src="/icons/crown.png" alt="Verified Host Icon">
                        @endif
                    </div>
                    <p> <span class="title"> Username: </span> {{ $user->username }}</p>
                    @if (Auth::check() && (Auth::user()->id == $user->id) || Auth::guard('admin')->check())
                        <p> <span class="title"> Email:</span>  {{ $user->email }}</p>
                    @endif
                </div>

                <div id="profile-buttons" class="d-flex flex-column">
                        @if (Auth::check() && Auth::user()->id != $user->id && !Auth::guard('admin')->check())
                            <a class="button" href="#" onclick="document.getElementById('report-modal').style.display='flex'; return false;">Report user</a>

                            <div id="report-modal" class="report" style="display: none;">
                                <div id="modal-content" class="report-content container-content">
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
                            <a class="button ml-2 mr-2" href="{{ route('logout') }}"> Logout </a> 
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

            @if (Auth::check() && !Auth::user()->verified_host && Auth::user()->id == $user->id  && Auth::user()->hasEventWithMoreThan1000Attendees())            <div class="container-content d-flex justify-content-center align-items-center">
                    <div class="d-flex flex-column gap-3">
                        <h2 class="fs-2 mb-3 medium text-center">Request to be a Verified Host</h2>
                        <a class="button" href="#" onclick="document.getElementById('report-verified').style.display='flex'; return false;">Ask to be verified</a>
                    </div>

                    <div id="report-verified" class="report" style="display: none;">
                        <div id="modal-content" class="report-content container-content">
                            <h2 class="fs-2 mb-3 medium">Request to be a Verified Host</h2>
                            <form action="{{ route('users.reportVerified', $user->id) }}" method="POST">
                                @csrf
                                <textarea class="fs-4 mt-1 mb-3 p-2" name="message" placeholder="Justify your request..." required></textarea>
                                <div class="d-flex justify-content-center gap-6 mt-3">
                                    <button class="button fs-5 d-flex align-items-center h-[40px]" type="button" onclick="document.getElementById('report-verified').style.display='none';">Cancel</button>
                                    <button class="button fs-5 d-flex align-items-center h-[40px]" type="submit">Submit Request</button>
                                </div>
                            </form>
                        </div>
                    </div> 
                </div>
            @endif
        </div>
    </div>

    @if (Auth::check() && (Auth::user()->id == $user->id) && !Auth::guard('admin')->check())
    <div class="calendar container-content d-flex flex-column justify-content-center gap-6">
        <h1 class="fs-1 fw-bold"> Calendar</h1>
        <div class="calendar-header d-flex justify-content-between align-items-center mb-6">
            <button id="prev-month"> <p class="fs-4"> Prev </p> </button>
            <h2 id="current-month" class="fs-3 medium"></h2>
            <button id="next-month"> <p class="fs-4"> Next </p> </button>
        </div>
        <div id="calendar-days" class="calendar-grid">
            <div class="weekday"> <p class="fs-4"> Sun </p> </div>
            <div class="weekday"> <p class="fs-4"> Mon </p> </div>
            <div class="weekday"> <p class="fs-4"> Tue </p> </div>
            <div class="weekday"> <p class="fs-4"> Wed </p> </div>
            <div class="weekday"> <p class="fs-4"> Thu </p> </div>
            <div class="weekday"> <p class="fs-4"> Fri </p> </div>
            <div class="weekday"> <p class="fs-4"> Sat </p> </div>
        </div>
    </div>
    @endif
</section>
  
@endif

@endsection

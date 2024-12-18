<head>
    <link href="{{ url('css/user.css') }}" rel="stylesheet">
</head>

@php
    $date_time = explode(' ', $notification->date_time );
    $date = $date_time[0];
    $time = $date_time[1];

    $dateParts = explode('-', $date);
    $date2 = $dateParts[2] . '/' . $dateParts[1] . '/' . $dateParts[0];   // Day/Month

    $time2 = substr($time, 0, 2) . 'h' . substr($time, 3, 2);   // Hour h Minute
@endphp

<div id="notification" class="notif d-flex justify-content-between align-items-center m-1 p-4">
    <div class="d-flex gap-6">
        @php if ($notification->type == "Event") { @endphp
            <img class="w-[40px] h-[40px]" src="/icons/event-calendar.png" alt="User Image">
            <div class="d-flex flex-column gap-1">
                <div class="d-flex">
                    <p class="fs-4 fw-bold mr-2">EVENT:</p>
                    <a href="{{ route('events.show', ['id' => $notification->event->id]) }}">
                        <p class="notif-hover fs-4 medium"> {{$notification->event->name}}</p>
                    </a>
                </div>
                <p class="fs-4 medium"> {{$notification->content}}</p>
            </div>
        @php } else if ($notification->type == "Invite") { @endphp
            <img class="w-[40px] h-[40px]" src="/icons/user.png" alt="User Image">
            <div class="d-flex flex-column gap-1">
                <div class="d-flex">
                    @if ($notification->invite->inviter)
                    <p class="fs-4 fw-bold mr-2">INVITE BY:</p> 
                    <a href="{{ route('users.show', ['id' => $notification->invite->inviter->id]) }}">
                        <p class="notif-hover fs-4 medium">{{$notification->invite->inviter->username}}</p>
                     @endif
                    </a>
                </div>
                <p class="fs-4 medium"> {{$notification->content}}</p>
            </div>
        @php } @endphp

    </div>

    <div class="d-flex flex-column justify-content-center align-items-center mr-2">
        <p class="fs-4 date-time"> {{$time2}} </p>
        <p class="fs-5 date-time"> {{$date2}} </p>
    </div>
</div>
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

<div id="notification" class="d-flex justify-content-between align-items-center m-1 p-4">
    <p class="fs-4 medium"> {{$notification->content}}</p>

    <div class="d-flex flex-column justify-content-center align-items-center mr-2">
        <p class="fs-4 date-time"> {{$time2}} </p>
        <p class="fs-5 date-time"> {{$date2}} </p>
    </div>
</div>
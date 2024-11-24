
<head>
    <link href="{{ url('css/event.css') }}" rel="stylesheet">
</head>

@php
    $date_time = explode(' ', $event->date_time );
    $date = $date_time[0];
    $time = $date_time[1];
@endphp

<div class="col">
    <a class="" href="{{ route('event', ['id' => $event->id]) }}">
        <div class="card event-card">
            <div class="image-container">
                <img id="event-image"  src="/icons/logo2.png" alt="Event image">
            </div>

            <div id="event-body" class="card-body  d-flex justify-content-between align-items-end p-4">
                <div class="left d-flex flex-column gap-2">
                    <div class="left d-flex align-items-start">
                        <h1 class="card-title fs-2"> {{ $event->name }} </h1>

                        @if ($type == "Host")
                            <a class="btn btn-primary ml-6" href="">
                                Delete Event
                            </a>
                        @else
                            <a class="btn btn-primary" href="">
                                Leave Event
                            </a>
                        @endif
                    </div>

                    <div class="event-info d-flex align-items-center">
                        <svg class="w-[25px] h-[25px] text-gray-800 dark:text-black" fill="none" viewBox="0 0 24 24" stroke-width="1.6" stroke="currentColor">
                            <path stroke-linecap="round" stroke-linejoin="round" d="M15.75 6a3.75 3.75 0 1 1-7.5 0 3.75 3.75 0 0 1 7.5 0ZM4.501 20.118a7.5 7.5 0 0 1 14.998 0A17.933 17.933 0 0 1 12 21.75c-2.676 0-5.216-.584-7.499-1.632Z" />
                        </svg>
                
                        <p class="card-text fs-4 pl-2"> 0 attendees </p>
                    </div>
                    <div class="event-info d-flex align-items-center">
                        <svg class="w-[25px] h-[25px] text-gray-800 dark:text-black" aria-hidden="true" width="24" height="24" fill="none" viewBox="0 0 24 24">
                            <path stroke="currentColor" stroke-linecap="round" stroke-linejoin="round" stroke-width="1.6" d="M12 13a3 3 0 1 0 0-6 3 3 0 0 0 0 6Z"/>
                            <path stroke="currentColor" stroke-linecap="round" stroke-linejoin="round" stroke-width="1.6" d="M17.8 13.938h-.011a7 7 0 1 0-11.464.144h-.016l.14.171c.1.127.2.251.3.371L12 21l5.13-6.248c.194-.209.374-.429.54-.659l.13-.155Z"/>
                        </svg>                     
                        <p class="card-text fs-4 pl-2"> {{ $event->location }} </p>
                    </div>
                </div>

                <div class="right d-flex flex-column gap-3">
                    <div id="time">
                        <p class="card-text fs-3"> {{ $date }} </p>
                    </div>
                    <div class="event-info d-flex align-items-center">
                        <svg class="w-[25px] h-[25px] text-gray-800 dark:text-black" aria-hidden="true" width="24" height="24" fill="none" viewBox="0 0 24 24">
                            <path stroke="currentColor" stroke-linecap="round" stroke-linejoin="round" stroke-width="1.6" d="M12 8v4l3 3m6-3a9 9 0 1 1-18 0 9 9 0 0 1 18 0Z"/>
                        </svg>                      
                        <p class="card-text fs-4 pl-2"> {{ $time }} </p>
                    </div>
                </div>

                
            </div>
        </div>
    </a>
</div>

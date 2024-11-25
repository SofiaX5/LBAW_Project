@extends('layouts.app')

<head>
    <link href="{{ url('css/event.css') }}" rel="stylesheet">
</head>

@section('title', '{{ $event->name }}')


@section('content')

<section id="my-events" class="d-flex flex-column gap-5">
    <div class="events-container p-5">
        <h1 class="fs-2 fw-bold"> Host Events </h1>
        <br>
        <a id="createEventButton" class="button" href="{{ route('events.create') }}"> Create New Event </a>
        <div class="row row-cols-1 row-cols-sm-1 row-cols-md-3 row-cols-ld-4 g-5 p-5">
            @foreach ($eventsHost as $eventHost)
                @include('partials.eventCard', ['event' => $eventHost])
            @endforeach
        </div>
    </div>

    <div class="events-container p-5">
        <h1 class="fs-2 fw-bold"> Attending Events </h1>
        <div class="row row-cols-1 row-cols-sm-1 row-cols-md-3 row-cols-ld-4 g-5 p-5">
            @foreach ($eventsAttend as $eventAttend)
                @include('partials.eventCard', ['event' => $eventAttend])
            @endforeach
        </div>
    </div>

    <div class="events-container p-5">
        <h1 class="fs-2 fw-bold"> Attended Events </h1>
        <div class="row row-cols-1 row-cols-sm-1 row-cols-md-3 row-cols-ld-4 g-5 p-5">
            @foreach ($eventsAttended as $eventAttended)
                @include('partials.eventCard', ['event' => $eventAttended])
            @endforeach
        </div>
    </div>
    
</section>

@endsection

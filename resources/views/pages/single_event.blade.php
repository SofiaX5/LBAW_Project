@extends('layouts.app')

@section('title', {{ $event->name }})

@section('content')

<section id="event">

</section>
    {{-- Missing privacy check. If the event is private show a different page with a not allowed message --}}
    <h2 id="event_name">{{ $event->name }}</h2>

    {{-- Missing image --}}

    <div id="event_info">
        <a href="{{ route('profile', ['id' => $event->host_id]) }}">
            <h3 id="event_host">Host: {{-- Fetch host username --}}</h3>
        </a>
        {{
            $date_time = explode(' ', $event->date_time);
            $date = $date_time[0];
            $time = $date_time[1];
        }}

        <h4 id="event_date">{{ $date }}</h4>
        <h4 id="event_time">{{ $time }}</h4>

        
        <h4 id="event_capacity">
            {{
                if ($event->capacity) {
                    $event->capacity;
                }
                else {
                    'Unlimited'
                }
            }}
        </h4>

        <h4 id="event_location">{{ $event->location }}</h4>

    </div>

    <div id="event_description">
        <p>{{ $event->description }}</p>
    </div>

@endsection
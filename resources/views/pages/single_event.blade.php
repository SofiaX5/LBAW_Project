@extends('layouts.app')

@section('title', '{{ $event->name }}')

@section('content')

<section id="event">
    <div id="event_header">
        {{-- Missing privacy check. If the event is private show a different page with a not allowed message --}}
        <h2 id="event_name">{{ $event->name }}</h2>
        {{-- Missing host check --}}
        <button><span>Edit Event</span></button>
    </div>

    <div id="event_body">
        {{-- Might become an image slider if there are multiple images --}}
        <div id="event_images">Image placeholder{{-- Missing image --}}</div>

        <div id="event_content">
            <div id="event_info">
                <a href="{{ route('profile', ['id' => $event->host_id]) }}">
                    <h3 id="event_host">Host: {{ $event->findHost($event->host_id)->username }}{{-- Fetch host username --}}</h3>
                </a>
                @php
                    $date_time = explode(' ', $event->date_time);
                    $date = $date_time[0];
                    $time = $date_time[1];
                @endphp

                <div class="event_pair">
                    <h4 id="event_date">Date: {{ $date }}</h4>
                    <h4 id="event_time">Time: {{ $time }}</h4>
                </div>

                <div class="event_pair">
                    <h4 id="event_location">Location: {{ $event->location }}</h4>
                    <h4 id="event_capacity"> Capacity:
                        @if ($event->capacity) {{ $event->capacity }}
                        @else Unlimited
                        @endif
                    </h4>
                </div>
            </div>

            <div id="event_description">
                <h3>Event Description: </h3>
                <p>{{ $event->description }}</p>
            </div>
        </div>
    </div>
</section>
@endsection
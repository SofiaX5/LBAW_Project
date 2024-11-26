@extends('layouts.app')

@section('content')
    <h2>Search Results for "{{ $query }}"</h2>

    @if ($events->isEmpty())
        <p>No events found matching your search criteria.</p>
    @else
        <ul>
            @foreach ($events as $event)
                <li>
                    <h3><a href="{{ route('event', $event->id) }}">{{ $event->name }}</a></h3>
                    <p>{{ $event->description }}</p>
                    <p><strong>Location:</strong> {{ $event->location }}</p>
                    <p><strong>Date & Time:</strong> {{ \Carbon\Carbon::parse($event->date_time)->toDayDateTimeString() }}</p>
                </li>
            @endforeach
        </ul>
    @endif
@endsection
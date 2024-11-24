@extends('layouts.app')

@section('title', '{{ $event->name }} - Manage attendees')

@section('content')

<div id="attendee_table">
    <h1>Attendees</h1>

    @if (count($attendees) > 0)
        <table class="table table-striped">
            <thead>
                <tr>
                    {{-- Missing profile picture --}}
                    <th>Name</th>
                    <th>Username</th>
                    <th>Email</th>
                    <th></th>
                </tr>
            </thead>
            <tbody>
                @foreach ($attendees as $attendee)
                    <tr>
                        {{-- Missing profile picture --}}
                        <td>{{ $attendee->name }}</td>
                        <td>{{ $attendee->username }}</td>
                        <td>{{ $attendee->email }}</td>
                        <td>
                            <a href="{{ route('profile', $attendee->id) }}" class="button">See</a>
                            {{-- <a href="{{ route('events.manage_attendees.remove', ['id' => $event->id, 'attendee_id' => $attendee->id]) }}" class="button">
                                <svg class="w-[35px] h-[35px] text-gray-800 dark:text-white" aria-hidden="true" xmlns="http://www.w3.org/2000/svg" width="24" height="24" fill="none" viewBox="0 0 24 24">
                                    <path stroke="currentColor" stroke-linecap="round" stroke-linejoin="round" stroke-width="1.5" d="M5 7h14m-9 3v8m4-8v8M10 3h4a1 1 0 0 1 1 1v3H9V4a1 1 0 0 1 1-1ZM6 7h12v13a1 1 0 0 1-1 1H7a1 1 0 0 1-1-1V7Z"/>
                                </svg>                                                                                                   
                            </a> --}}
                            <form action="{{ route('events.manage_attendees.remove', ['id' => $event->id, 'attendee_id' => $attendee->id]) }}" method="GET" onsubmit="return confirm('Are you sure you want to remove this attendee?')">
                                {{ csrf_field() }}
                                <button type="submit" class="button">
                                    <svg class="w-[35px] h-[35px] text-gray-800 dark:text-white" aria-hidden="true" xmlns="http://www.w3.org/2000/svg" width="24" height="24" fill="none" viewBox="0 0 24 24">
                                        <path stroke="currentColor" stroke-linecap="round" stroke-linejoin="round" stroke-width="1.5" d="M5 7h14m-9 3v8m4-8v8M10 3h4a1 1 0 0 1 1 1v3H9V4a1 1 0 0 1 1-1ZM6 7h12v13a1 1 0 0 1-1 1H7a1 1 0 0 1-1-1V7Z"/>
                                    </svg>
                                </button>
                            </form>
                        </td>
                    </tr>
                @endforeach
            </tbody>
        </table>
    @else
        <p>Your event has no attendees.</p>
    @endif
</div>

@endsection
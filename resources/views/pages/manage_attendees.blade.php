@extends('layouts.app')

<head>
    <link href="{{ url('css/event.css') }}" rel="stylesheet">
</head>

@section('title', '{{ $event->name }} - Manage attendees')

@section('content')

<section id="attendee_table">
    <div class="events-container p-5">
        <h1 class="fs-1 fw-bold mb-6"> Attendees </h1>

        @if (count($attendees) > 0)
            <table class="table table-striped">
                <thead>
                    <tr>
                        <th></th>
                        <th>Name</th>
                        <th>Username</th>
                        <th>Email</th>
                        <th></th>
                    </tr>
                </thead>
                <tbody>
                    @foreach ($attendees as $attendee)
                        <tr>
                            <td class="fs-4 p-3">
                                @if (empty($attendee->image->url))
                                    <img id="profile-img" width="70" height="70" src="/icons/profile.png" alt="Profile Image">
                                @else
                                    <img id="profile-img" width="70" height="70" src="{{ asset('images/' . $attendee->image->url) }}" alt="Profile Image">
                                @endif
                            </td>
                            <td>{{ $attendee->name }}</td>
                            <td>{{ $attendee->username }}</td>
                            <td>{{ $attendee->email }}</td>
                            <td>
                                <div class="d-flex gap-6">
                                    <a href="{{ route('users.show', $attendee->id) }}" class="button"> View profile </a>
                                    <form action="{{ route('events.manage_attendees.remove', ['id' => $event->id, 'attendee_id' => $attendee->id]) }}" method="GET" onsubmit="return confirm('Are you sure you want to remove this attendee?')">
                                        {{ csrf_field() }}
                                        <button type="submit" class="button d-flex">
                                            Remove
                                            <svg class="w-[35px] h-[35px] ml-2 text-gray-800 dark:text-white" aria-hidden="true" xmlns="http://www.w3.org/2000/svg" width="24" height="24" fill="none" viewBox="0 0 24 24">
                                                <path stroke="white" stroke-linecap="round" stroke-linejoin="round" stroke-width="1.5" d="M5 7h14m-9 3v8m4-8v8M10 3h4a1 1 0 0 1 1 1v3H9V4a1 1 0 0 1 1-1ZM6 7h12v13a1 1 0 0 1-1 1H7a1 1 0 0 1-1-1V7Z"/>
                                            </svg>
                                        </button>
                                    </form>
                                </div>
                            </td>
                        </tr>
                    @endforeach
                </tbody>
            </table>
        @else
            <p class="fs-4">Your event has no attendees.</p>
        @endif
    </div>
</section>

@endsection

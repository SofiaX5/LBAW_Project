@extends('layouts.admin')

@section('content')
    <div class="container">
        <h1>Events</h1>

        @if (count($events) > 0)
            <table class="table table-striped">
                <thead>
                    <tr>
                        <th>Name</th>
                        <th>Host</th>
                        <th>Date</th>
                        <th>Location</th>
                        <th>Actions</th>
                    </tr>
                </thead>
                <tbody>
                    @foreach ($events as $event)
                        <tr>
                            <td>{{ $event->name }}</td>
                            <td>{{ $event->host_id }}</td>
                            <td>{{ $event->date_time }}</td>
                            <td>{{ $event->location }}</td>
                            <td>
                                <a href="{{ route('showEventAdmin', $event->id) }}" class="button">See</a>
                                <a href="{{ route('editEventAdmin', $event->id) }}" class="button">Edit</a>
                                <a href="" class="button">Delete</a>
                            </td>
                        </tr>
                    @endforeach
                </tbody>
            </table>
        @else
            <p>No events available.</p>
        @endif
    </div>
@endsection

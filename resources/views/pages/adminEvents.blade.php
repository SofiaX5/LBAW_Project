@extends('layouts.admin')

@section('content')

<section>
    <div class="container-content p-5">
        <h1 class="fs-1 fw-bold mb-6">Events</h1>
        <div class="search-container">
            <form action="{{ route('admin.events.index') }}" method="GET">
                <input type="text" name="query" placeholder="Search..." class="search-bar" value="{{ request('query') }}">
            </form>
        </div>
        @if (!$events->isEmpty())
            <table class="table table-striped">
                <thead>
                    <tr>
                        <th class="fs-4 p-3">Name</th>
                        <th class="fs-4 p-3">Host Username</th>
                        <th class="fs-4 p-3">Date</th>
                        <th class="fs-4 p-3">Location</th>
                        <th class="fs-4 p-3">Actions</th>
                    </tr>
                </thead>
                <tbody>
                    @foreach ($events as $event)
                        <tr>
                            <td class="fs-5 p-3">{{ $event->name }}</td>
                            <td class="fs-5 p-3">{{ $event->host ? $event->host->username : 'No host assigned' }}</td>
                            <td class="fs-5 p-3">{{ $event->date_time->format('d/m/Y H:i') }}</td>
                            <td class="fs-5 p-3">{{ $event->location }}</td>
                            <td>
                                <a href="{{ route('admin.events.show', $event->id) }}" class="button">See</a>
                                <a href="{{ route('admin.events.edit', $event->id) }}" class="button">Edit</a>
                                <form action="{{ route('admin.events.destroy', ['id' => $event->id]) }}" method="POST" onsubmit="return confirm('Are you sure you want to delete this event?')">
                                    @csrf
                                    @method('DELETE')
                                    <button type="submit" class="button">Delete</button>
                                </form>
                            </td>
                        </tr>
                    @endforeach
                </tbody>
            </table>
        @else
            <p class="fs-3">No events. </p>
        @endif
    </div>
    <div class="pagination">
        {{ $events->links() }}
    </div>
</section>
@endsection

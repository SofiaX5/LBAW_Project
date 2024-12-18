@extends('layouts.admin')

@section('content')

<section>
    <div class="container-content p-5">
        <h1 class="fs-1 fw-bold mb-6">Events</h1>
        <div class="search-container ml-2 mr-2">
            <form action="{{ route('admin.events.index') }}" method="GET">
                <input type="text" name="query" placeholder="Search..." class="search-bar" value="{{ request('query') }}">
            </form>
        </div>
        @if (session('error'))
            <div class="alert alert-danger">
                {{ session('error') }}
            </div>
        @endif
        @if (session('success'))
            <div class="alert alert-success">
                {{ session('success') }}
            </div>
        @endif
        @if (!$events->isEmpty())
            <div class="pagination-container fs-4 mt-3 mb-3">
                {{ $events->links('pagination::bootstrap-5') }}
            </div>

            <table class="table table-striped">
                <thead>
                    <tr>
                        <th class="fs-3 p-3">Name</th>
                        <th class="fs-3 p-3">Host Username</th>
                        <th class="fs-3 p-3">Date</th>
                        <th class="fs-3 p-3">Location</th>
                        <th class="fs-3 p-3">Actions</th>
                    </tr>
                </thead>
                <tbody>
                    @foreach ($events as $event)
                        <tr>
                            <td class="fs-4 p-3">{{ $event->name }}</td>
                            <td class="fs-4 p-3">{{ $event->host ? $event->host->username : 'No host assigned' }}</td>
                            <td class="fs-4 p-3">{{ $event->date_time->format('d/m/Y H:i') }}</td>
                            <td class="fs-4 p-3">{{ $event->location }}</td>
                            <td>
                                <div class="d-flex gap-3">
                                    <a href="{{ route('admin.events.show', $event->id) }}" class="button">See</a>
                                    <a href="{{ route('admin.events.edit', $event->id) }}" class="button">Edit</a>
                                    
                                    <form action="{{ route('admin.events.destroy', ['id' => $event->id]) }}" method="POST" onsubmit="return confirm('Are you sure you want to delete this event?')">
                                        @csrf
                                        @method('DELETE')       
                                        <button type="submit" class="button delete-button ml-3">Delete</button>
                                    </form>
                                </div>
                            </td>
                        </tr>
                    @endforeach
                </tbody>
            </table>
        @else
            <p class="fs-3">No events. </p>
        @endif
    </div>
</section>
@endsection

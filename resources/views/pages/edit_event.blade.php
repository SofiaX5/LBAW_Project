@if (Auth::guard('admin')->check())
    @php $layout = 'layouts.admin'; @endphp
@else
    @php $layout = 'layouts.app'; @endphp
@endif

@extends($layout)

@section('title', '{{ $event->name }}')

@section('content')

<section id="edit_event">
    <h2>Edit Event: </h2>
    <div id="edit_event_form">
        <form action="{{ route('events.update', ['id' => $event->id]) }}" method="post">
            {{ csrf_field() }}
            <input type="hidden" name="_method" value="PUT">
            
            <label for="name">Event Name: </label>
            <input type="text" name="name" id="name" value="{{ $event->name }}">

            <label for="date_time">Date & Time: </label>
            <input type="datetime-local" name="date_time" id="date_time" value="{{ $event->date_time }}" min="{{ now()->format('Y-m-d\TH:i') }}" title="You can't create an event in the past">

            <label for="location">Location: </label>
            <input type="text" name="location" id="location" value="{{ $event->location }}">

            <label for="capacity">Capacity:</label>
            <input type="number" name="capacity" id="capacity" value="{{ $event->capacity }}" min="1" title="This field should be blank if you want your event to have an unlimited capacity">

            <label for="description">Description:</label>
            <textarea name="description" id="description" cols="100" rows="40">{{ $event->description }}</textarea>

            <button type="submit">Save Changes</button>
        </form>
    </div>
</section>
@endsection

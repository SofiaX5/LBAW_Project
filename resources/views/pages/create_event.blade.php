@php $layout = 'layouts.app'; @endphp

@extends($layout)

@section('title', 'User')

@section('content')

<section id="create-event">
    <div id="create-event-container">
        <h1>Create Event</h1>

        <img src="/images/default_event_banner.png" alt="Event Banner Image">

        <form method="POST" action="{{ route('events.store') }}">
            {{ csrf_field() }}

            <div class="form-group">
                <label for="name"> Name </label>
                <input type="text" name="name" id="name" required>
                @if ($errors->has('name'))
                <span class="error">
                    {{ $errors->first('name') }}
                </span>
                @endif
            </div>

            <div class="form-group">
                <label for="description"> Description </label>
                <input type="text" name="description" id="description" required>
                @if ($errors->has('name'))
                <span class="description">
                    {{ $errors->first('description') }}
                </span>
                @endif
            </div>

            <div class="form-group">
                <label for="date_time"> Date/Time </label>
                <input type="datetime-local" name="date_time" id="date_time" required>
                @if ($errors->has('date_time'))
                <span class="error">
                    {{ $errors->first('date_time') }}
                </span>
                @endif
            </div>

            <div class="form-group">
                <label for="location"> Location </label>
                <input type="text" name="location" id="location">
                @if ($errors->has('location'))
                <span class="error">
                    {{ $errors->first('location') }}
                </span>
                @endif
            </div>

            <div class="form-group">
                <label for="capacity"> Capacity </label>
                <input type="number" name="capacity" id="capacity" placeholder="---">
                @if ($errors->has('capacity'))
                <span class="error">
                    {{ $errors->first('capacity') }}
                </span>
                @endif
            </div>

            <div class="form-group">
                <label for="private"> Private </label>
                <input type="hidden" name="private" value="0">
                <input type="checkbox" name="private" id="private" value="1">
                @if ($errors->has('private'))
                <span class="error">
                    {{ $errors->first('private') }}
                </span>
                @endif
            </div>

            <button type="submit" class="button"> Create Event </button>
        </form>
    </div>
</section>

@endsection
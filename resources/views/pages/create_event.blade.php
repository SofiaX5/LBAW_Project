
@extends('layouts.app')

<head>
    <link href="{{ url('css/event.css') }}" rel="stylesheet">
</head>


@section('title', 'User')

@section('content')

<section id="create-event">
    <div id="create-event-container" class="container-content">
        

        <div class="d-flex justify-content-evenly flex-md-row flex-sm-column flex-column gap-6">
            <div class="d-flex flex-column">
                <h1 class="fs-1 fw-bold mb-4">Create Event</h1>
                <img id="event-image-forms" src="/images/default_event_banner.png" alt="Event Banner Image">
            </div>

            <form method="POST" id="event-forms" action="{{ route('events.store') }}">
                {{ csrf_field() }}

                <div class="form-group">
                    <label for="name"> Name * </label>
                    <input type="text" name="name" id="name" value="{{ old('name') }}" required>
                    @if ($errors->has('name'))
                    <span class="error">
                        {{ $errors->first('name') }}
                    </span>
                    @endif
                </div>

                <div class="form-group">
                    <label for="description"> Description * </label>
                    <input type="text" name="description" id="description" value="{{ old('description') }}" required>
                    @if ($errors->has('name'))
                    <span class="description">
                        {{ $errors->first('description') }}
                    </span>
                    @endif
                </div>

                <div class="form-group">
                    <label for="date_time"> Date/Time * </label>
                    <input type="datetime-local" name="date_time" id="date_time" value="{{ old('date_time') }}" required>
                    @if ($errors->has('date_time'))
                    <span class="error">
                        {{ $errors->first('date_time') }}
                    </span>
                    @endif
                </div>

                <div class="form-group">
                    <label for="location"> Location * </label>
                    <input type="text" name="location" id="location" value="{{ old('location') }}" required>
                    @if ($errors->has('location'))
                    <span class="error">
                        {{ $errors->first('location') }}
                    </span>
                    @endif
                </div>

                <div class="form-group">
                    <label for="capacity"> Capacity </label>
                    <input type="number" name="capacity" id="capacity" value="{{ old('capacity') }}" placeholder="---">
                    @if ($errors->has('capacity'))
                    <span class="error">
                        {{ $errors->first('capacity') }}
                    </span>
                    @endif
                </div>

                <div class="form-group mt-2 mb-2">
                    <label for="private"> Private </label>
                    <input type="hidden" name="private" value="0">
                    <input class="ml-3" type="checkbox" name="private" id="private" value="1">
                    @if ($errors->has('private'))
                    <span class="error">
                        {{ $errors->first('private') }}
                    </span>
                    @endif
                </div>

                <div class="form-group d-flex align-items-center">
                    <label class="pr-4">Tags: </label>
                    <div class="d-flex flex-wrap gap-3">
                        @foreach ($tags as $tag)
                            <div class="tag">
                                <input type="checkbox" name="tags[]" value="{{ $tag->id }}" 
                                    {{ in_array($tag->id, old('tags', [])) ? 'checked' : '' }}>
                                <p class="fs-5 fw-bold"> {{ $tag->name }} </p>
                            </div>
                        @endforeach
                    </div>
                </div>

                <div class="d-flex justify-content-center mt-6">
                    <button type="submit" class="button "> Create Event </button>
                </div>
            </form>
        </div>
    </div>
</section>

@endsection
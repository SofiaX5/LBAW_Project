
@extends('layouts.app')

<head>
    <link href="{{ url('css/event.css') }}" rel="stylesheet">
    <script src="{{ asset('js/create_event.js') }}" defer ></script>
</head>


@section('title', 'User')

@section('content')

<section id="create-event">
    <div id="create-event-container" class="container-content">
        <form method="POST" action="{{ route('events.store') }}" enctype="multipart/form-data">
            {{ csrf_field() }}
            <h1 class="title-forms fw-bold mb-3">Create Event</h1>
            <div class="d-flex justify-content-evenly flex-md-row flex-sm-column flex-column gap-6">
                <div class="d-flex flex-column">
                    <img class="image-forms mb-6" src="/images/default_event.png" alt="Event Banner Image">

                    <div class="form-group mt-6 d-flex flex-column">
                        <span class="contextual-help-parent">
                            <label for="event_image" class="form-label contextual-help-subject"> Event Images </label>
                            <div class="contextual-help"><p>For multiple images you must select them all in one go.</p><p>Hold the CTRL key and click on the images you want.</p></div>
                        </span>
                        <input type="file" name="event_image[]" id="event_image" class="form-control" multiple>
                    </div>
                </div>

                <div class="content-forms">
                    <div class="form-group">
                        <label for="name"> Name * </label>
                        <input type="text" name="name" id="name" value="{{ old('name') }}" placeholder="Name" required>
                        @if ($errors->has('name'))
                        <span class="error">
                            {{ $errors->first('name') }}
                        </span>
                        @endif
                    </div>

                    <div class="form-group">
                        <label for="description"> Description * </label>
                        <input type="text" name="description" id="description" value="{{ old('description') }}" placeholder="About what..." required>
                        @if ($errors->has('description'))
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
                        <input type="text" name="location" id="location" value="{{ old('location') }}" placeholder="Place of event" required>
                        @if ($errors->has('location'))
                        <span class="error">
                            {{ $errors->first('location') }}
                        </span>
                        @endif
                    </div>

                    <div class="form-group">
                        <label for="capacity"> Capacity </label>
                        <input type="number" name="capacity" id="capacity" value="{{ old('capacity') }}" placeholder="Max number of attendees if wanted">
                        @if ($errors->has('capacity'))
                        <span class="error">
                            {{ $errors->first('capacity') }}
                        </span>
                        @endif
                    </div>

                    <div class="form-group" id="price-container" style="display: none; margin-left: 20px;">
                        <label for="price" style="font-size: 1em;" >Ticket Price</label>
                        <span style="font-size: 0.9em; margin-right: 5px;">€</span>
                        <input 
                            type="number" 
                            name="price" 
                            id="price" 
                            value="0" 
                            placeholder="Price for each ticket"
                            style="width: 80px; font-size: 0.9em;"
                            @if (!Auth::user()->verified_host) disabled @endif>
                        @if ($errors->has('price'))
                            <span class="error">{{ $errors->first('price') }}</span>
                        @endif
                    </div>

                    <div class="form-group mt-2 mb-4">
                        <label for="private">
                            <input type="hidden" name="private" value="0">
                            <input type="checkbox" name="private" id="private" class="ml-3 hidden-checkbox" value="1">
                            <span class="custom-checkbox"></span>
                            Private
                        </label>

                        @if ($errors->has('private'))
                        <span class="error">
                            {{ $errors->first('private') }}
                        </span>
                        @endif
                    </div>

                    <div class="form-group d-flex align-items-start">
                        <label class="pr-4 mt-1">Tags: </label>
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
                </div>
            </div>
            </form>
    </div>
</section>

@endsection

@extends('layouts.app')

<head>
    <link href="{{ url('css/event.css') }}" rel="stylesheet">
    <script src="{{ asset('js/create_edit_event.js') }}" defer ></script>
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
                        <label for="event_image" class="form-label d-flex align-items-center gap-6">Event Images
                            <span class="contextual-help-parent">
                                <svg class="w-[20px] h-[20px] text-gray-800 dark:text-white contextual-help-subject" aria-hidden="true" xmlns="http://www.w3.org/2000/svg" width="24" height="24" fill="none" viewBox="0 0 24 24">
                                    <path stroke="currentColor" stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9.529 9.988a2.502 2.502 0 1 1 5 .191A2.441 2.441 0 0 1 12 12.582V14m-.01 3.008H12M21 12a9 9 0 1 1-18 0 9 9 0 0 1 18 0Z"/>
                                </svg>
                                <div class="contextual-help contextual-help-left"><p>For multiple images you must select them all in one go.</p><p>Hold the CTRL key and click on the images you want.</p></div>
                            </span>
                        </label>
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

                    <div class="form-group mb-0">
                        <label for="capacity" class="d-flex gap-6 align-items-center">
                            Capacity
                            <span class="contextual-help-parent">
                                <svg class="w-[20px] h-[20px] text-gray-800 dark:text-white contextual-help-subject" aria-hidden="true" xmlns="http://www.w3.org/2000/svg" width="24" height="24" fill="none" viewBox="0 0 24 24">
                                    <path stroke="currentColor" stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9.529 9.988a2.502 2.502 0 1 1 5 .191A2.441 2.441 0 0 1 12 12.582V14m-.01 3.008H12M21 12a9 9 0 1 1-18 0 9 9 0 0 1 18 0Z"/>
                                </svg>         
                                <div class="contextual-help">
                                    <p><strong class="text-danger">Read Carefully</strong></p>
                                    <p>Set your event's capacity here. </p> 
                                    <p>Leaving it blank makes it unlimited and setting a limit means there will be tickets for your event. </p>
                                    <p>After creating the event, you can't change from unlimited to limited or vice-versa.</p>
                                </div>
                            </span>
                        </label>
                        <input type="number" name="capacity" id="capacity" value="{{ old('capacity') }}" placeholder="Max number of attendees if wanted">
                        @if ($errors->has('capacity'))
                        <span class="error">
                            {{ $errors->first('capacity') }}
                        </span>
                        @endif
                    </div>

                    <div class="form-group" id="price-container" style="display: none; margin-left: 20px;">
                        <label for="price" class="fs-4 mr-6 d-flex gap-6 align-items-center">
                            Ticket Price €
                            <span class="contextual-help-parent">
                                <svg class="w-[20px] h-[20px] text-gray-800 dark:text-white contextual-help-subject" aria-hidden="true" xmlns="http://www.w3.org/2000/svg" width="24" height="24" fill="none" viewBox="0 0 24 24">
                                    <path stroke="currentColor" stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9.529 9.988a2.502 2.502 0 1 1 5 .191A2.441 2.441 0 0 1 12 12.582V14m-.01 3.008H12M21 12a9 9 0 1 1-18 0 9 9 0 0 1 18 0Z"/>
                                </svg>         
                                <div class="contextual-help">
                                    <p><strong class="text-danger">Read Carefully</strong></p>
                                    <p>Set the price of your tickets here. </p>
                                    <p>Every event with a limited capacity has tickets. </p>
                                    <p>Only a <strong style="color:goldenrod">verified host</strong> can have an event with a price greater than <strong>0 €</strong>.</p>
                                </div>
                            </span>
                        
                        <input class="mt-3" type="number" name="price" id="price" value="0" placeholder="Price for each ticket" style="width: 80px;"
                            @if (!Auth::user()->verified_host) disabled @endif>
                        @if ($errors->has('price'))
                            <span class="error">{{ $errors->first('price') }}</span>
                        @endif
                        </label>
                    </div>

                    <div class="form-group mt-6 mb-4">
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
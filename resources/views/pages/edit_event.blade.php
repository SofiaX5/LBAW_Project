@if (Auth::guard('admin')->check())
    @php $layout = 'layouts.admin'; @endphp
@else
    @php $layout = 'layouts.app'; @endphp
@endif

@extends($layout)

<head>
    <link href="{{ url('css/event.css') }}" rel="stylesheet">
    <link href="{{ url('css/single_event.css') }}" rel="stylesheet">
    <script src="{{ asset('js/create_edit_event.js') }}" defer></script>
</head>

@section('title', '{{ $event->name }}')

@section('content')

<section id="edit_event">
    <div id="edit_event_form" class="container-content">
        <div class="d-flex justify-content-between align-items-center mt-2 h-[45px]">
            <h1 class="title-forms fw-bold mb-4"> Edit Event </h1>
            
            @if (Auth::guard('admin')->check())
            <form action="{{ route('admin.events.destroy', ['id' => $event->id]) }}" method="POST" onsubmit="return confirm('Are you sure you want to cancel the event?')">
            @else
            <form action="{{ route('events.destroy', ['id' => $event->id]) }}" method="POST" onsubmit="return confirm('Are you sure you want to cancel the event?')">
            @endif
                @csrf
                @method('DELETE')
                <button type="submit" class="button delete-button d-flex align-items-center h-[35px] fs-6 mt-6 mr-6"> Cancel Event </button>
            </form>
            {{-- MELHORAR ISTO DEPOIS !!!!!!!!!!!!!!!!!!!!!!!!!!!!!!!!!!!!!!!!!!! --}}
            @if(session('error'))
                <div class="alert alert-danger">
                    {{ session('error') }}
                </div>
            @endif
        </div>

        @if (Auth::guard('admin')->check())
        <form method="POST" action="{{ route('admin.events.update', ['id' => $event->id]) }}" enctype="multipart/form-data">
        @else
        <form method="POST" action="{{ route('events.update', ['id' => $event->id]) }}" enctype="multipart/form-data">
        @endif
        {{ csrf_field() }}
        <input type="hidden" name="_method" value="PUT">

            <div class="d-flex justify-content-around flex-md-row flex-sm-column flex-column gap-6">
                <div class="d-flex flex-column">
                    <div id="images-container">
                        @if (count($event->images()->get()) == 0)
                            <img clss="image" src="/icons/event.png" alt="Event Image">
                        @elseif(count($event->images()->get()) == 1)
                            <div class="edit-image-container">
                                <input type="checkbox" class="carousel-delete-hidden" name="carousel-delete-0" id="carousel-delete-0" value="{{ $event->images()->first()->url }}">
                                <label for="carousel-delete-0" class="carousel-delete carousel-delete-unchecked button">
                                    <svg class="w-[35px] h-[35px] text-gray-800 dark:text-white" aria-hidden="true" xmlns="http://www.w3.org/2000/svg" width="24" height="24" fill="none" viewBox="0 0 24 24">
                                        <path stroke="currentColor" stroke-linecap="round" stroke-linejoin="round" stroke-width="1.7" d="M5 7h14m-9 3v8m4-8v8M10 3h4a1 1 0 0 1 1 1v3H9V4a1 1 0 0 1 1-1ZM6 7h12v13a1 1 0 0 1-1 1H7a1 1 0 0 1-1-1V7Z"/>
                                    </svg>
                                </label>
                                <img class="image" src="{{ asset('storage/' . $event->images()->first()->url) }}" alt="Event Image">
                            </div>
                        @else
                            <div id="carouselExampleIndicators" class="carousel carousel-dark slide">
                                <div class="carousel-indicators">
                                    @for ($i = 0; $i < count($event->images()->get()); $i++)
                                        @if($i == 0)
                                            <button type="button" class="active indicator-color" data-bs-target="#carouselExampleIndicators" data-bs-slide-to="{{ $i }}" aria-current="true" aria-label="Slide {{ $i+1 }}"></button>
                                        @else
                                            <button type="button" class="indicator-color" data-bs-target="#carouselExampleIndicators" data-bs-slide-to="{{ $i }}" aria-label="Slide {{ $i+1 }}"></button>
                                        @endif
                                    @endfor
                                </div>
                                <div class="carousel-inner">
                                    @for ($i = 0; $i < count($event->images()->get()); $i++)
                                        @if($i == 0)
                                        <div class="carousel-item active ml-[5vw]"">
                                        @else
                                        <div class="carousel-item ml-[5vw]"">
                                        @endif
                                            <input type="checkbox" class="carousel-delete-hidden" name="carousel-delete-{{ $i }}" id="carousel-delete-{{ $i }}" value="{{ $event->images()->get()[$i]->url }}">
                                            <label for="carousel-delete-{{ $i }}" class="carousel-delete carousel-delete-unchecked button">
                                                <svg class="w-[35px] h-[35px] text-gray-800 dark:text-white" aria-hidden="true" xmlns="http://www.w3.org/2000/svg" width="24" height="24" fill="none" viewBox="0 0 24 24">
                                                    <path stroke="currentColor" stroke-linecap="round" stroke-linejoin="round" stroke-width="1.7" d="M5 7h14m-9 3v8m4-8v8M10 3h4a1 1 0 0 1 1 1v3H9V4a1 1 0 0 1 1-1ZM6 7h12v13a1 1 0 0 1-1 1H7a1 1 0 0 1-1-1V7Z"/>
                                                </svg>
                                            </label>
                                            <img src="{{ asset('storage/' . $event->images()->get()[$i]->url) }}" class="d-block w-100 image" alt="Event Image">
                                        </div>
                                    @endfor
                                </div>
                                <button class="carousel-control-prev carousel-control m-3 button" type="button" data-bs-target="#carouselExampleIndicators" data-bs-slide="prev">
                                    <span class="carousel-control-prev-icon" aria-hidden="true"></span>
                                    <span class="visually-hidden">Previous</span>
                                </button>
                                <button class="carousel-control-next carousel-control m-3 button" type="button" data-bs-target="#carouselExampleIndicators" data-bs-slide="next">
                                    <span class="carousel-control-next-icon" aria-hidden="true"></span>
                                    <span class="visually-hidden">Next</span>
                                </button>
                            </div>
                        @endif
                    </div>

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
                        <label for="name">Event Name: </label>
                        <input type="text" name="name" placeholder="Name" id="name" value="{{ $event->name }}">
                        @if ($errors->has('name'))
                        <span class="error">
                            {{ $errors->first('name') }}
                        </span>
                        @endif
                    </div>

                    <div class="form-group">
                        <label for="description">Description:</label>
                        <textarea name="description" id="description" placeholder="About what..." class="fs-4 mt-1 mb-3 p-2" cols="100" rows="40">{{ $event->description }}</textarea>
                        @if ($errors->has('description'))
                        <span class="description">
                            {{ $errors->first('description') }}
                        </span>
                        @endif
                    </div>

                    <div class="form-group">
                        <label for="date_time">Date & Time: </label>
                        <input type="datetime-local" name="date_time" id="date_time" value="{{ \Carbon\Carbon::parse($event->date_time)->format('Y-m-d\TH:i') }}" title="You can't create an event in the past">
                        @if ($errors->has('date_time'))
                        <span class="error">
                            {{ $errors->first('date_time') }}
                        </span>
                        @endif
                    </div>

                    <div class="form-group">
                        <label for="location">Location: </label>
                        <input type="text" name="location" id="location" placeholder="Place of event" value="{{ $event->location }}">
                        @if ($errors->has('location'))
                        <span class="error">
                            {{ $errors->first('location') }}
                        </span>
                        @endif
                    </div>

                    @if ($event->capacity)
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
                        <input type="number" name="capacity" id="capacity" placeholder="Max number of attendees if wanted" value="{{ $event->capacity }}" min="1" title="This field should be blank if you want your event to have an unlimited capacity">
                        @if ($errors->has('capacity'))
                        <span class="error">
                            {{ $errors->first('capacity') }}
                        </span>
                        @endif
                    </div>
                    @endif

                    @if ($event->capacity)
                    <div class="form-group" id="price-container" style="margin-left: 20px;">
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
                        <input type="number" class="mt-3" name="price" id="price" value="{{ $event->ticket_price}}" placeholder="Price for each ticket" style="width: 80px;"
                            @if (Auth::guard('admin')->check() || !Auth::user()->verified_host) disabled @endif>
                        @if ($errors->has('price'))
                            <span class="error">{{ $errors->first('price') }}</span>
                        @endif
                        </label>
                    </div>
                    @endif

                    <div class="form-group">
                        <label for="private">
                            @if($event->private)
                            <input type="checkbox" name="private" id="private" class="hidden-checkbox" checked>
                            @else
                            <input type="checkbox" name="private" id="private" class="hidden-checkbox">
                            @endif
                            <span class="custom-checkbox"></span>
                            Private
                        </label>
                    </div>

                    <div class="form-group">
                        <label for="tags">Tags:</label><br>
                        <div class="d-flex flex-wrap gap-3">
                            @foreach ($tags as $tag)
                                <div class="tag">
                                    <input type="checkbox" name="tags[]" value="{{ $tag->id }}" 
                                        {{ in_array($tag->id, old('tags', $selectedTags)) ? 'checked' : '' }}>
                                    <p class="fs-5 fw-bold"> {{ $tag->name }} </p>
                                </div>
                            @endforeach
                        </div>
                    </div>

                    <div class="d-flex justify-content-center mt-6">
                        <button class="button" type="submit">Save Changes</button>
                    </div>
                </div>
            </div>
        </form>
    </div>
</section>
@endsection

@push('scripts')
<script defer>
    window.onload = function() {
        const labels = document.querySelectorAll('.carousel-delete');
        labels.forEach(label => {
            label.addEventListener('click', () => {
                var id = label.htmlFor;
                id = id.split("-");
                id = id[2];
                
                var checkbox = document.querySelector(('#carousel-delete-').concat(id));

                if (checkbox.checked) {
                    label.classList.remove('carousel-delete-checked');
                    label.classList.add('carousel-delete-unchecked');
                }
                else {
                    label.classList.add('carousel-delete-checked');
                    label.classList.remove('carousel-delete-unchecked');
                }
            });
        });
    }
</script>
@endpush

@if (Auth::guard('admin')->check())
    @php $layout = 'layouts.admin'; @endphp
@else
    @php $layout = 'layouts.app'; @endphp
@endif

@extends($layout)

<head>
    <link href="{{ url('css/poll.css') }}" rel="stylesheet">
    <link href="{{ url('css/single_event.css') }}" rel="stylesheet">
    <link href="{{ url('css/event.css') }}" rel="stylesheet">
</head>

@section('title', 'GatherGo')

@section('content')

@if ($error)
    <div class="container-content d-flex h-75 text-center align-items-center justify-content-center">
        <div class="m-auto">
            <h2 class="display-5">This event doesn't exist.</h2>
        </div>
    </div>
@else
    @php
        $user_id = -1;
        $is_attendee = false;
        $is_admin = Auth::guard('admin')->check();
        $prefix = '';
        $new_comment = "none";
        $comments = "none";
        $is_old = (new \DateTime()) > $event->date_time;
        $is_host = false;
        $is_admin = false;
        if (Auth::check() || Auth::guard('admin')->check()) {
            $user_id = Auth::user() == null ? Auth::guard('admin')->getUser()->id : Auth::user()->id;
            $is_attendee = $event->attendees()->where('attendee_id', '=', $user_id)->first() != NULL;
            $prefix = '';
        
            if (Auth::check()) {
                $is_host = $user_id == $event->host_id;
            }

            if ($is_attendee || $user_id == $event->host_id) {
                $new_comment = "block";
                $comments = "block";
            }

            if (Auth::guard('admin')->check()) {
                $prefix = 'admin.';
                $comments = "block";
                $is_host = false;
                $is_attendee = false;
                $is_admin = true;
            }
        }
    @endphp
    @if ($is_admin || !$event->private || $is_attendee || $is_host || ($hasRequest))
        <div id="event-container" class="d-flex flex-md-row flex-sm-column flex-column justify-content-around gap-6">
            <div id="event-left" class="d-flex flex-column gap-6">
                @if (count($event->images()->get()) == 0)
                    <div class="d-flex justify-content-center">
                        <div id="imagees-container" class="d-flex justify-content-center">
                            <img class="imagee" src="/icons/event.png" alt="Event Image">
                        </div>
                    </div>
                @elseif(count($event->images()->get()) == 1)
                    <div class="d-flex justify-content-center">
                        <div id="imagees-container">
                            <img class="imagee" src="{{ asset('storage/' . $event->images()->first()->url) }}" alt="Event Image">
                        </div>
                    </div>
                @else
                    <div id="images-container">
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
                                    <div class="carousel-item active ml-[5vw]">
                                    @else
                                    <div class="carousel-item ml-[5vw]">
                                    @endif
                                        <img class="image" src="{{ asset('storage/' . $event->images()->get()[$i]->url) }}" alt="Event Image">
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
                    </div>
                @endif
                
                <div id="event-buttons" class="d-flex justify-content-evenly w-100">
                    @if (!$is_host)
                        @if (Auth::check())
                            @if(!$is_old)
                                <div>
                                    <form>
                                        {{ csrf_field() }}
                                        <input type="hidden" name="event_id" id="event_id" value="{{ $event->id }}">
                                        <input type="hidden" name="user_id" id="user_id" value="{{ $user_id }}">
                                        @if (empty($event->capacity) || $is_attendee || ($event->capacity && !$is_attendee && count($event->attendees) < $event->capacity))
                                        <button type="button" id="join-leave-event" class="button">
                                            @if($event->capacity)
                                                @if (!$is_attendee)
                                                        @if (empty($event->ticket_price))
                                                            Get Ticket
                                                        @else
                                                            Buy Ticket
                                                        @endif
                                                @else
                                                    Refund Ticket
                                                @endif
                                            @else
                                                @if (!$is_attendee)
                                                    Join Event
                                                @else
                                                    Leave Event
                                                @endif
                                            @endif
                                        </button>
                                        @else
                                        <div class="sold-out d-flex justify-content-center align-items-center medium"> Sold Out </div>
                                        @endif
                                        <div id="success-message" class="position absolute h3"></div>
                                    </form>
                                </div>
                            @endif

                            <div><a class="button" href="#" onclick="document.getElementById('report-modal').style.display='flex'; return false;">Report Event</a></div>
                        @else
                            @if(!$is_old && !$is_admin)
                                <div><a class="button" href="{{ route('login.form') }}"> Join Event </a></div>
                            @endif
                        @endif
                    @endif
                    @if ($is_host)
                        <div><a id="b" class="button" href="{{ route('events.manage_attendees', ['id' => $event->id]) }}"> Manage Attendees </a></div>
                    @endif
                    <div id="list-attendees-container" style="display: {{ $is_attendee || $is_admin ? 'block' : 'none' }}"> 
                        <a id="list-attendees-button" class="button" href="{{ route('events.list_attendees', ['id' => $event->id]) }}"> See Attendees List </a>
                    </div>
                </div>

                <div id="report-modal" class="report" style="display: none;">
                    <div id="modal-content" class="report-content container-content">
                        <h2 class="fs-2 mb-3 medium">Report Event</h2>
                        <form action="{{ route('events.report', $event->id) }}" method="POST">
                            @csrf
                            <textarea class="fs-4 mt-1 mb-3 p-2" name="message" placeholder="Describe the issue..." required> </textarea>
                            <div class="d-flex justify-content-center gap-6 mt-3">
                                <button class="button fs-5 d-flex align-items-center h-[40px]" type="button" onclick="document.getElementById('report-modal').style.display='none';">Cancel</button>
                                <button class="button fs-5 d-flex align-items-center h-[40px]" type="submit">Submit Report</button>
                            </div>
                        </form>
                    </div>
                </div>
            </div>

            <div id="event-content" class="d-flex flex-column justify-content-start">
                <div class="d-flex justify-content-between align-items-center gap-6">
                    <div class="d-flex align-items-center gap-4">
                        <h1 id="event-name" class="fw-bold mb-2"> {{ $event->name }} </h1>

                        <span id="event-privacy" class="mb-6 contextual-help-parent">
                            @if ($event->private)
                                <svg class="w-[48px] h-[48px] text-gray-800 dark:text-black contextual-help-subject" aria-hidden="true" xmlns="http://www.w3.org/2000/svg" width="24" height="24" fill="none" viewBox="0 0 24 24">
                                    <path stroke="currentColor" stroke-linecap="round" stroke-linejoin="round" stroke-width="1.4" d="M12 14v3m-3-6V7a3 3 0 1 1 6 0v4m-8 0h10a1 1 0 0 1 1 1v7a1 1 0 0 1-1 1H7a1 1 0 0 1-1-1v-7a1 1 0 0 1 1-1Z"/>
                                </svg>
                                <div class="contextual-help"><p>This event is private</p></div>
                            @else
                                <svg class="w-[48px] h-[48px] text-gray-800 dark:text-black contextual-help-subject" aria-hidden="true" xmlns="http://www.w3.org/2000/svg" width="24" height="24" fill="none" viewBox="0 0 24 24">
                                    <path stroke="currentColor" stroke-linecap="round" stroke-linejoin="round" stroke-width="1.4" d="M10 14v3m4-6V7a3 3 0 1 1 6 0v4M5 11h10a1 1 0 0 1 1 1v7a1 1 0 0 1-1 1H5a1 1 0 0 1-1-1v-7a1 1 0 0 1 1-1Z"/>
                                </svg>
                                <div class="contextual-help"><p>This event is public</p></div>
                            @endif
                        </span>
                    </div>  

                    @if((Auth::check() && $user_id == $event->host_id) || Auth::guard('admin')->check())
                        <span id="event_edit" class="mb-6 ml-6">
                            @if($is_old)
                                <a href="#" class="contextual-help-parent">
                                    <svg class="w-[48px] h-[48px] text-gray-800 dark:text-black contextual-help-subject" aria-hidden="true" xmlns="http://www.w3.org/2000/svg" width="24" height="24" fill="none" viewBox="0 0 24 24">
                                        <path stroke="currentColor" stroke-linecap="round" stroke-linejoin="round" stroke-width="1.4" d="m14.304 4.844 2.852 2.852M7 7H4a1 1 0 0 0-1 1v10a1 1 0 0 0 1 1h11a1 1 0 0 0 1-1v-4.5m2.409-9.91a2.017 2.017 0 0 1 0 2.853l-6.844 6.844L8 14l.713-3.565 6.844-6.844a2.015 2.015 0 0 1 2.852 0Z"/>
                                    </svg>
                                    <div class="contextual-help"><p>This event has already ended.</p><p>It is no longer editable</p></div>
                                </a>
                            @else
                                <a href="{{ route($prefix . 'events.edit', ['id' => $event->id]) }}" class="contextual-help-parent">
                                    <svg class="w-[48px] h-[48px] text-gray-800 dark:text-black contextual-help-subject" aria-hidden="true" xmlns="http://www.w3.org/2000/svg" width="24" height="24" fill="none" viewBox="0 0 24 24">
                                        <path stroke="currentColor" stroke-linecap="round" stroke-linejoin="round" stroke-width="1.4" d="m14.304 4.844 2.852 2.852M7 7H4a1 1 0 0 0-1 1v10a1 1 0 0 0 1 1h11a1 1 0 0 0 1-1v-4.5m2.409-9.91a2.017 2.017 0 0 1 0 2.853l-6.844 6.844L8 14l.713-3.565 6.844-6.844a2.015 2.015 0 0 1 2.852 0Z"/>
                                    </svg>
                                    <div class="contextual-help"><p>Edit event information</p></div>
                                </a>
                            @endif
                        </span>
                    @endif
                </div>
                @if ($event->host_id != null)
                    @if (Auth::guard('admin')->check())
                        <a id="event-host" class="mb-2" href="{{ route('admin.users.show', ['id' => $event->host_id]) }}">
                    @else
                        <a id="event-host" class="mb-2" href="{{ route('users.show', ['id' => $event->host_id]) }}">
                    @endif
                            <h2> <span class="fw-bold"> By: </span> {{ $event->findHost($event->host_id)->username }} </h2>
                        </a>
                @endif
                <p id="event-description"> {{ $event->description }}</p>
                
                <div id="event-info" class="d-flex justify-content-around align-items-center gap-6 mt-6">
                    @php
                        $date_time = explode(' ', $event->date_time);
                        $date = $date_time[0];
                        $time = $date_time[1];

                        $dateParts = explode('-', $date);
                        $date2 = $dateParts[2] . '/' . $dateParts[1] . '/' . $dateParts[0];   // Day/Month/Year

                        $time2 = substr($time, 0, 2) . 'h' . substr($time, 3, 2);   // Hour h Minute
                    @endphp

                    <div class="event-pair">
                        <span>
                            <svg class="w-[48px] h-[48px] text-gray-800 dark:text-black" fill="none" viewBox="0 0 24 24" stroke-width="1.6" stroke="currentColor">
                                <path stroke-linecap="round" stroke-linejoin="round" d="M6.75 3v2.25M17.25 3v2.25M3 18.75V7.5a2.25 2.25 0 0 1 2.25-2.25h13.5A2.25 2.25 0 0 1 21 7.5v11.25m-18 0A2.25 2.25 0 0 0 5.25 21h13.5A2.25 2.25 0 0 0 21 18.75m-18 0v-7.5A2.25 2.25 0 0 1 5.25 9h13.5A2.25 2.25 0 0 1 21 11.25v7.5" />
                            </svg>
                        </span>
                        <p>{{ $date2 }}</p>
                    </div>

                    <div class="event-pair">
                        <span>
                            <svg class="w-[48px] h-[48px] text-gray-800 dark:text-black" aria-hidden="true" width="24" height="24" fill="none" viewBox="0 0 24 24">
                                <path stroke="currentColor" stroke-linecap="round" stroke-linejoin="round" stroke-width="1.6" d="M12 8v4l3 3m6-3a9 9 0 1 1-18 0 9 9 0 0 1 18 0Z"/>
                            </svg>                      
                        </span>
                        <p>{{ $time2 }}</p>
                    </div>

                    <div class="event-pair">
                        <span>
                            <svg class="w-[48px] h-[48px] text-gray-800 dark:text-black" aria-hidden="true" width="24" height="24" fill="none" viewBox="0 0 24 24">
                                <path stroke="currentColor" stroke-linecap="round" stroke-linejoin="round" stroke-width="1.6" d="M12 13a3 3 0 1 0 0-6 3 3 0 0 0 0 6Z"/>
                                <path stroke="currentColor" stroke-linecap="round" stroke-linejoin="round" stroke-width="1.6" d="M17.8 13.938h-.011a7 7 0 1 0-11.464.144h-.016l.14.171c.1.127.2.251.3.371L12 21l5.13-6.248c.194-.209.374-.429.54-.659l.13-.155Z"/>
                            </svg>                                            
                        </span>
                        <p>{{ $event->location }}</p>
                    </div>

                    <div class="event-pair">
                        <span>
                            <svg width="48" height="48" viewBox="-0.2 -0.2 15.4 4.7">
                                <path stroke="currentColor" stroke-width="0.7" stroke-dasharray="none" fill-opacity="0" d="m 52.946196,69.714539 h 10.171111 a 0.5182748,0.5182748 45 0 1 0.518275,0.518275 v 1.608403 a 0.57045841,0.57045841 135 0 1 -0.570458,0.570458 l -10.125604,0 a 0.42292157,0.42292157 45 0 1 -0.422922,-0.422922 v -1.844616 a 0.42959829,0.42959829 135 0 1 0.429598,-0.429598 z" transform="matrix(1.3184863,0,0,1.4096403,-69.066286,-98.096386)"/>
                                <path stroke="currentColor" stroke-width="0.7" stroke-dasharray="none" fill="currentColor" d="m 53.048649,69.716751 h 6.615849 v 2.692459 h -6.762059 a 0.38360206,0.38360206 45 0 1 -0.383602,-0.383602 v -1.779045 a 0.52981231,0.52981231 135 0 1 0.529812,-0.529812 z" transform="matrix(1.3184863,0,0,1.4096403,-69.066286,-98.096386)"/>
                            </svg>
                        </span>
                        <p id="event-capacity">
                            @if ($event->capacity) {{ count($event->attendees) }}/{{ $event->capacity }}
                            @else Unlimited
                            @endif
                        </p>
                    </div>
                </div>

                @if (!$event->tags->isEmpty())
                <div class="d-flex align-items-center gap-3 mt-6 pt-6">
                    <h2 class="fw-bold fs-2">Tags:</h2> 
                    @foreach ($event->tags as $tag)
                        <p id="tag-event" class="tag fs-4 fw-bold"> {{ $tag->name }} </p>
                    @endforeach
                </div>
                @endif

                <div class="mt-4" id="inviteSection"></div>
            </div>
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

        <div id="second-container" class="d-flex gap-6">
            <div id="poll-container" class="container-content flex-column p-5 gap-6 w-50" style="display: {{(Auth::guard('admin')->check() || $is_attendee || $event->host_id == $user_id) ? 'block' : 'none'}}">
                <h3 class="fs-1 fw-bold"> Polls </h3>
                @if ($event->polls->count() != 0)
                <div class="events-container">
                    <div class="row row-cols-1 row-cols-sm-1 row-cols-md-2 row-cols-lg-3 g-5 p-3">
                        @forelse($event->polls as $poll)
                            <div class="card poll-answers" id="poll-{{ $poll->id }}-answers" style="display: {{(Auth::guard('admin')->check() || $poll->answered($user_id) || $event->host_id == $user_id) ? 'block' : 'none'}}">
                                <div class="d-flex justify-content-between align-items-center">
                                    <h1 class="fs-2 pb-6 poll-title text-center">{{ $poll->question }}</h1>
                                    @if (($is_admin || $is_host) && !$is_old)
                                        <form action="{{ route($prefix .'polls.destroy', ['id' => $poll->id]) }}" method="POST" onsubmit="return confirm('Are you sure you want to delete this poll?');">
                                            {{ csrf_field() }}
                                            @method('DELETE')
                                            <button type="submit" class="button delete-button delete-poll-button d-flex justify-content-center align-items-center pl-4 pr-4">
                                                <svg class="w-[20px] h-[20px]" aria-hidden="true" xmlns="http://www.w3.org/2000/svg" width="24" height="24" fill="none" viewBox="0 0 24 24">
                                                    <path stroke="white" stroke-linecap="round" stroke-linejoin="round" stroke-width="1.7" d="M5 7h14m-9 3v8m4-8v8M10 3h4a1 1 0 0 1 1 1v3H9V4a1 1 0 0 1 1-1ZM6 7h12v13a1 1 0 0 1-1 1H7a1 1 0 0 1-1-1V7Z"/>
                                                </svg>
                                            </button>
                                        </form>
                                    @endif
                                </div>
                                @php
                                    $totalVotes = $poll->results->sum('answers_count');
                                @endphp
                                @foreach($poll->options as $option)
                                    @php
                                        $percentage = $totalVotes > 0
                                            ? round(($option->answers_count / $totalVotes) * 100)
                                            : 0;
                                    @endphp
                                    <div option-id="{{ $option->id }}" class="d-flex align-items-center mb-2">
                                        <span class="me-2">{{ $option->name }}</span>
                                            <div class="progress flex-grow-1" style="height: 20px;">
                                                <div class="progress-bar poll-bar" role="progressbar" style="width: {{ $percentage }}%;" aria-valuenow="{{ $percentage }}" aria-valuemin="0" aria-valuemax="100"> {{ $percentage }}% </div>
                                            </div>
                                        <span class="total ms-2">{{ $option->answers_count }} votes</span>
                                    </div>
                                @endforeach
                            </div>
                            <div class="card poll" id="poll-{{ $poll->id }}" style="display: {{(!(Auth::guard('admin')->check() || $poll->answered($user_id)|| $event->host_id == $user_id)) ? 'block' : 'none'}}">
                                <div class="d-flex justify-content-between align-items-center">
                                    <h1 class="fs-2 pt-1 pb-3 poll-title poll-title-interactive text-center">{{ $poll->question }}</h1>
                                </div>
                                @foreach ($poll->options as $option)
                                    <div>
                                        <button class="poll-option-button" id="option-{{ $option->id }}" value="{{ $option->id }}">
                                            {{ $option->name }}
                                        </button>
                                    </div>
                                @endforeach
                            </div>
                        @empty
                        @endforelse
                    </div>
                </div>
                @else
                    <p class="fs-4">No polls created for this event yet.</p>
                @endif 

                @if ($is_host)
                    <div id="create-poll" class="d-flex flex-column justify-content-center align-items-center mt-6 p-6">
                        <div class="col-md-8">
                            <h1 class="fs-2 fw-bold text-center mb-5">Create a New Poll</h1>
                            <form id="poll-form" method="POST" action="{{ route('polls.store') }}">
                                {{ csrf_field() }}
                                <input type="hidden" name="event_id" value="{{ $event->id }}">

                                <div class="mb-6">
                                    <label for="question" class="form-label">Poll Question:</label>
                                    <input type="text" class="form-control @error('question') is-invalid @enderror" id="question" name="question" required>
                                    @error('question')
                                        <div class="invalid-feedback">{{ $message }}</div>
                                    @enderror
                                </div>

                                <div id="options-section" class="mb-3">
                                    <label class="form-label">Options:</label>
                                    <div class="input-group mb-2">
                                        <input type="text" class="form-control @error('options.*') is-invalid @enderror" name="options[]" placeholder="Add" required>
                                    </div>
                                    <div class="input-group mb-2">
                                        <input type="text" class="form-control @error('options.*') is-invalid @enderror" name="options[]" placeholder="Add" required>
                                    </div>
                                    <div id="poll-buttons" class="d-flex gap-6 justify-content-between mt-3">
                                        <button type="button" id="add-option" class="button">Add Option</button> 
                                        <button type="button" id="remove-option" class="button delete-button" style="display: none">Remove Option</button>
                                        <button type="submit" class="button">Create Poll</button>
                                    </div>
                                    @error('options.*')
                                        <div class="invalid-feedback">{{ $message }}</div>
                                    @enderror
                                </div>
                            </form>
                        </div>
                    </div>
                @endif
            </div>

            <div id="comments-container" class="container-content flex-column p-5 gap-6 w-50" style="display: {{$comments}}">
                <div class="d-flex align-items-center gap-6">
                    <h3 class="fs-1 fw-bold">Comments</h3>
                    <p id="comment-number" class="fs-3 medium mt-1"> {{ $event->comments()->count(); }}</p>
                </div>

                <div id="new-comment-container" style="display: {{$new_comment}}">
                    <div class="d-flex align-items-center justify-content-between gap-6">
                        <h3 class="fs-2 medium" id="new-comment-title"> </h3>
                        <button class="stop-button medium" id="new-comment-button" style="display: none;"> Stop replying </button>
                    </div>    
                    <div class="m-3">
                        <form action="{{ route('comments.store') }}" method="post" id="new-comment-form" enctype="multipart/form-data">
                            {{ csrf_field() }}
                            <input type="hidden" name="author_id" id="author_id" value="{{ Auth::user()?->id }}">
                            <input type="hidden" name="event_id" id="event_id" value="{{ $event->id }}">
                            <div id="comment-box" class="d-flex flex-column p-4">
                                <textarea id="comment" class="fs-3" name="comment" cols="30" rows="10" placeholder="Add your comment..." style="height: 10px; resize: none;" required></textarea>
                                <div class="d-flex justify-content-between align-items-center gap-6 mt-4">
                                    <input id="comment_image" class="form-control w-50" type="file" name="comment_image">
                                    <button class="button fs-4 h-[35px] d-flex align-items-center justify-content-center gap-2" type="submit">
                                        Post 
                                        <img class="w-[15px] h-[15px] ml-1" src="/icons/send.png" alt="Send Icon">
                                    </button>
                                </div>
                            </div>
                        </form>
                        @if ($errors->has('comment'))
                        <span class="error">
                            {{ $errors->first('comment') }}
                        </span>
                        @endif
                    </div>  
                </div>

                @if ($event->comments->isEmpty())
                    <h3 class="ml-6 fs-2 medium">No Comments</h3>
                @else
                <div id="comment-container" class="ml-2 mr-2 p-1">
                    <div class="pr-2" id="comments">
                        @forelse ($event->comments()->whereNotIn('id', DB::table('reply')->select('reply_id'))->orderBy('date_time', 'desc')->get() as $comment)
                            @include('partials.comment', $comment)
                        @empty 
                        @endforelse
                    </div>
                </div>
                @endif
            </div>
        </div>
    @else
        <div class="container-content d-flex h-75 text-center align-items-center justify-content-center">
            <div class="m-auto">
                <h2 class="display-5"> This is a private event. </h2>
                <br><br>
                @if ($event->hasPassed())
                    <button id="" class="button" class="mt-3"> Event has already passed </button>
                @else
                    <button id="sendRequestButton" class="button" class="mt-3"> Request to Join </button>
                @endif
                <p id="requestMessage" class="mb-1"></p>
            </div>
        </div>
    @endif
@endif

@endsection

@if (!$error)
    @push('scripts')
    <script defer>
    function buttonSwitch(button, message) {
        document.querySelector("#join-leave-event").textContent = button;
        var message_box = document.querySelector("#success-message");
        message_box.innerHTML = message;
        message_box.style.display = "flex";
        message_box.style.flexDirection = "column";
        
        setTimeout(function() {
            message_box.style.display = "none";
        }, 3000); 
    }

    async function handleInvite(e) {
        e.preventDefault();
        const isAuthenticated = @json(Auth::check());
        if (!isAuthenticated) {
            // Redirect to login if not authenticated
            window.location.href = "{{ route('login.form') }}";
            return;
        }

        const username = usernameField.value.trim();
        if (!username) {
            inviteMessage.textContent = 'Please enter a username.';
            inviteMessage.style.color = 'red';
            return;
        }

        try {
            const csrfToken = document.querySelector('meta[name="csrf-token"]').getAttribute('content');

            const response = await fetch("{{ route('invites.send') }}", {
                method: 'POST',
                headers: {
                    'X-CSRF-TOKEN': csrfToken,
                    'Content-Type': 'application/json',
                },
                body: JSON.stringify({
                    username: username,
                    event_id: {{ $event->id }},
                }),
            });

            const responseData = await response.json();
            if (responseData.status === "error") {
                inviteMessage.textContent = responseData.message;
                inviteMessage.style.color = 'red';
            } else if (responseData.status === "success") {
                inviteMessage.textContent = responseData.message;
                inviteMessage.style.color = 'green';
            }
        } catch (error) {
            inviteMessage.textContent = 'An error occurred. Please try again.';
            inviteMessage.style.color = 'red';
            console.error(error);
        }
    }

    async function handleRequest(e) {
        e.preventDefault();
        const isAuthenticated = @json(Auth::check());
        if (!isAuthenticated) {
            // Redirect to login if not authenticated
            window.location.href = "{{ route('login.form') }}";
            return;
        }

        try {
            const response = await fetch("{{ route('requests.send') }}", {
                method: 'POST',
                headers: {
                    'X-CSRF-TOKEN': '{{ csrf_token() }}',
                    'Content-Type': 'application/json',
                },
                body: JSON.stringify({
                    event_id: {{ $event->id }},
                }),
            });

            const responseData = await response.json();
            console.log(responseData); 
            if (responseData.status === "error") {
                requestMessage.textContent = responseData.message;
                requestMessage.style.color = 'red';
            } else if (responseData.status === "success") {
                requestMessage.textContent = responseData.message;
                requestMessage.style.color = 'green';
            }
        } catch (error) {
            console.log(1); 
            requestMessage.textContent = 'An error occurred. Please try again.';
            requestMessage.style.color = 'red';
            console.error(error);
        }
    }
    
    async function handlePollAnswer(option) {
        const option_id = option.value;
        const response = await fetch("{{ route('polls.answer') }}", {
            method: 'POST',
            headers: {
                'X-CSRF-TOKEN': '{{ csrf_token() }}',
                'Content-Type': 'application/json',
            },
            body: JSON.stringify({
                option_id: option_id,
            }),
        });

        const responseData = await response.json();
        if (responseData.status === 'success') {
            const poll = option.closest('.poll')
            const pollAnswers = poll.previousElementSibling;

            const optionDiv = pollAnswers.querySelector(`[option-id="${option_id}"]`);
            const progressBar = optionDiv.querySelector('.progress-bar');
            progressBar.style.width = `${responseData.percentage}%`;
            progressBar.setAttribute('aria-valuenow', responseData.percentage);
            progressBar.textContent = `${responseData.percentage}%`;
            const votes = optionDiv.querySelector('.total');
            votes.textContent = `${responseData.count} votes`;

            poll.style.display = 'none';
            pollAnswers.style.display = 'block';
        } else {
            alert('An error occurred. Please try again.');
        }
    }

    function editPress(id) {
        id = id.split("-");
        id = id[1];

        var edit_form = document.getElementById(('update-').concat(id));
        if (edit_form.style.display != "flex") edit_form.style.display = "flex";
        else edit_form.style.display = "none";

        var content = document.getElementById(('comment-content-').concat(id));
        
        if (content.style.display != "none") content.style.display = "none";
        else content.style.display = "block";

        edit_form.querySelector('textarea').focus();
    }

    window.onload = function() {
        var inviteSection = document.getElementById("inviteSection");
        const isAuthenticated = @json(Auth::check());
        const buf = 
            `<h2 class="mt-5"> Want to invite your friends? </h2>
            <div id="inviteField">
                <input type="text" id="usernameField" class="mt-3 mb-2" placeholder="Enter username">
                <p id="inviteMessage" class="mb-1"></p>
                <div class="d-flex justify-content-center mt-1">
                    <button id="sendInviteButton" class="button" class="mt-3"> Invite </button>
                </div>
            </div>`;
        if (isAuthenticated && !@json(Auth::guard('admin')->check()) 
        && {{ (($is_attendee && !$event->private) || $event->host_id == $user_id) ? 'true' : 'false' }} 
        && {{ (!$is_old) ? 'true' : 'false' }}
        && {{ !$event->capacity ? 'true' : 'false' }}) { 
            inviteSection.innerHTML = buf; 
        }

        // See attendees list
        const list_attendees_container = document.getElementById("event-buttons");

        // Joining and leaving events javascript
        const storeTicketRoute = "{{ route('tickets.store') }}"; 
        const refundTicketRoute = "{{ route('tickets.refund') }}"; 
        const isLimited = {{ $event->capacity ? 'true' : 'false' }};
        const button = document.getElementById("join-leave-event");
        if (button) {
            
            button.addEventListener("click", async function(e) {
                e.stopPropagation();
                e.preventDefault();

                let route = "";
                let response;

                if (isLimited) {
                    route = "{{ route('events.buyTicket', ['id' => $event->id, 'user_id' => $user_id]) }}";
                    window.location.href = route; 
                } else {
                    response = await fetch("{{ route('events.attend.update', ['id' => $event->id, 'user_id' => $user_id]) }}", {
                        method: "GET",
                        headers: {},
                    });
                }
                
                const new_comment = document.querySelector("#new-comment-container");
                const comments = document.querySelector("#comments-container");
                const polls = document.getElementById("poll-container");
                const list_attendees_button = document.querySelector('#list-attendees-container');

                response = await response.json();

                if (response["error"] == undefined) {
                    if (response['joined']) {
                        if ({{ !$event->private ? 'true' : 'false'}}) {
                            inviteSection.innerHTML = buf; // if statement acts as a failsafe
                            const sendInviteButton = document.getElementById('sendInviteButton');
                            sendInviteButton.addEventListener('click', handleInvite)
                        }
                        list_attendees_button.style.display = 'block';
                        message = "<p style=\"color: green;\">You have successfully joined this event.</p>";
                        if (response['google'] == 'added_to_calendar') message += "<p style=\"color: green;\">We added this event to your Google Calendar.</p>";
                        buttonSwitch("Leave Event", message);
                        new_comment.style.display = "block";
                        comments.style.display = "block";
                        polls.style.display = "block";
                    } else {
                        list_attendees_button.style.display = 'none';
                        inviteSection.innerHTML = ``;
                        message = "<p style=\"color: green;\">You have successfully left this event.</p>";
                        if (response['google'] == 'removed_from_calendar') message += "<p style=\"color: green;\">We removed this event from your Google Calendar.</p>";
                        else if (response['google'] == 'failed_to_remove_from_calendar') message += "<p style=\"color: red;\">Sorry. We couldn't remove this event from your Google Calendar. :(</p>";
                        buttonSwitch("Join Event", message);
                        new_comment.style.display = "none";
                        comments.style.display = "none";
                        polls.style.display = "none";

                        if ({{ $event->private ? 'true' : 'false'}}) {
                            location.reload();
                        }
                    }
                } else {
                    alert(response["error"]);
                    location.reload();
                }
            });
        }

        // Invites javascript
        const sendInviteButton = document.getElementById('sendInviteButton');
        const usernameField = document.getElementById('usernameField');
        const inviteMessage = document.getElementById('inviteMessage');

        // Send invite when clicking the button
        if (sendInviteButton) {
            sendInviteButton.addEventListener('click', handleInvite);
        }

        const sendRequestButton = document.getElementById('sendRequestButton');
        const requestMessage = document.getElementById('requestMessage');
        if (sendRequestButton) {
            sendRequestButton.addEventListener('click', handleRequest);
        }
        
        const pollOptions = document.querySelectorAll('.poll-option-button');
        pollOptions.forEach((option) => {
            option.addEventListener('click', () => {
                handlePollAnswer(option);
            });
        });

        var edits = document.querySelectorAll('.edit-comment-button');
        edits.forEach((edit) => {
            edit.addEventListener('click', () => {
                editPress(edit.id);
            });
        });

        var updates = document.querySelectorAll('.update-comment-button');
        updates.forEach((update) => {
            update.addEventListener('click', async function(e) {
                e.preventDefault();
                var id = update.id;
                id = id.split("-");
                id = id[2];

                var route = document.querySelector(('#update-route-').concat(id)).value;
                var new_comment = document.querySelector(('#new-comment-content-').concat(id)).value;
                var data = new URLSearchParams({ new_comment: new_comment,});
                var response = await fetch(route, {
                    method: "PUT",
                    headers: {
                        'X-CSRF-TOKEN': '{{ csrf_token() }}',
                        'Content-Type':'application/x-www-form-urlencoded',
                    },
                    body: data,
                });
               
                response = await response.json();
                if (response['success']) {
                    var edit_form = document.getElementById(('update-').concat(id));
                    edit_form.style.display = "none";

                    var content = document.getElementById(('comment-content-').concat(id));
                    content.innerHTML = '<p class="comment-content lead ml-[50px]">' + new_comment + '</p>';
                    content.style.display = "block";
                }
            });
        });

        var upvote_buttons = document.querySelectorAll('.upvote-button');
        upvote_buttons.forEach((upvote) => {
            upvote.addEventListener('click', async function(e) {
                e.preventDefault();
                var id = upvote.id;
                id = id.split("-");
                id = id[2];

                route = document.querySelector(('#route-').concat(id)).action;

                var response = await fetch(route, {
                    method: "GET",
                    headers: {},
                });

                response = await response.json();
                if (response['success']) {
                    up = document.querySelector(('#upvote-button-').concat(id));
                    down = document.querySelector(('#downvote-button-').concat(id));
                    count = document.querySelector(('#vote-count-').concat(id));

                    up.style.display = "none";
                    down.style.display = "block";
                    count.textContent = response['count'];
                }
            });
        });

        var downvote_buttons = document.querySelectorAll('.downvote-button');
        downvote_buttons.forEach((downvote) => {
            downvote.addEventListener('click', async function(e) {
                e.preventDefault();
                var id = downvote.id;
                id = id.split("-");
                id = id[2];

                route = document.querySelector(('#route-').concat(id)).action;

                var response = await fetch(route, {
                    method: "GET",
                    headers: {},
                });

                response = await response.json();
                if (response['success']) {
                    up = document.querySelector(('#upvote-button-').concat(id));
                    down = document.querySelector(('#downvote-button-').concat(id));
                    count = document.querySelector(('#vote-count-').concat(id));

                    up.style.display = "block";
                    down.style.display = "none";
                    count.textContent = response['count'];
                }
            });
        });

        var reply_buttons = document.querySelectorAll('.reply-comment-button');
        reply_buttons.forEach((reply_button) => {
            reply_button.addEventListener('click', () => {
                var id = reply_button.id;
                id = id.split("-");
                id = id[1];

                var route = document.querySelector(('#reply-route-').concat(id)).value;
                var form = document.querySelector('#new-comment-form');
                form.action = route;

                var comment = document.querySelector(('#comment-').concat(id));
                var username = comment.querySelector('.username');
                document.querySelector('#new-comment-title').textContent = ("Replying to ").concat(username.textContent);

                var new_comment_button = document.querySelector('#new-comment-button');
                new_comment_button.style.display = 'block';

                document.querySelector('#comment').focus();
            })
        })

        if (document.getElementById('add-option') != null) {
        document.getElementById('add-option').addEventListener('click', function() {
            const optionsSection = document.getElementById('options-section');
            const inputGroup = document.createElement('div');
            inputGroup.className = 'input-group mb-2';

            const input = document.createElement('input');
            input.type = 'text';
            input.name = 'options[]';
            input.placeholder = `Add`;
            input.className = 'form-control';
            input.required = true;

            inputGroup.appendChild(input);
            optionsSection.insertBefore(inputGroup, document.getElementById('poll-buttons'));

            if (optionsSection.children.length - 2 > 2) {
                document.getElementById('remove-option').style.display = 'block';
            }
            if (optionsSection.children.length - 2 >= 6) {
                document.getElementById('add-option').style.display = 'none';
            }
        });
        }

        if (document.getElementById('remove-option') != null) {
            document.getElementById('remove-option').addEventListener('click', function() {
                const optionsSection = document.getElementById('options-section');

                if (optionsSection.children.length - 2 <= 2) {
                    return;
                }
                optionsSection.removeChild(optionsSection.children[optionsSection.children.length - 3]);

                if (optionsSection.children.length - 2 <= 2) {
                    document.getElementById('remove-option').style.display = 'none';
                }
                if (optionsSection.children.length - 2 < 6) {
                    document.getElementById('add-option').style.display = 'block';
                }
            });
        }

        var new_comment_button = document.querySelector('#new-comment-button');
        new_comment_button.addEventListener('click', () => {
            var form = document.querySelector('#new-comment-form');
            form.action = "{{ route('comments.store') }}";

            document.querySelector('#new-comment-title').textContent = "";
            new_comment_button.style.display = 'none';

            document.querySelector('#comment').focus();
        });
    }
    </script>
    @endpush

@endif

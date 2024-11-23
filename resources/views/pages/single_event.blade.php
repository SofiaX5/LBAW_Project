@extends('layouts.app')

@section('title', '{{ $event->name }}')

@section('content')

<section id="event">
    @if (Auth::check())
        @php
            $user_id = Auth::user()->id;
            $attendee = $event->attendees?->where('attendee_id', '=', $user_id);
        @endphp
    @else
        @php
            $user_id = -1;
            $attendee = false;
        @endphp
    @endif

    @if ($event->private && !$attendee && $event->host_id != $user_id)
        <div class="not_allowed">
            <h2>You are not allowed to view this event.</h2>
        </div>
    @else
        {{-- Might become an image slider if there are multiple images --}}
        <div id="event_images">
            {{-- Missing some CSS to center the image and keep it inside the box --}}
            <img src="/images/{{ $event->images?->url }}" alt="">
        </div>

        <div id="event_content">
            <div id="event_header">
                <div id="event_header_first">
                    <h2 id="event_name">{{ $event->name }}</h2>
                    {{-- Add context clue --}}
                    <span>
                        @if ($event->privacy)
                            <svg class="w-[48px] h-[48px] text-gray-800 dark:text-black contextual_help_subject" aria-hidden="true" xmlns="http://www.w3.org/2000/svg" width="24" height="24" fill="none" viewBox="0 0 24 24">
                                <path stroke="currentColor" stroke-linecap="round" stroke-linejoin="round" stroke-width="1.4" d="M12 14v3m-3-6V7a3 3 0 1 1 6 0v4m-8 0h10a1 1 0 0 1 1 1v7a1 1 0 0 1-1 1H7a1 1 0 0 1-1-1v-7a1 1 0 0 1 1-1Z"/>
                            </svg>
                            <div class="contextual_help"><p>This event is private</p></div>
                        @else
                            <svg class="w-[48px] h-[48px] text-gray-800 dark:text-black contextual_help_subject" aria-hidden="true" xmlns="http://www.w3.org/2000/svg" width="24" height="24" fill="none" viewBox="0 0 24 24">
                                <path stroke="currentColor" stroke-linecap="round" stroke-linejoin="round" stroke-width="1.4" d="M10 14v3m4-6V7a3 3 0 1 1 6 0v4M5 11h10a1 1 0 0 1 1 1v7a1 1 0 0 1-1 1H5a1 1 0 0 1-1-1v-7a1 1 0 0 1 1-1Z"/>
                            </svg>
                            <div class="contextual_help"><p>This event is public</p></div>
                        @endif
                    </span>
                </div>
                
                @if ($event->host_id == $user_id)
                    <span id="event_edit">
                        <a href="{{ route('events.edit', ['id' => $event->id]) }} ">
                            <svg class="w-[48px] h-[48px] text-gray-800 dark:text-black contextual_help_subject" aria-hidden="true" xmlns="http://www.w3.org/2000/svg" width="24" height="24" fill="none" viewBox="0 0 24 24">
                                <path stroke="currentColor" stroke-linecap="round" stroke-linejoin="round" stroke-width="1.4" d="m14.304 4.844 2.852 2.852M7 7H4a1 1 0 0 0-1 1v10a1 1 0 0 0 1 1h11a1 1 0 0 0 1-1v-4.5m2.409-9.91a2.017 2.017 0 0 1 0 2.853l-6.844 6.844L8 14l.713-3.565 6.844-6.844a2.015 2.015 0 0 1 2.852 0Z"/>
                            </svg>
                            <div class="contextual_help"><p>Edit event information</p></div>
                        </a>
                    </span>
                @endif
            </div>
            
            <h3 id="event_host">By: <a href="{{ route('profile', ['id' => $event->host_id]) }}">{{ $event->findHost($event->host_id)->username }}</a></h3>            

            <div id="event_description">
                <h4>Event Description:</h4>
                <p>{{ $event->description }}</p>
            </div>

            <div id="event_info">
                @php
                    $date_time = explode(' ', $event->date_time);
                    $date = $date_time[0];
                    $time = $date_time[1];
                @endphp

                <div class="event_pair">
                    <span>
                        <svg class="w-[48px] h-[48px] text-gray-800 dark:text-black" aria-hidden="true" xmlns="http://www.w3.org/2000/svg" width="24" height="24" fill="none" viewBox="0 0 24 24">
                            <path stroke="currentColor" stroke-linecap="round" stroke-linejoin="round" stroke-width="1.4" d="M4 10h16m-8-3V4M7 7V4m10 3V4M5 20h14a1 1 0 0 0 1-1V7a1 1 0 0 0-1-1H5a1 1 0 0 0-1 1v12a1 1 0 0 0 1 1Zm3-7h.01v.01H8V13Zm4 0h.01v.01H12V13Zm4 0h.01v.01H16V13Zm-8 4h.01v.01H8V17Zm4 0h.01v.01H12V17Zm4 0h.01v.01H16V17Z"/>
                        </svg>
                    </span>
                    <h4>{{ $date }}</h4>
                </div>

                <div class="event_pair">
                    <span>
                        <svg class="w-[48px] h-[48px] text-gray-800 dark:text-black" aria-hidden="true" xmlns="http://www.w3.org/2000/svg" width="24" height="24" fill="none" viewBox="0 0 24 24">
                            <path stroke="currentColor" stroke-linecap="round" stroke-linejoin="round" stroke-width="1.4" d="M12 8v4l3 3m6-3a9 9 0 1 1-18 0 9 9 0 0 1 18 0Z"/>
                        </svg>                      
                    </span>
                    <h4>{{ $time }}</h4>
                </div>

                <div class="event_pair">
                    <span>
                        <svg class="w-[48px] h-[48px] text-gray-800 dark:text-black" aria-hidden="true" xmlns="http://www.w3.org/2000/svg" width="24" height="24" fill="none" viewBox="0 0 24 24">
                            <path stroke="currentColor" stroke-linecap="round" stroke-linejoin="round" stroke-width="1.4" d="M12 13a3 3 0 1 0 0-6 3 3 0 0 0 0 6Z"/>
                            <path stroke="currentColor" stroke-linecap="round" stroke-linejoin="round" stroke-width="1.4" d="M17.8 13.938h-.011a7 7 0 1 0-11.464.144h-.016l.14.171c.1.127.2.251.3.371L12 21l5.13-6.248c.194-.209.374-.429.54-.659l.13-.155Z"/>
                        </svg>                                            
                    </span>
                    <h4>{{ $event->location }}</h4>
                </div>

                <div class="event_pair">
                    <span>
                        <svg width="48" height="48" viewBox="-0.2 -0.2 15.4 4.7">
                            <path stroke="currentColor" stroke-width="0.5" stroke-dasharray="none" fill-opacity="0" d="m 52.946196,69.714539 h 10.171111 a 0.5182748,0.5182748 45 0 1 0.518275,0.518275 v 1.608403 a 0.57045841,0.57045841 135 0 1 -0.570458,0.570458 l -10.125604,0 a 0.42292157,0.42292157 45 0 1 -0.422922,-0.422922 v -1.844616 a 0.42959829,0.42959829 135 0 1 0.429598,-0.429598 z" transform="matrix(1.3184863,0,0,1.4096403,-69.066286,-98.096386)"/>
                            <path stroke="currentColor" stroke-width="0.5" stroke-dasharray="none" fill="currentColor" d="m 53.048649,69.716751 h 6.615849 v 2.692459 h -6.762059 a 0.38360206,0.38360206 45 0 1 -0.383602,-0.383602 v -1.779045 a 0.52981231,0.52981231 135 0 1 0.529812,-0.529812 z" transform="matrix(1.3184863,0,0,1.4096403,-69.066286,-98.096386)"/>
                        </svg>
                    </span>
                    <h4 id="event_capacity">
                        @if ($event->capacity) {{--Count number of attendees --}} 0/{{ $event->capacity }}
                        @else Unlimited
                        @endif
                    </h4>
                </div>
            </div>
        </div>
    @endif
</section>

@endsection


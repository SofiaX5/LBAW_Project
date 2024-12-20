<head>
    <link href="{{ url('css/comment.css') }}" rel="stylesheet">
</head>

@php
    $user = Auth::user();
    $admin = Auth::guard('admin')->user();
    $already_voted = false;
    $upvote_display = "";
    $downvote_display = "";
    $is_admin = false;
    $is_author = false;
    $is_host = false;
    $is_attendee = false;

    if ($user != null) {
        $already_voted = $comment->votes()->where('voter_id', '=', $user->id)->first() != NULL;
        $is_author = $user->id == $comment->author_id;
        $event = $comment->event;
        $is_host = $user->id == $event->host_id;
        $is_attendee = $event->attendees()->where('attendee_id', '=', $user->id)->first() != NULL;

        if ($already_voted) {
            $upvote_display = "none";
            $downvote_display = "block";
        }
        else {
            $downvote_display = "none";
            $upvote_display = "block";
        }
    }
    else if ($admin != null) {
        $is_admin = true;
    }
@endphp

<div>
    <div class="flex-column row comment m-3 py-3 rounded ml">
        <div class="col" style="padding: 0">
            <div class="row comment-info-container d-flex flex-row align-items-center" id="comment-{{ $comment->id }}">
                    <div class="comment-info col">
                        @if ($comment->author_id != NULL)
                            <a href="{{ route('users.show', ['id' => $comment->author->id]) }}">
                        @endif
                        @if (empty($comment->author->image->url))
                            <img class="profile-img w-[35px] h-[35px]" src="/icons/profile.png" alt="Profile Image">
                        @else
                            <img class="profile-img custom-img w-[35px] h-[35px]" src="{{ asset('storage/' . $comment->author->image->url) }}" alt="Profile Image">
                        @endif
                        @if ($comment->author_id != NULL)
                            </a>
                        @endif
                    </div>
                @if($comment->author_id == $comment->event->host_id)
                    <div class="host comment-info col username">
                        <a href="{{ route('users.show', ['id' => $comment->author->id]) }}">
                            <h4 class="h3">{{ $comment->author->username }}</h4>
                        </a>
                    </div>
                    <div class="comment-info col">
                        <h4 id="comment-host" class="fs-4 medium">HOST</h4>
                    </div>
                @else
                    <div class="comment-info col username">
                        @if ($comment->author_id != NULL)    
                            <a href="{{ route('users.show', ['id' => $comment->author->id]) }}">
                                <h4 class="h3">{{ $comment->author->username }}</h4>
                            </a>
                        @else
                            <h4 class="h3 deleted"> Deleted user </h4>
                        @endif
                    </div>
                @endif
                
                <div class="comment-info col">
                    <h4 class="fs-4">
                    @if ($comment->date_time->isToday())
                        {{ $comment->date_time->diffForHumans() }}
                    @else
                        {{ $comment->date_time->format('d/m/Y H:i') }}
                    @endif
                    </h4>
                </div>
            </div>
        </div>
        <div class="col" id="comment-content-{{ $comment->id }}">
            <p class="comment-content lead ml-[50px]">{{ $comment->content }}</p>
            @if (!empty($comment->image->url))
                <img class="comment-image mt-2 ml-[50px]" src="{{ asset('storage/' . $comment->image->url) }}" alt="Image In Comment">
            @endif
        </div>
        <div class="col update-comment" id="update-{{ $comment->id }}">
            <div id="edit-box" class="mr-3 mt-3 mb-3 ml-[45px]">
                @if (Auth::guard('admin')->check())
                <input type="hidden" name="" id="update-route-{{ $comment->id }}" value="{{ route('admin.comments.update', ['id' => $comment->id]) }}">
                @else
                <input type="hidden" name="" id="update-route-{{ $comment->id }}" value="{{ route('comments.update', ['id' => $comment->id]) }}">
                @endif
                <input type="hidden" name="" id="update-route-{{ $comment->id }}">
                <textarea name="update_comment" class="p-4 new-comment-content" id="new-comment-content-{{ $comment->id }}" cols="30" rows="10" style="height: 10px; resize: none;">{{ $comment->content }}</textarea>
                <div class="d-flex justify-content-end m-3">
                    <button type="submit" class="button fs-4 h-[35px] d-flex align-items-center justify-content-center mb-0 ml-3 update-comment-button" id="update-button-{{ $comment->id }}"> Edit </button>
                </div>
            </div>
        </div>
        @if ($is_admin || $is_author)
            <div class="comment-info col edit comment-button-container">
                <button class="edit-comment-button comment-button" id="edit-{{ $comment->id }}">
                    <svg class="w-[30px] h-[30px] text-gray-800 dark:text-black" aria-hidden="true" xmlns="http://www.w3.org/2000/svg" width="24" height="24" fill="none" viewBox="0 0 24 24">
                        <path stroke="currentColor" stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="m14.304 4.844 2.852 2.852M7 7H4a1 1 0 0 0-1 1v10a1 1 0 0 0 1 1h11a1 1 0 0 0 1-1v-4.5m2.409-9.91a2.017 2.017 0 0 1 0 2.853l-6.844 6.844L8 14l.713-3.565 6.844-6.844a2.015 2.015 0 0 1 2.852 0Z"/>
                    </svg>
                </button>
            </div>
        @endif

        @if($is_admin || $is_author || $is_host)
            <div class="comment-info col delete comment-button-container">
                @if (Auth::guard('admin')->check())
                <form method="POST" action="{{ route('admin.comments.destroy', ['id' => $comment->id]) }}" onsubmit="if(!confirm('Are you sure you want to delete this comment?')) {event.preventDefault(); }">
                @else
                <form method="POST" action="{{ route('comments.destroy', ['id' => $comment->id]) }}" onsubmit="if(!confirm('Are you sure you want to delete this comment?')) {event.preventDefault(); }">
                @endif
                    {{ csrf_field() }}
                    @method('DELETE')
                    <button type="submit" class="delete-comment-button comment-button" id="delete-{{ $comment->id }}">
                        <svg class="w-[25px] h-[25px] text-gray-800 dark:text-white red" aria-hidden="true" xmlns="http://www.w3.org/2000/svg" width="24" height="24" fill="none" viewBox="0 0 24 24">
                            <path stroke="currentColor" stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M5 7h14m-9 3v8m4-8v8M10 3h4a1 1 0 0 1 1 1v3H9V4a1 1 0 0 1 1-1ZM6 7h12v13a1 1 0 0 1-1 1H7a1 1 0 0 1-1-1V7Z"/>
                        </svg>
                    </button>
                </form>
            </div>
        @endif

        <div class="d-flex align-items-center gap-6 mt-2">
            @if ($is_attendee || $is_host)
                <div class="comment-info comment-button-container vote-{{ $comment->id }} ml-[55px]">
                    <form method="get" action="{{ route('comments.vote', ['id' => $comment->id]) }}" id="route-{{ $comment->id }}">
                        <button style="display: {{$downvote_display}}" class="comment-button downvote-button" id="downvote-button-{{ $comment->id }}">
                            <svg class="w-[25px] h-[25px] text-gray-800 dark:text-white" aria-hidden="true" xmlns="http://www.w3.org/2000/svg" width="24" height="24" fill="currentColor" viewBox="0 0 24 24">
                                <path fill-rule="evenodd" d="M15.03 9.684h3.965c.322 0 .64.08.925.232.286.153.532.374.717.645a2.109 2.109 0 0 1 .242 1.883l-2.36 7.201c-.288.814-.48 1.355-1.884 1.355-2.072 0-4.276-.677-6.157-1.256-.472-.145-.924-.284-1.348-.404h-.115V9.478a25.485 25.485 0 0 0 4.238-5.514 1.8 1.8 0 0 1 .901-.83 1.74 1.74 0 0 1 1.21-.048c.396.13.736.397.96.757.225.36.32.788.269 1.211l-1.562 4.63ZM4.177 10H7v8a2 2 0 1 1-4 0v-6.823C3 10.527 3.527 10 4.176 10Z" clip-rule="evenodd"/>
                            </svg>
                        </button>
                        <button style="display: {{$upvote_display}}" class="comment-button upvote-button" id="upvote-button-{{ $comment->id }}">
                            <svg class="w-[25px] h-[25px] text-gray-800 dark:text-white" aria-hidden="true" xmlns="http://www.w3.org/2000/svg" width="24" height="24" fill="none" viewBox="0 0 24 24">
                                <path stroke="currentColor" stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M7 11c.889-.086 1.416-.543 2.156-1.057a22.323 22.323 0 0 0 3.958-5.084 1.6 1.6 0 0 1 .582-.628 1.549 1.549 0 0 1 1.466-.087c.205.095.388.233.537.406a1.64 1.64 0 0 1 .384 1.279l-1.388 4.114M7 11H4v6.5A1.5 1.5 0 0 0 5.5 19v0A1.5 1.5 0 0 0 7 17.5V11Zm6.5-1h4.915c.286 0 .372.014.626.15.254.135.472.332.637.572a1.874 1.874 0 0 1 .215 1.673l-2.098 6.4C17.538 19.52 17.368 20 16.12 20c-2.303 0-4.79-.943-6.67-1.475"/>
                            </svg>
                        </button>
                    </form>
                    <h5 class="fs-4 vote-count" id="vote-count-{{ $comment->id }}">{{ count($comment->votes) }}</h5>
                </div>
            @endif

            @if ($is_attendee || $is_host)
                <div class="comment-info col comment-button-container reply">
                    <input type="hidden" id="reply-route-{{ $comment->id }}" value="{{ route('comments.reply', ['id' => $comment->id]) }}">
                    <button class="reply-comment-button comment-button d-flex align-items-center" id="reply-{{ $comment->id }}">
                        @if (count($comment->replies) != 0)
                            <div class="d-flex align-items-center ml-4 mr-2"> <svg class="w-[22px] h-[22px] text-gray-800 dark:text-white" viewBox="0 0 24 24" fill="currentColor" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round">
                                <path d="M21 11.5a8.38 8.38 0 0 1-.9 3.8 8.5 8.5 0 0 1-7.6 4.7 8.38 8.38 0 0 1-3.8-.9L3 21l1.9-5.7a8.38 8.38 0 0 1-.9-3.8 8.5 8.5 0 0 1 4.7-7.6 8.38 8.38 0 0 1 3.8-.9h.5a8.48 8.48 0 0 1 8 8v.5z"></path>
                            </svg> </div>
                        @else
                            <div class="d-flex align-items-center ml-4 mr-2"> <svg class="w-[22px] h-[22px] text-gray-800 dark:text-white" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round">
                                <path d="M21 11.5a8.38 8.38 0 0 1-.9 3.8 8.5 8.5 0 0 1-7.6 4.7 8.38 8.38 0 0 1-3.8-.9L3 21l1.9-5.7a8.38 8.38 0 0 1-.9-3.8 8.5 8.5 0 0 1 4.7-7.6 8.38 8.38 0 0 1 3.8-.9h.5a8.48 8.48 0 0 1 8 8v.5z"></path>
                            </svg> </div>
                        @endif
                        <p class="fs-4"> {{ count($comment->replies) }} </p>
                    </button>
                </div>
            @endif
        </div>
    </div>
    <div class="ml-6">
        @each('partials.comment', $comment->replies()->orderBy('date_time', 'desc')->get(), 'comment')
    </div>
</div>

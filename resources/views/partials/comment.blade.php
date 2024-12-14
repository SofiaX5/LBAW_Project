<head>
    <link href="{{ url('css/comment.css') }}" rel="stylesheet">
</head>

@php
    $user = Auth::user();
    $already_voted = false;
    if (!$user?->isAdmin()) {
        $already_voted = $comment->votes()->where('voter_id', '=', $user?->id)->first() != NULL;
    }

    $upvote_display = "";
    $downvote_display = "";
    
    if ($already_voted) {
        $upvote_display = "none";
        $downvote_display = "block";
    }
    else {
        $downvote_display = "none";
        $upvote_display = "block";
    }
@endphp

<div>
    <div class="flex-column row comment m-3 py-3 rounded ml">
        <div class="col" style="padding: 0">
            <div class="row comment-info-container d-flex flex-row" id="comment-{{ $comment->id }}">
                <div class="comment-info col">
                    @if (empty($comment->author->image->url))
                        <img class="profile-img" width="40" height="40" src="/icons/profile.png" alt="Profile Image">
                    @else
                        <img class="profile-img custom-img" width="40" height="40" src="{{ asset('storage/' . $comment->author->image->url) }}" alt="Profile Image">
                    @endif
                </div>
                <div class="comment-info col username">
                    <h4 class="h3">{{ $comment->author->username }}</h4>
                </div>
                <div class="comment-info col">
                    <h4 class="h3">{{ $comment->date_time }}</h4>
                </div>
                @if($comment->author_id == $comment->event->host_id)
                <div class="comment-info col">
                    <h4 class="h3 text-danger">HOST</h4>
                </div>
                @endif
                @can('vote', $comment)
                <div class="comment-info comment-button-container vote-{{ $comment->id }}">
                    <form method="get" action="{{ route('comments.vote', ['id' => $comment->id]) }}" id="route-{{ $comment->id }}">
                        <button style="display: {{$downvote_display}}" class="comment-button downvote-button" id="downvote-button-{{ $comment->id }}">
                            <svg class="w-[30px] h-[30px] text-gray-800 dark:text-white" aria-hidden="true" xmlns="http://www.w3.org/2000/svg" width="24" height="24" fill="currentColor" viewBox="0 0 24 24">
                                <path fill-rule="evenodd" d="M15.03 9.684h3.965c.322 0 .64.08.925.232.286.153.532.374.717.645a2.109 2.109 0 0 1 .242 1.883l-2.36 7.201c-.288.814-.48 1.355-1.884 1.355-2.072 0-4.276-.677-6.157-1.256-.472-.145-.924-.284-1.348-.404h-.115V9.478a25.485 25.485 0 0 0 4.238-5.514 1.8 1.8 0 0 1 .901-.83 1.74 1.74 0 0 1 1.21-.048c.396.13.736.397.96.757.225.36.32.788.269 1.211l-1.562 4.63ZM4.177 10H7v8a2 2 0 1 1-4 0v-6.823C3 10.527 3.527 10 4.176 10Z" clip-rule="evenodd"/>
                            </svg>
                        </button>
                        <button style="display: {{$upvote_display}}" class="comment-button upvote-button" id="upvote-button-{{ $comment->id }}">
                            <svg class="w-[30px] h-[30px] text-gray-800 dark:text-white" aria-hidden="true" xmlns="http://www.w3.org/2000/svg" width="24" height="24" fill="none" viewBox="0 0 24 24">
                                <path stroke="currentColor" stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M7 11c.889-.086 1.416-.543 2.156-1.057a22.323 22.323 0 0 0 3.958-5.084 1.6 1.6 0 0 1 .582-.628 1.549 1.549 0 0 1 1.466-.087c.205.095.388.233.537.406a1.64 1.64 0 0 1 .384 1.279l-1.388 4.114M7 11H4v6.5A1.5 1.5 0 0 0 5.5 19v0A1.5 1.5 0 0 0 7 17.5V11Zm6.5-1h4.915c.286 0 .372.014.626.15.254.135.472.332.637.572a1.874 1.874 0 0 1 .215 1.673l-2.098 6.4C17.538 19.52 17.368 20 16.12 20c-2.303 0-4.79-.943-6.67-1.475"/>
                            </svg>
                        </button>
                    </form>
                    <h5 class="vote-count" id="vote-count-{{ $comment->id }}">{{ count($comment->votes) }}</h5>
                </div>
                @endcan
            </div>
        </div>
        <div class="col" id="comment-content-{{ $comment->id }}">
            <p class="comment-content lead ml-5">{{ $comment->content }}</p>
        </div>
        <div class="col update-comment" id="update-{{ $comment->id }}">
            <div>
                @if (Auth::guard('admin')->check())
                <input type="hidden" name="" id="update-route-{{ $comment->id }}" value="{{ route('admin.comments.update', ['id' => $comment->id]) }}">
                @else
                <input type="hidden" name="" id="update-route-{{ $comment->id }}" value="{{ route('comments.update', ['id' => $comment->id]) }}">
                @endif
                <input type="hidden" name="" id="update-route-{{ $comment->id }}">
                <textarea name="update_comment" class="m-3 new-comment-content" id="new-comment-content-{{ $comment->id }}" cols="30" rows="10">{{ $comment->content }}</textarea>
                <button type="submit" class="button mb-0 ml-3 update-comment-button" id="update-button-{{ $comment->id }}">Done</button>
            </div>
        </div>
        @can('update', $comment)
            <div class="comment-info col edit comment-button-container">
                <button class="edit-comment-button comment-button" id="edit-{{ $comment->id }}">
                    <svg class="w-[30px] h-[30px] text-gray-800 dark:text-black" aria-hidden="true" xmlns="http://www.w3.org/2000/svg" width="24" height="24" fill="none" viewBox="0 0 24 24">
                        <path stroke="currentColor" stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="m14.304 4.844 2.852 2.852M7 7H4a1 1 0 0 0-1 1v10a1 1 0 0 0 1 1h11a1 1 0 0 0 1-1v-4.5m2.409-9.91a2.017 2.017 0 0 1 0 2.853l-6.844 6.844L8 14l.713-3.565 6.844-6.844a2.015 2.015 0 0 1 2.852 0Z"/>
                    </svg>
                </button>
            </div>
        @endcan
        @can('delete', $comment)
            <div class="comment-info col delete comment-button-container">
                @if (Auth::guard('admin')->check())
                <form method="POST" action="{{ route('admin.comments.destroy', ['id' => $comment->id]) }}" onsubmit="if(!confirm('Are you sure you want to delete this comment?')) {event.preventDefault(); }">
                @else
                <form method="POST" action="{{ route('comments.destroy', ['id' => $comment->id]) }}" onsubmit="if(!confirm('Are you sure you want to delete this comment?')) {event.preventDefault(); }">
                @endif
                    {{ csrf_field() }}
                    @method('DELETE')
                    <button type="submit" class="delete-comment-button comment-button" id="delete-{{ $comment->id }}">
                        <svg class="w-[30px] h-[30px] text-gray-800 dark:text-white red" aria-hidden="true" xmlns="http://www.w3.org/2000/svg" width="24" height="24" fill="none" viewBox="0 0 24 24">
                            <path stroke="currentColor" stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M5 7h14m-9 3v8m4-8v8M10 3h4a1 1 0 0 1 1 1v3H9V4a1 1 0 0 1 1-1ZM6 7h12v13a1 1 0 0 1-1 1H7a1 1 0 0 1-1-1V7Z"/>
                        </svg>
                    </button>
                </form>
            </div>
        @endcan
        @can('reply', $comment)
            <div class="comment-info col comment-button-container reply">
                <input type="hidden" id="reply-route-{{ $comment->id }}" value="{{ route('comments.reply', ['id' => $comment->id]) }}">
                <button class="reply-comment-button comment-button" id="reply-{{ $comment->id }}">
                    <svg class="w-[30px] h-[30px] text-gray-800 dark:text-white" aria-hidden="true" xmlns="http://www.w3.org/2000/svg" width="24" height="24" fill="currentColor" viewBox="0 0 24 24">
                        <path d="M14.502 7.046h-2.5v-.928a2.122 2.122 0 0 0-1.199-1.954 1.827 1.827 0 0 0-1.984.311L3.71 8.965a2.2 2.2 0 0 0 0 3.24L8.82 16.7a1.829 1.829 0 0 0 1.985.31 2.121 2.121 0 0 0 1.199-1.959v-.928h1a2.025 2.025 0 0 1 1.999 2.047V19a1 1 0 0 0 1.275.961 6.59 6.59 0 0 0 4.662-7.22 6.593 6.593 0 0 0-6.437-5.695Z"/>
                    </svg>
                </button>
            </div>
        @endcan
    </div>
    <div class="ml-6">
        @each('partials.comment', $comment->replies()->orderBy('date_time', 'desc')->get(), 'comment')
    </div>
</div>

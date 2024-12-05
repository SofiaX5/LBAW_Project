<head>
    <link href="{{ url('css/comment.css') }}" rel="stylesheet">
</head>

<div class="flex-column row comment m-3 py-3 rounded ml-3">
    <div class="col row">
        <div class="comment-info col">
            @if (empty($comment->author->image->url))
                <img id="profile-img" width="40" height="40" src="/icons/profile.png" alt="Profile Image">
            @else
                <img id="profile-img" width="40" height="40" src="{{ asset('images/' . $comment->author->image->url) }}" alt="Profile Image">
            @endif
        </div>
        <div class="comment-info col">
            <h4 class="h3">{{ $comment->author->username }}</h4>
        </div>
        <div class="comment-info col">
            <h4 class="h3">{{ $comment->date_time }}</h4>
        </div>
    </div>
    <div class="col">
        <p class="comment-content lead ml-5">{{ $comment->content }}</p>
    </div>
</div>
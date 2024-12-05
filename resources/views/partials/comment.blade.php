<div>
    <div>
        @if (empty($comment->author->image->url))
            <img id="profile-img" width="40" height="40" src="/icons/profile.png" alt="Profile Image">
        @else
            <img id="profile-img" width="40" height="40" src="{{ asset('images/' . $comment->author->image->url) }}" alt="Profile Image">
        @endif
        <h4>{{ $comment->author->username }}</h4>
        <h5>{{ $comment->date_time }}</h5>
    </div>
    <div>
        <p>{{ $comment->content }}</p>
    </div>
</div>
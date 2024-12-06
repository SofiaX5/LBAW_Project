<head>
    <link href="{{ url('css/comment.css') }}" rel="stylesheet">
</head>

<div class="flex-column row comment m-3 py-3 rounded ml">
    <div class="col">
        <div class="row comment-info-container d-flex flex-row">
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
            @can('update', $comment)
            <div class="comment-info col edit">
                <button class="edit-comment-button" id="edit-{{ $comment->id }}">
                    <svg class="w-[30px] h-[30px] text-gray-800 dark:text-black" aria-hidden="true" xmlns="http://www.w3.org/2000/svg" width="24" height="24" fill="none" viewBox="0 0 24 24">
                        <path stroke="currentColor" stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="m14.304 4.844 2.852 2.852M7 7H4a1 1 0 0 0-1 1v10a1 1 0 0 0 1 1h11a1 1 0 0 0 1-1v-4.5m2.409-9.91a2.017 2.017 0 0 1 0 2.853l-6.844 6.844L8 14l.713-3.565 6.844-6.844a2.015 2.015 0 0 1 2.852 0Z"/>
                    </svg>
                </button>
            </div>
            @endcan
        </div>
    </div>
    <div class="col" id="comment-{{ $comment->id }}">
        <p class="comment-content lead ml-5">{{ $comment->content }}</p>
    </div>
    <div class="col update-comment" id="update-{{ $comment->id }}">
        <form method="POST" action="{{ route('comments.update', ['id' => $comment->id]) }}" class="mb-0">
            {{ csrf_field() }}
            <input type="hidden" name="_method" value="PUT">
            <textarea name="update_comment" class="m-3" cols="30" rows="10">{{ $comment->content }}</textarea>
            <button type="submit" class="button mb-0 ml-3" id="button-{{ $comment->id }}">Done</button>
        </form>
    </div>
</div>


<head>
    <link href="{{ url('css/user.css') }}" rel="stylesheet">
</head>

<div class="d-flex flex-column align-items-center">
    @if (isset($id))
        @if (Auth::guard('admin')->check())
            <a href="{{ route('admin.users.show', $id) }}">
        @else
        <a href="{{ route('users.show', $id) }}">
        @endif
    @endif

    <div class="card user-card d-flex flex-column align-items-center w-[200px] gap-6 p-6">
        <div class="image-container">
            <img id="user-image" class="w-[100px] h-[100px]" src="{{ asset($image) }}" alt="User image">
        </div>

        <h1 class="fs-3"> {{$name}} </h1>
    </div>

    @if (isset($id))
    </a>
    @endif
</div>

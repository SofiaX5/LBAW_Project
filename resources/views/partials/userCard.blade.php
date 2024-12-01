
<head>
    <link href="{{ url('css/user.css') }}" rel="stylesheet">
</head>


<div class="col">
    @if (isset($id))
    <a href="{{ route('users.profile', $id) }}">
    @endif

    <div class="card user-card d-flex flex-column align-items-center w-[200px] gap-6 p-6">
        <div class="image-container">
            <img id="user-image" class="w-[100px] h-[100px]" src="{{ asset($image) }}" alt="User image">
        </div>

        <h1 class="fs-3 text-align-center"> {{$name}} </h1>
    </div>

    @if (isset($id))
    </a>
    @endif
</div>
    


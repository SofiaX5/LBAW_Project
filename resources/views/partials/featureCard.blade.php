
<head>
    <link href="{{ url('css/static.css') }}" rel="stylesheet">
</head>

<div class="d-flex flex-column align-items-center">
    <div class="card feature-card d-flex flex-column align-items-center h-[100px] gap-6 p-6">
        <div id="feature-header" class="d-flex justify-content-center align-items-center gap-6">
            <img id="feature-image" class="mb-2 w-[27px]" src="{{ asset($image) }}" alt="User image">
            <h1 id="feature-title" class="name fs-2 medium"> {{$name}} </h1>
        </div>

        <p id="feature-content" class="fs-4 text-center"> {{$content}} </p>
    </div>
</div>

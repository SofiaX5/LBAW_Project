
<head>
    <link href="{{ url('css/profile.css') }}" rel="stylesheet">
</head>

@php

@endphp


<div class="col">
    <div class="card user-card d-flex flex-column align-items-center w-[200px] gap-6 p-6">
        <div class="image-container">
            <img id="user-image" class="w-[100px] h-[100px]" src="/images/{{$image}}" alt="User image">
        </div>

        <h1 class="fs-3 text-align-center"> {{$name}} </h1>
    </div>
</div>
    


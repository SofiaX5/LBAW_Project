@extends('layouts.app')

<head>
    <link href="{{ url('css/event.css') }}" rel="stylesheet">
</head>

@section('title', 'home')

@section('content')

<div class="banner-container mb-5">
    <div class="banner">
        <p><span class="highlight">Gather</span> friends</p>
        <p><span class="highlight">Go</span> make memories</p>
    </div>
</div>

<section class="d-flex flex-column gap-5">

    <div class="events-container p-5">
        <h1 class="fs-2 fw-bold"> Roulette </h1>
        <div id="roulette-container">
        <div id="roulette-list" class="row row-cols-1 row-cols-sm-1 row-cols-md-3 row-cols-lg-4 g-5 p-5">
            @foreach ($upcomingEvents as $event)
                @include('partials.eventCard', ['event' => $event])
            @endforeach
        </div>
        </div>
        <button id="spin-button">Spin</button>
    </div>


    <div class="events-container p-5">
        <h1 class="fs-2 fw-bold"> Upcoming Events </h1>
        <div class="row row-cols-1 row-cols-sm-1 row-cols-md-3 row-cols-lg-4 g-5 p-5">
            @foreach ($upcomingEvents as $event)
                @include('partials.eventCard', ['event' => $event])
            @endforeach
        </div>
    </div>

    <div class="events-container p-5">
        <h1 class="fs-2 fw-bold"> Trending Events </h1>
        <div class="row row-cols-1 row-cols-sm-1 row-cols-md-3 row-cols-lg-4 g-5 p-5">
            @foreach ($trendingEvents as $event)
                @include('partials.eventCard', ['event' => $event])
            @endforeach
        </div>
    </div>

</section>

@endsection

    @push('scripts')
    <script defer>
    document.addEventListener('DOMContentLoaded', function () {
    const spinButton = document.getElementById('spin-button');
    const roulette = document.getElementById('roulette-list');

    if (!spinButton || !roulette) {
        console.error("Spin button or roulette list not found.");
        return;
    }

    spinButton.addEventListener('click', function () {
        spinButton.disabled = true;

        const items = roulette.children;
        const totalItems = items.length;

        if (totalItems === 0) {
            alert("No events to spin!");
            spinButton.disabled = false;
            return;
        }
        const randomIndex = Math.floor(Math.random() * totalItems);

        const itemWidth = items[0].offsetWidth + 50; 
        const totalWidth = itemWidth * totalItems;
        const position = -randomIndex * itemWidth;


        roulette.style.transition = 'transform 3s cubic-bezier(0.17, 0.67, 0.83, 0.67)';
        roulette.style.transform = `translateX(${position}px)`;

        setTimeout(() => {
            const selectedEvent = items[randomIndex]; 
            alert(`Selected Event: ${selectedEvent.querySelector('.card-title').textContent}`);
            spinButton.disabled = false;
        }, 3000); 
    });
});




</script>
    @endpush


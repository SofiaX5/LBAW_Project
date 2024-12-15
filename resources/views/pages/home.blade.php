@extends('layouts.app')

<head>
    <link href="{{ url('css/event.css') }}" rel="stylesheet">
    <script src="{{ asset('js/home.js') }}" defer ></script>
</head>

@section('title', 'home')

@section('content')

<div class="banner-container d-flex flex-column gap-6">
    <div class="banner pb-6">
        <p><span class="highlight">Gather</span> friends</p>
        <p><span class="highlight">Go</span> make memories</p>
    </div>

    <div class="events-container d-flex flex-column justify-content-center" id="event-container2" style="overflow: hidden;">
        <div class="d-flex justify-content-between mr-2 mt-2 ml-2 mb-3">
            <h1 class="fs-1 fw-bold text-light">Roulette</h1>
            <span id="selector-indicator" class="fs-1">▼</span>
            <button class="button w-[150px]" id="spin-button">Spin</button>
        </div>
        <div class="row row-cols-1 row-cols-sm-1 row-cols-md-3 row-cols-lg-4 g-5">
            <div id="roulette-list" style="gap: 0; display: flex; overflow-x: visible;">
                @foreach ($upcomingEvents as $event)
                    @include('partials.eventRouletteCard', ['event' => $event])
                @endforeach
            </div>
        </div>
    </div>
</div>



<section class="d-flex flex-column gap-5 mt-5">
    <div class="container-content p-5">
        <h1 class="fs-2 fw-bold"> Upcoming Events </h1>
        <div class="events-container">
            <div class="row row-cols-1 row-cols-sm-1 row-cols-md-3 row-cols-lg-4 g-5 p-4">
                @foreach ($upcomingEvents as $event)
                    @include('partials.eventCard', ['event' => $event])
                @endforeach
            </div>
        </div>
    </div>

    <div class="container-content p-5">
        <h1 class="fs-2 fw-bold"> Trending Events </h1>
        <div class="events-container">
            <div class="row row-cols-1 row-cols-sm-1 row-cols-md-3 row-cols-lg-4 g-5 p-4">
                @foreach ($trendingEvents as $event)
                    @include('partials.eventCard', ['event' => $event])
                @endforeach
            </div>
        </div>
    </div>

</section>

@endsection

@push('scripts')
    <script>
document.addEventListener('DOMContentLoaded', function () {
    const spinButton = document.getElementById('spin-button');
    const roulette = document.getElementById('roulette-list');
    const selectorIndicator = document.getElementById('selector-indicator'); 

    if (!spinButton || !roulette) {
        console.error("Spin button or roulette list not found.");
        return;
    }

    let currentIndex = 0;

    const alignToStart = () => {
        const items = roulette.children;
        if (items.length === 0) {
            console.error("No items in roulette.");
            return;
        }

        const itemWidth = items[0].getBoundingClientRect().width; 
        const containerWidth = roulette.parentElement.getBoundingClientRect().width; 
        const offset = (containerWidth / 2) - (itemWidth / 2); 
        roulette.style.transition = 'none'; 
        roulette.style.transform = `translateX(${offset}px)`; 
    };

    alignToStart();
    spinButton.addEventListener('click', function () {
        spinButton.disabled = true;

        const items = roulette.children;
        const totalItems = items.length;

        if (totalItems === 0) {
            alert("No events to spin!");
            spinButton.disabled = false;
            return;
        }
        Array.from(items).forEach(item => item.classList.remove('highlighted'));
        Array.from(items).forEach(item => item.querySelector('#card-name').style.display = "block");
        Array.from(items).forEach(item => item.querySelector('#chosen').style.display = "none");

        const randomIndex = Math.floor(Math.random() * totalItems);;
        const itemWidth = document.getElementById('ev').getBoundingClientRect().width;
        const totalWidth = itemWidth * totalItems; 
        const containerWidth = roulette.parentElement.getBoundingClientRect().width;
        const position = randomIndex * itemWidth;
        const offset = (containerWidth / 2) - (itemWidth / 2);         
        roulette.style.transition = 'transform 3s ease-out';
        roulette.style.transform = `translateX(${-position - currentIndex + offset}px)`;

        setTimeout(() => {
            currentIndex = randomIndex;
            items[currentIndex].classList.add('highlighted');
            items[currentIndex].querySelector('#card-name').style.display = "none";
            items[currentIndex].querySelector('#chosen').style.display = "block";
            spinButton.disabled = false;
        }, 3000);
    });
});

</script>
    @endpush


